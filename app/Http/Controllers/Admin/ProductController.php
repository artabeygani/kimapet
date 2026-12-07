<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query()
            ->with(['category', 'categories', 'primaryImage', 'defaultVariant'])
            ->latest();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhereHas('variants', function ($variantQuery) use ($search) {
                        $variantQuery->where('sku', 'like', "%{$search}%");
                    });
            });
        }

        // فیلتر بر اساس تمام دسته‌بندی‌های متصل به محصول
        if ($request->filled('category_id')) {
            $categoryId = $request->input('category_id');

            $query->whereHas('categories', function ($categoryQuery) use ($categoryId) {
                $categoryQuery->where('categories.id', $categoryId);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        $products = $query->paginate(15)->withQueryString();

        $categories = Category::orderBy('sort_order')->get();

        $totalProducts = Product::count();
        $activeProducts = Product::where('status', 'active')->count();
        $draftProducts = Product::where('status', 'draft')->count();

        return view('admin.products.index', compact(
            'products',
            'categories',
            'totalProducts',
            'activeProducts',
            'draftProducts'
        ));
    }

    public function create(): View
    {
        $product = new Product();

        $product->setRelation('variants', collect());
        $product->setRelation('images', collect());
        $product->setRelation('specs', collect());
        $product->setRelation('contentSections', collect());
        $product->setRelation('categories', collect());

        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('admin.products.create', compact('product', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        $categoryIds = array_values(array_unique(
            array_map('intval', $validated['category_ids'])
        ));

        unset($validated['category_ids']);

        // اولین دسته‌بندی انتخاب‌شده، دسته‌بندی اصلی محصول خواهد بود.
        $mainCategoryId = $categoryIds[0];

        $images = $request->file('images', []);

        DB::transaction(function () use (
            $validated,
            $request,
            $images,
            $categoryIds,
            $mainCategoryId
        ) {
            $product = Product::create([
                'category_id' => $mainCategoryId,
                'name' => $validated['name'],
                'slug' => $validated['slug'],
                'type' => $validated['type'],
                'short_description' => $validated['short_description'] ?? null,
                'description' => $validated['description'] ?? null,
                'status' => $validated['status'],
                'is_featured' => $request->boolean('is_featured'),
                'seo_title' => $validated['seo_title'] ?? null,
                'seo_description' => $validated['seo_description'] ?? null,
                'canonical_url' => $validated['canonical_url'] ?? null,
                'published_at' => $validated['status'] === 'active' ? now() : null,
            ]);

            // ذخیره تمام دسته‌بندی‌های انتخاب‌شده
            $product->categories()->sync($categoryIds);

            foreach ($this->prepareVariants($validated, $product) as $variant) {
                unset($variant['_id']);
                $product->variants()->create($variant);
            }

            $this->syncProductDetails($product, $validated);

            $this->storeImages($product, $images);
        });

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'محصول با موفقیت ایجاد شد.');
    }

    public function edit(Product $product): View
    {
        $product->load([
            'categories',
            'variants' => fn ($query) => $query
                ->where('is_active', true)
                ->orderBy('sort_order'),
            'images' => fn ($query) => $query->orderBy('sort_order'),
            'specs' => fn ($query) => $query->orderBy('sort_order'),
            'contentSections' => fn ($query) => $query->orderBy('sort_order'),
        ]);

        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, $product);

        $categoryIds = array_values(array_unique(
            array_map('intval', $validated['category_ids'])
        ));

        unset($validated['category_ids']);

        $mainCategoryId = $categoryIds[0];

        $newImages = $request->file('images', []);

        DB::transaction(function () use (
            $validated,
            $request,
            $product,
            $newImages,
            $categoryIds,
            $mainCategoryId
        ) {
            $product->update([
                'category_id' => $mainCategoryId,
                'name' => $validated['name'],
                'slug' => $validated['slug'],
                'type' => $validated['type'],
                'short_description' => $validated['short_description'] ?? null,
                'description' => $validated['description'] ?? null,
                'status' => $validated['status'],
                'is_featured' => $request->boolean('is_featured'),
                'seo_title' => $validated['seo_title'] ?? null,
                'seo_description' => $validated['seo_description'] ?? null,
                'canonical_url' => $validated['canonical_url'] ?? null,
                'published_at' => $validated['status'] === 'active'
                    ? ($product->published_at ?? now())
                    : null,
            ]);

            // اضافه، حذف و بروزرسانی ارتباط دسته‌بندی‌ها
            $product->categories()->sync($categoryIds);

            $keptVariantIds = [];

            foreach ($this->prepareVariants($validated, $product) as $variant) {
                $variantId = $variant['_id'] ?? null;
                unset($variant['_id']);

                if ($variantId) {
                    $existingVariant = $product->variants()
                        ->whereKey($variantId)
                        ->firstOrFail();

                    $existingVariant->update($variant);
                    $keptVariantIds[] = $existingVariant->id;
                } else {
                    $createdVariant = $product->variants()->create($variant);
                    $keptVariantIds[] = $createdVariant->id;
                }
            }

            // تنوع‌هایی که از فرم حذف شده‌اند، غیرفعال می‌شوند.
            $product->variants()
                ->whereNotIn('id', $keptVariantIds)
                ->update([
                    'is_active' => false,
                    'is_default' => false,
                ]);

            $this->syncProductDetails($product, $validated);

            $this->storeImages($product, $newImages);
        });

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'تغییرات محصول با موفقیت ذخیره شد.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $imagePaths = $product->images()->pluck('image')->all();

        DB::transaction(function () use ($product) {
            $product->delete();
        });

        foreach ($imagePaths as $path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'محصول با موفقیت حذف شد.');
    }

    public function destroyImage(ProductImage $image): RedirectResponse
    {
        $product = $image->product;
        $path = $image->image;
        $wasPrimary = $image->is_primary;

        DB::transaction(function () use ($image, $product, $wasPrimary) {
            $image->delete();

            if ($wasPrimary) {
                $nextImage = $product->images()
                    ->orderBy('sort_order')
                    ->first();

                if ($nextImage) {
                    $nextImage->update(['is_primary' => true]);
                }
            }
        });

        Storage::disk('public')->delete($path);

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('success', 'تصویر حذف شد.');
    }

    /**
     * ذخیره و بروزرسانی مشخصات و بخش‌های توضیحات محصول
     */
    private function syncProductDetails(Product $product, array $validated): void
    {
        if (array_key_exists('specs', $validated)) {
            $product->specs()->delete();

            $specs = collect($validated['specs'] ?? [])
                ->filter(function ($spec) {
                    return !empty(trim((string) ($spec['name'] ?? '')))
                        && !empty(trim((string) ($spec['value'] ?? '')));
                })
                ->values()
                ->map(function ($spec, $index) {
                    return [
                        'name' => trim($spec['name']),
                        'value' => trim($spec['value']),
                        'sort_order' => $index + 1,
                    ];
                })
                ->all();

            if (!empty($specs)) {
                $product->specs()->createMany($specs);
            }
        }

        if (array_key_exists('content_sections', $validated)) {
            $product->contentSections()->delete();

            $sections = collect($validated['content_sections'] ?? [])
                ->filter(function ($section) {
                    return !empty(trim((string) ($section['title'] ?? '')))
                        && !empty(trim((string) ($section['content'] ?? '')));
                })
                ->values()
                ->map(function ($section, $index) {
                    return [
                        'title' => trim($section['title']),
                        'content' => trim($section['content']),
                        'sort_order' => $index + 1,
                    ];
                })
                ->all();

            if (!empty($sections)) {
                $product->contentSections()->createMany($sections);
            }
        }
    }

    private function validateProduct(Request $request, ?Product $product = null): array
    {
        $activeCategoryRule = Rule::exists('categories', 'id')
            ->where(fn ($query) => $query->where('is_active', true));

        $rules = [
            // دسته‌بندی‌ها به‌صورت آرایه دریافت می‌شوند.
            'category_ids' => ['required', 'array', 'min:1'],
            'category_ids.*' => [
                'required',
                'integer',
                'distinct',
                $activeCategoryRule,
            ],

            'name' => ['required', 'string', 'max:200'],
            'slug' => [
                'required',
                'string',
                'max:220',
                'alpha_dash',
                Rule::unique('products', 'slug')->ignore($product?->id),
            ],
            'type' => ['required', Rule::in(['simple', 'variable'])],
            'status' => ['required', Rule::in(['draft', 'active', 'archived'])],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'canonical_url' => ['nullable', 'url', 'max:2048'],
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],

            // مشخصات داینامیک محصول
            'specs' => ['nullable', 'array', 'max:50'],
            'specs.*.name' => [
                'nullable',
                'string',
                'max:150',
                'required_with:specs.*.value',
            ],
            'specs.*.value' => [
                'nullable',
                'string',
                'max:500',
                'required_with:specs.*.name',
            ],

            // بخش‌های توضیحات داینامیک
            'content_sections' => ['nullable', 'array', 'max:30'],
            'content_sections.*.title' => [
                'nullable',
                'string',
                'max:200',
                'required_with:content_sections.*.content',
            ],
            'content_sections.*.content' => [
                'nullable',
                'string',
                'max:50000',
                'required_with:content_sections.*.title',
            ],
        ];

        if ($request->input('type') === 'simple') {
            $rules += [
                'simple_price' => ['required', 'integer', 'min:1'],
                'simple_sale_price' => ['nullable', 'integer', 'min:1', 'lt:simple_price'],
                'simple_stock' => ['required', 'integer', 'min:0'],
                'simple_sku' => ['nullable', 'string', 'max:100'],
                'simple_purchase_limit' => ['nullable', 'integer', 'min:1'],
            ];
        } else {
            $rules += [
                'variants' => ['required', 'array', 'min:1'],
                'variants.*.id' => ['nullable', 'integer', 'distinct'],
                'variants.*.name' => ['required', 'string', 'max:150'],
                'variants.*.sku' => ['nullable', 'string', 'max:100'],
                'variants.*.price' => ['required', 'integer', 'min:1'],
                'variants.*.sale_price' => ['nullable', 'integer', 'min:1'],
                'variants.*.stock' => ['required', 'integer', 'min:0'],
                'variants.*.purchase_limit' => ['nullable', 'integer', 'min:1'],
                'variants.*.color_name' => ['nullable', 'string', 'max:50'],
                'variants.*.color_code' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
                'variants.*.attributes_text' => ['nullable', 'string', 'max:1000'],
            ];
        }

        $validated = $request->validate($rules, [
            'category_ids.required' => 'حداقل یک دسته‌بندی برای محصول انتخاب کنید.',
            'category_ids.array' => 'دسته‌بندی‌های انتخاب‌شده معتبر نیستند.',
            'category_ids.min' => 'حداقل یک دسته‌بندی برای محصول انتخاب کنید.',
            'category_ids.*.exists' => 'یکی از دسته‌بندی‌های انتخاب‌شده معتبر یا فعال نیست.',
            'category_ids.*.distinct' => 'یک دسته‌بندی را بیش از یک بار انتخاب نکنید.',

            'name.required' => 'نام محصول را وارد کنید.',
            'slug.required' => 'نامک محصول را وارد کنید.',
            'slug.unique' => 'این نامک قبلاً استفاده شده است.',
            'slug.alpha_dash' => 'نامک فقط باید شامل حروف انگلیسی، اعداد و خط تیره باشد.',
            'type.required' => 'نوع محصول را انتخاب کنید.',
            'simple_price.required' => 'قیمت محصول را وارد کنید.',
            'simple_stock.required' => 'موجودی محصول را وارد کنید.',
            'variants.required' => 'حداقل یک تنوع برای محصول تعریف کنید.',
            'variants.min' => 'حداقل یک تنوع لازم است.',
            'variants.*.name.required' => 'نام هر تنوع را وارد کنید.',
            'variants.*.price.required' => 'قیمت اصلی هر تنوع را وارد کنید.',
            'variants.*.stock.required' => 'موجودی هر تنوع را وارد کنید.',
            'variants.*.color_code.regex' => 'کد رنگ باید به شکل استاندارد مانند #E53935 باشد.',
            'images.max' => 'حداکثر ۱۰ تصویر می‌توانید انتخاب کنید.',
            'images.*.image' => 'فایل انتخاب‌شده باید تصویر باشد.',
            'images.*.mimes' => 'فرمت تصاویر باید JPG، PNG یا WebP باشد.',
            'images.*.max' => 'حجم هر تصویر نباید بیشتر از ۴ مگابایت باشد.',
            'specs.*.name.required_with' => 'عنوان مشخصه را وارد کنید.',
            'specs.*.value.required_with' => 'مقدار مشخصه را وارد کنید.',
            'content_sections.*.title.required_with' => 'عنوان بخش توضیحات را وارد کنید.',
            'content_sections.*.content.required_with' => 'متن بخش توضیحات را وارد کنید.',
        ]);

        if ($request->input('type') === 'variable') {
            foreach ($validated['variants'] as $index => $variant) {
                if (
                    !empty($variant['sale_price']) &&
                    (int) $variant['sale_price'] >= (int) $variant['price']
                ) {
                    throw ValidationException::withMessages([
                        "variants.$index.sale_price" => 'قیمت تخفیف باید کمتر از قیمت اصلی باشد.',
                    ]);
                }

                if (!empty($variant['id'])) {
                    $belongsToProduct = $product
                        && $product->variants()->whereKey($variant['id'])->exists();

                    if (!$belongsToProduct) {
                        throw ValidationException::withMessages([
                            "variants.$index.id" => 'تنوع انتخاب‌شده متعلق به این محصول نیست.',
                        ]);
                    }
                }
            }
        }

        return $validated;
    }

    private function prepareVariants(array $validated, Product $product): array
    {
        if ($validated['type'] === 'simple') {
            $existing = $product->variants()
                ->where('is_active', true)
                ->orderByDesc('is_default')
                ->orderBy('sort_order')
                ->first();

            return [[
                '_id' => $existing?->id,
                'name' => 'پیش‌فرض',
                'sku' => $validated['simple_sku'] ?? null,
                'price' => $validated['simple_price'],
                'sale_price' => $validated['simple_sale_price'] ?? null,
                'stock' => $validated['simple_stock'],
                'purchase_limit' => $validated['simple_purchase_limit'] ?? null,
                'is_default' => true,
                'is_active' => true,
                'attributes' => null,
                'sort_order' => 1,
            ]];
        }

        $variants = [];

        foreach ($validated['variants'] as $index => $variant) {
            $attributes = [];

            if (!empty($variant['attributes_text'])) {
                $lines = preg_split('/[\r\n,]+/', $variant['attributes_text']);

                foreach ($lines as $line) {
                    $parts = explode(':', $line, 2);

                    if (count($parts) !== 2) {
                        continue;
                    }

                    $key = trim($parts[0]);
                    $value = trim($parts[1]);

                    if (
                        $key !== '' &&
                        $value !== '' &&
                        !in_array($key, ['color_name', 'color_code'], true)
                    ) {
                        $attributes[$key] = $value;
                    }
                }
            }

            $colorName = trim((string) ($variant['color_name'] ?? ''));

            if ($colorName !== '') {
                $colorCode = strtoupper(trim((string) ($variant['color_code'] ?? '#808080')));

                $attributes['color_name'] = $colorName;
                $attributes['color_code'] = $colorCode;
            }

            $variants[] = [
                '_id' => $variant['id'] ?? null,
                'name' => $variant['name'],
                'sku' => $variant['sku'] ?? null,
                'price' => $variant['price'],
                'sale_price' => $variant['sale_price'] ?? null,
                'stock' => $variant['stock'],
                'purchase_limit' => $variant['purchase_limit'] ?? null,
                'is_default' => $index === 0,
                'is_active' => true,
                'attributes' => $attributes ?: null,
                'sort_order' => $index + 1,
            ];
        }

        return $variants;
    }

    private function storeImages(Product $product, array $images): void
    {
        foreach ($images as $image) {
            $path = $image->store('products', 'public');

            $product->images()->create([
                'image' => $path,
                'alt' => $product->name,
                'is_primary' => !$product->images()->exists(),
                'sort_order' => ($product->images()->max('sort_order') ?? 0) + 1,
            ]);
        }
    }
}
