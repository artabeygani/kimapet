<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Products Index
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | دریافت دسته‌بندی‌های انتخاب‌شده
        |--------------------------------------------------------------------------
        */

        $hasCategoryFilter = $request->exists('categories');

        if ($hasCategoryFilter) {
            $rawCategories = $request->input('categories', []);
        } elseif ($request->filled('category')) {
            // سازگاری با لینک‌های قدیمی
            $rawCategories = [$request->input('category')];
        } else {
            $rawCategories = [];
        }

        if (!is_array($rawCategories)) {
            $rawCategories = [$rawCategories];
        }

        $categorySlugs = collect($rawCategories)
            ->filter(fn ($slug) => is_string($slug) && trim($slug) !== '')
            ->map(fn ($slug) => trim($slug))
            ->unique()
            ->take(50)
            ->values();

        /*
        |--------------------------------------------------------------------------
        | دریافت دسته‌بندی‌های معتبر
        |--------------------------------------------------------------------------
        */

        $selectedCategories = Category::query()
            ->active()
            ->whereIn('slug', $categorySlugs)
            ->orderBy('sort_order')
            ->get([
                'id',
                'parent_id',
                'name',
                'slug',
                'sort_order',
            ]);

        $selectedCategorySlugs = $selectedCategories->pluck('slug')->all();

        /*
        |--------------------------------------------------------------------------
        | تبدیل دسته‌های اصلی به شناسه زیر‌دسته‌های فعال
        |--------------------------------------------------------------------------
        */

        $parentIds = $selectedCategories
            ->whereNull('parent_id')
            ->pluck('id');

        $categoryIds = $selectedCategories->pluck('id');

        if ($parentIds->isNotEmpty()) {
            $childIds = Category::query()
                ->active()
                ->whereIn('parent_id', $parentIds)
                ->pluck('id');

            $categoryIds = $categoryIds->merge($childIds);
        }

        $categoryIds = $categoryIds->unique()->values();

        /*
        |--------------------------------------------------------------------------
        | جستجوی پایه محصولات
        |--------------------------------------------------------------------------
        */

        $query = Product::query()
            ->with([
                'primaryImage',
                'defaultVariant' => function ($q) {
                    $q->where('is_active', true);
                },
                'variants' => function ($q) {
                    $q->where('is_active', true)
                        ->orderBy('sort_order');
                },
                'category',
            ])
            ->active()
            ->whereHas('variants', function ($q) {
                $q->where('is_active', true);
            });

        /*
        |--------------------------------------------------------------------------
        | فیلتر چنددسته‌ای
        |--------------------------------------------------------------------------
        */

        if ($categorySlugs->isNotEmpty()) {
            if ($selectedCategories->isEmpty() || $categoryIds->isEmpty()) {
                // نامک نامعتبر نباید باعث نمایش همه محصولات شود
                $query->whereRaw('1 = 0');
            } else {
                $query->whereHas('categories', function ($q) use ($categoryIds) {
                    $q->whereIn('categories.id', $categoryIds->all());
                });
            }
        }

        /*
        |--------------------------------------------------------------------------
        | جستجوی نام و توضیحات
        |--------------------------------------------------------------------------
        */

        $rawSearch = $request->query('q', '');
        $search = is_string($rawSearch) ? trim($rawSearch) : '';

        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        /*
        |--------------------------------------------------------------------------
        | فقط محصولات تخفیف‌دار
        |--------------------------------------------------------------------------
        */

        $discountOnly = $request->boolean('discount');

        if ($discountOnly) {
            $query->whereHas('variants', function ($q) {
                $q->where('is_active', true)
                    ->whereNotNull('sale_price')
                    ->whereColumn('sale_price', '<', 'price');
            });
        }

        /*
        |--------------------------------------------------------------------------
        | مرتب‌سازی
        |--------------------------------------------------------------------------
        */

        $allowedSorts = ['newest', 'price_asc', 'price_desc'];
        $sort = $request->query('sort', 'newest');

        if (!is_string($sort) || !in_array($sort, $allowedSorts, true)) {
            $sort = 'newest';
        }

        switch ($sort) {
            case 'price_asc':
                $query->withMin([
                    'variants as catalog_sort_price' => function ($q) {
                        $q->where('is_active', true);
                    },
                ], 'price');

                $query->orderBy('catalog_sort_price', 'asc')
                    ->orderByDesc('published_at');
                break;

            case 'price_desc':
                $query->withMin([
                    'variants as catalog_sort_price' => function ($q) {
                        $q->where('is_active', true);
                    },
                ], 'price');

                $query->orderBy('catalog_sort_price', 'desc')
                    ->orderByDesc('published_at');
                break;

            default:
                $query->latest('published_at')
                    ->orderByDesc('id');
                break;
        }

        /*
        |--------------------------------------------------------------------------
        | صفحه‌بندی
        |--------------------------------------------------------------------------
        */

        $products = $query->paginate(12)->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | درخت دسته‌بندی‌های فعال
        |--------------------------------------------------------------------------
        */

        $categories = Category::query()
            ->active()
            ->parents()
            ->with([
                'children' => function ($q) {
                    $q->active()->orderBy('sort_order');
                },
            ])
            ->orderBy('sort_order')
            ->get();

        return view('site.products.index', compact(
            'products',
            'categories',
            'selectedCategories',
            'selectedCategorySlugs',
            'sort',
            'search',
            'discountOnly'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Product Details
    |--------------------------------------------------------------------------
    */

    public function show(string $slug)
    {
        /*
        |--------------------------------------------------------------------------
        | دریافت محصول و اطلاعات وابسته
        |--------------------------------------------------------------------------
        */

        $product = Product::query()
            ->with([
                'images' => function ($q) {
                    $q->orderBy('sort_order');
                },

                'variants' => function ($q) {
                    $q->where('is_active', true)
                        ->orderBy('sort_order');
                },

                'defaultVariant' => function ($q) {
                    $q->where('is_active', true);
                },

                'primaryImage',

                'category',

                'categories',

                'specs' => function ($q) {
                    $q->orderBy('sort_order');
                },

                'contentSections' => function ($q) {
                    $q->orderBy('sort_order');
                },
            ])
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        | دریافت نظرات تأییدشده
        |--------------------------------------------------------------------------
        |
        | فقط نظراتی که مدیر تأیید کرده نمایش داده می‌شوند.
        | صفحه‌بندی مستقل برای نظرات در نظر گرفته شده است.
        |
        */

        $reviews = $product->approvedReviews()
            ->with('customer')
            ->latest()
            ->paginate(5, ['*'], 'reviews_page')
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | محاسبه امتیاز واقعی محصول
        |--------------------------------------------------------------------------
        */

        $reviewStats = $product->approvedReviews()
            ->selectRaw('
                COUNT(*) as total,
                AVG(rating) as average,
                SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END) as rating_5,
                SUM(CASE WHEN rating = 4 THEN 1 ELSE 0 END) as rating_4,
                SUM(CASE WHEN rating = 3 THEN 1 ELSE 0 END) as rating_3,
                SUM(CASE WHEN rating = 2 THEN 1 ELSE 0 END) as rating_2,
                SUM(CASE WHEN rating = 1 THEN 1 ELSE 0 END) as rating_1
            ')
            ->first();

        $reviewCount = (int) ($reviewStats->total ?? 0);

        $averageRating = $reviewCount > 0
            ? round((float) $reviewStats->average, 1)
            : 0;

        $ratingDistribution = [
            5 => (int) ($reviewStats->rating_5 ?? 0),
            4 => (int) ($reviewStats->rating_4 ?? 0),
            3 => (int) ($reviewStats->rating_3 ?? 0),
            2 => (int) ($reviewStats->rating_2 ?? 0),
            1 => (int) ($reviewStats->rating_1 ?? 0),
        ];

        /*
        |--------------------------------------------------------------------------
        | وضعیت نظر مشتری فعلی
        |--------------------------------------------------------------------------
        */

        $customer = Auth::guard('customer')->user();

        $customerReview = null;

        if ($customer) {
            $customerReview = $product->reviews()
                ->where('customer_id', $customer->id)
                ->first();
        }

        /*
        |--------------------------------------------------------------------------
        | دسته‌بندی‌های محصول برای محصولات مرتبط
        |--------------------------------------------------------------------------
        */

        $productCategoryIds = $product->categories
            ->pluck('id');

        // پشتیبانی از محصولات قدیمی که هنوز دسته اصلی دارند
        if ($productCategoryIds->isEmpty() && $product->category_id) {
            $productCategoryIds = collect([$product->category_id]);
        }

        /*
        |--------------------------------------------------------------------------
        | محصولات مرتبط
        |--------------------------------------------------------------------------
        */

        $relatedQuery = Product::query()
            ->with([
                'primaryImage',

                'defaultVariant' => function ($q) {
                    $q->where('is_active', true);
                },

                'variants' => function ($q) {
                    $q->where('is_active', true)
                        ->orderBy('sort_order');
                },

                'category',
            ])
            ->active()
            ->where('id', '!=', $product->id)
            ->whereHas('variants', function ($q) {
                $q->where('is_active', true);
            });

        if ($productCategoryIds->isNotEmpty()) {
            $relatedQuery->where(function ($q) use ($productCategoryIds) {
                $q->whereHas('categories', function ($categoryQuery) use ($productCategoryIds) {
                    $categoryQuery->whereIn(
                        'categories.id',
                        $productCategoryIds->all()
                    );
                });

                // سازگاری با محصولات قدیمی
                $q->orWhereIn('category_id', $productCategoryIds->all());
            });
        } else {
            // اگر محصول دسته‌بندی ندارد، محصول مرتبطی نمایش داده نشود
            $relatedQuery->whereRaw('1 = 0');
        }

        $related = $relatedQuery
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | اطلاعات SEO
        |--------------------------------------------------------------------------
        */

        $seoTitle = $product->seo_title ?: $product->name;

        $seoDescription = $product->seo_description
            ?: $product->short_description
            ?: '';

        /*
        |--------------------------------------------------------------------------
        | ارسال اطلاعات به صفحه
        |--------------------------------------------------------------------------
        */

        return view('site.products.show', compact(
            'product',
            'related',
            'reviews',
            'reviewStats',
            'reviewCount',
            'averageRating',
            'ratingDistribution',
            'customerReview',
            'seoTitle',
            'seoDescription'
        ));
    }
}
