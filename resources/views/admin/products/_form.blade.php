
@php
    $isEdit = $product->exists;
// دسته‌بندی‌های انتخاب‌شده محصول
$selectedCategoryIds = old('category_ids');

if ($selectedCategoryIds === null) {
    $selectedCategoryIds = $isEdit
        ? $product->categories->pluck('id')->toArray()
        : [];

    // سازگاری با محصولاتی که هنوز دسته‌بندی واسط ندارند
    if (empty($selectedCategoryIds) && $product->category_id) {
        $selectedCategoryIds = [$product->category_id];
    }
}

$selectedCategoryIds = array_map('strval', $selectedCategoryIds);
    $productVariants = $product->relationLoaded('variants')
        ? $product->variants
        : $product->variants()->where('is_active', true)->orderBy('sort_order')->get();

    $defaultVariant = $productVariants->firstWhere('is_default', true)
        ?? $productVariants->first();

    $currentType = old('type', $product->type ?? 'simple');
    $variantRows = old('variants');

    if ($variantRows === null && $isEdit && $currentType === 'variable') {
        $variantRows = $productVariants->map(function ($variant) {
            $attributes = collect($variant->attributes ?? []);

            $attributesText = $attributes
                ->except(['color_name', 'color_code'])
                ->map(fn ($value, $key) => $key . ': ' . $value)
                ->implode("\n");

            return [
                'id' => $variant->id,
                'name' => $variant->name,
                'sku' => $variant->sku,
                'price' => $variant->price,
                'sale_price' => $variant->sale_price,
                'stock' => $variant->stock,
                'purchase_limit' => $variant->purchase_limit,
                'color_name' => $attributes->get('color_name', ''),
                'color_code' => $attributes->get('color_code', '#808080'),
                'attributes_text' => $attributesText,
            ];
        })->toArray();
    }

    if ($variantRows === null || count($variantRows) === 0) {
        $variantRows = [[
            'name' => '',
            'sku' => '',
            'price' => '',
            'sale_price' => '',
            'stock' => 0,
            'purchase_limit' => '',
            'color_name' => '',
            'color_code' => '#808080',
            'attributes_text' => '',
        ]];
    }

    // مشخصات محصول
    $specRows = old('specs');

    if ($specRows === null) {
        $specRows = $isEdit
            ? $product->specs->map(fn ($spec) => [
                'name' => $spec->name,
                'value' => $spec->value,
            ])->toArray()
            : [];
    }

    if (empty($specRows)) {
        $specRows = [['name' => '', 'value' => '']];
    }

    // بخش‌های توضیحات
    $contentRows = old('content_sections');

    if ($contentRows === null) {
        $contentRows = $isEdit
            ? $product->contentSections->map(fn ($section) => [
                'title' => $section->title,
                'content' => $section->content,
            ])->toArray()
            : [];
    }

    if (empty($contentRows)) {
        $contentRows = [['title' => '', 'content' => '']];
    }
@endphp

<div class="product-form">

    <div class="product-main-column">

        {{-- اطلاعات اصلی --}}
        <div class="product-card">
            <div class="product-card-header">
                <h3>اطلاعات اصلی محصول</h3>
                <p>نام، دسته‌بندی و توضیحات اولیه محصول را وارد کنید.</p>
            </div>

            <div class="product-card-body">

                <div class="form-group">
                    <label>نام محصول <span class="required">*</span></label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $product->name) }}"
                        placeholder="مثلاً قلاده گردنی سگ مدل کلاسیک"
                        maxlength="200"
                        required
                    >
                    @error('name') <small class="field-error">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>نامک محصول <span class="required">*</span></label>
                    <input
                        type="text"
                        name="slug"
                        dir="ltr"
                        value="{{ old('slug', $product->slug) }}"
                        placeholder="classic-dog-collar"
                        maxlength="220"
                        required
                    >
                    @error('slug') <small class="field-error">{{ $message }}</small> @enderror
                </div>

                
<div class="form-group">
    <label>
        دسته‌بندی‌های محصول
        <span class="required">*</span>
    </label>

    <div class="category-checkbox-list">

        @foreach($categories as $category)
            <label class="category-checkbox-item">

                <input
                    type="checkbox"
                    name="category_ids[]"
                    value="{{ $category->id }}"
                    @checked(in_array(
                        (string) $category->id,
                        $selectedCategoryIds,
                        true
                    ))
                >

                <span>
                    {{ $category->parent_id ? '— ' : '' }}{{ $category->name }}
                </span>

            </label>
        @endforeach

    </div>

    <small class="field-hint">
        می‌توانید یک محصول را به چند دسته‌بندی متصل کنید.
        اولین دسته‌بندی انتخاب‌شده در ترتیب فهرست، دسته اصلی محصول خواهد بود.
    </small>

    @error('category_ids')
        <small class="field-error">{{ $message }}</small>
    @enderror

    @error('category_ids.*')
        <small class="field-error">{{ $message }}</small>
    @enderror
</div>


                <div class="form-group">
                    <label>توضیح کوتاه</label>
                    <textarea
                        name="short_description"
                        rows="3"
                        maxlength="500"
                        placeholder="توضیح مختصر محصول برای نمایش در کارت محصول..."
                    >{{ old('short_description', $product->short_description) }}</textarea>
                    @error('short_description') <small class="field-error">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>توضیحات قدیمی محصول</label>
                    <textarea
                        name="description"
                        rows="6"
                        placeholder="در صورت نیاز توضیحات کلی و قدیمی محصول را اینجا نگه دارید..."
                    >{{ old('description', $product->description) }}</textarea>
                    <small class="field-hint">
                        این فیلد برای حفظ توضیحات قبلی محصولات است. برای ساخت توضیحات بخش‌بندی‌شده از قسمت پایین استفاده کنید.
                    </small>
                    @error('description') <small class="field-error">{{ $message }}</small> @enderror
                </div>

            </div>
        </div>


        {{-- مشخصات داینامیک --}}
        <div class="product-card">
            <div class="product-card-header">
                <h3>مشخصات محصول</h3>
                <p>هر تعداد مشخصه که نیاز دارید اضافه کنید؛ مانند جنس، وزن، ابعاد، برند و...</p>
            </div>

            <div class="product-card-body">

                <div id="specs-container" class="dynamic-items">

                    @foreach($specRows as $index => $spec)
                        <div class="dynamic-item spec-item">

                            <div class="dynamic-item-header">
                                <strong>مشخصه {{ $index + 1 }}</strong>

                                <div class="dynamic-actions">
                                    <button type="button" class="move-item-up" title="انتقال به بالا">↑</button>
                                    <button type="button" class="move-item-down" title="انتقال به پایین">↓</button>
                                    <button type="button" class="remove-dynamic-item">حذف</button>
                                </div>
                            </div>

                            <div class="form-grid">

                                <div class="form-group">
                                    <label>عنوان مشخصه</label>
                                    <input
                                        type="text"
                                        name="specs[{{ $index }}][name]"
                                        value="{{ $spec['name'] ?? '' }}"
                                        maxlength="150"
                                        placeholder="مثلاً جنس"
                                    >
                                </div>

                                <div class="form-group">
                                    <label>مقدار مشخصه</label>
                                    <input
                                        type="text"
                                        name="specs[{{ $index }}][value]"
                                        value="{{ $spec['value'] ?? '' }}"
                                        maxlength="500"
                                        placeholder="مثلاً پارچه مخمل"
                                    >
                                </div>

                            </div>
                        </div>
                    @endforeach

                </div>

                <button type="button" class="dynamic-add-btn" id="add-spec">
                    ＋ افزودن مشخصه جدید
                </button>

                @error('specs.*.name') <small class="field-error">{{ $message }}</small> @enderror
                @error('specs.*.value') <small class="field-error">{{ $message }}</small> @enderror

            </div>
        </div>


        {{-- بخش‌های توضیحات --}}
        <div class="product-card">
            <div class="product-card-header">
                <h3>توضیحات بخش‌بندی‌شده</h3>
                <p>توضیحات محصول را به قسمت‌های مستقل و مرتب تقسیم کنید.</p>
            </div>

            <div class="product-card-body">

                <div id="content-sections-container" class="dynamic-items">

                    @foreach($contentRows as $index => $section)
                        <div class="dynamic-item content-section-item">

                            <div class="dynamic-item-header">
                                <strong>بخش توضیحات {{ $index + 1 }}</strong>

                                <div class="dynamic-actions">
                                    <button type="button" class="move-item-up" title="انتقال به بالا">↑</button>
                                    <button type="button" class="move-item-down" title="انتقال به پایین">↓</button>
                                    <button type="button" class="remove-dynamic-item">حذف</button>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>عنوان بخش</label>
                                <input
                                    type="text"
                                    name="content_sections[{{ $index }}][title]"
                                    value="{{ $section['title'] ?? '' }}"
                                    maxlength="200"
                                    placeholder="مثلاً ویژگی‌ها و مزایا"
                                >
                            </div>

                            <div class="form-group">
                                <label>متن توضیحات</label>
                                <textarea
                                    name="content_sections[{{ $index }}][content]"
                                    rows="5"
                                    maxlength="50000"
                                    placeholder="توضیحات این بخش را وارد کنید..."
                                >{{ $section['content'] ?? '' }}</textarea>
                            </div>

                        </div>
                    @endforeach

                </div>

                <button type="button" class="dynamic-add-btn" id="add-content-section">
                    ＋ افزودن بخش توضیحات
                </button>

                @error('content_sections.*.title') <small class="field-error">{{ $message }}</small> @enderror
                @error('content_sections.*.content') <small class="field-error">{{ $message }}</small> @enderror

            </div>
        </div>


        {{-- نوع محصول و قیمت‌گذاری --}}
        <div class="product-card">
            <div class="product-card-header">
                <h3>نوع و قیمت‌گذاری محصول</h3>
                <p>برای محصولاتی با رنگ، سایز یا وزن متفاوت، گزینه متغیر را انتخاب کنید.</p>
            </div>

            <div class="product-card-body">

                <div class="product-type-options">
                    <label class="type-option">
                        <input type="radio" name="type" value="simple" @checked($currentType === 'simple')>
                        <span>
                            <strong>محصول ساده</strong>
                            <small>یک قیمت و یک موجودی</small>
                        </span>
                    </label>

                    <label class="type-option">
                        <input type="radio" name="type" value="variable" @checked($currentType === 'variable')>
                        <span>
                            <strong>محصول متغیر</strong>
                            <small>چند رنگ، سایز، وزن یا مدل با قیمت جداگانه</small>
                        </span>
                    </label>
                </div>

                {{-- محصول ساده --}}
                <div id="simple-product-fields" class="variant-section">

                    <div class="section-description">
                        اطلاعات قیمت و موجودی محصول ساده
                    </div>

                    <div class="form-grid">

                        <div class="form-group">
                            <label>قیمت اصلی (تومان) <span class="required">*</span></label>
                            <input
                                type="number"
                                name="simple_price"
                                min="1"
                                value="{{ old('simple_price', $defaultVariant?->price) }}"
                                placeholder="مثلاً 850000"
                            >
                            @error('simple_price') <small class="field-error">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group">
                            <label>قیمت تخفیف (تومان)</label>
                            <input
                                type="number"
                                name="simple_sale_price"
                                min="1"
                                value="{{ old('simple_sale_price', $defaultVariant?->sale_price) }}"
                                placeholder="اختیاری"
                            >
                            @error('simple_sale_price') <small class="field-error">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group">
                            <label>موجودی <span class="required">*</span></label>
                            <input
                                type="number"
                                name="simple_stock"
                                min="0"
                                value="{{ old('simple_stock', $defaultVariant?->stock ?? 0) }}"
                            >
                            @error('simple_stock') <small class="field-error">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group">
                            <label>کد محصول (SKU)</label>
                            <input
                                type="text"
                                name="simple_sku"
                                dir="ltr"
                                value="{{ old('simple_sku', $defaultVariant?->sku) }}"
                                placeholder="PET-001"
                            >
                        </div>

                        <div class="form-group">
                            <label>محدودیت خرید در هر سفارش</label>
                            <input
                                type="number"
                                name="simple_purchase_limit"
                                min="1"
                                value="{{ old('simple_purchase_limit', $defaultVariant?->purchase_limit) }}"
                                placeholder="بدون محدودیت"
                            >
                        </div>

                    </div>
                </div>


                {{-- محصول متغیر --}}
                <div id="variable-product-fields" class="variant-section" style="display:none;">

                    <div class="section-description">
                        هر رنگ، سایز یا وزن را به‌صورت یک تنوع جدا ثبت کنید. هر تنوع قیمت، تخفیف و موجودی مستقل دارد.
                    </div>

                    <div id="variants-container">

                        @foreach($variantRows as $index => $variant)
                            <div class="variant-item">

                                <div class="variant-item-header">
                                    <strong>تنوع محصول {{ $index + 1 }}</strong>
                                    <button type="button" class="remove-variant">حذف تنوع</button>
                                </div>

                                @if(!empty($variant['id']))
                                    <input
                                        type="hidden"
                                        name="variants[{{ $index }}][id]"
                                        value="{{ $variant['id'] }}"
                                    >
                                @endif

                                <div class="form-grid">

                                    <div class="form-group">
                                        <label>نام تنوع <span class="required">*</span></label>
                                        <input
                                            type="text"
                                            name="variants[{{ $index }}][name]"
                                            value="{{ $variant['name'] ?? '' }}"
                                            placeholder="مثلاً قلاده قرمز"
                                            maxlength="150"
                                            required
                                        >
                                    </div>

                                    <div class="form-group">
                                        <label>کد محصول (SKU)</label>
                                        <input
                                            type="text"
                                            name="variants[{{ $index }}][sku]"
                                            dir="ltr"
                                            value="{{ $variant['sku'] ?? '' }}"
                                            placeholder="COLLAR-RED"
                                            maxlength="100"
                                        >
                                    </div>

                                    <div class="form-group">
                                        <label>نام رنگ</label>
                                        <input
                                            type="text"
                                            name="variants[{{ $index }}][color_name]"
                                            value="{{ $variant['color_name'] ?? '' }}"
                                            placeholder="مثلاً قرمز، آبی، طوسی"
                                            maxlength="50"
                                        >
                                        <small class="field-hint">برای تنوع رنگی نام رنگ را وارد کنید.</small>
                                    </div>

                                    <div class="form-group">
                                        <label>کد رنگ</label>
                                        <div class="variant-color-picker">
                                            <input
                                                type="color"
                                                name="variants[{{ $index }}][color_code]"
                                                value="{{ $variant['color_code'] ?? '#808080' }}"
                                                aria-label="انتخاب کد رنگ"
                                            >
                                            <span>رنگ را انتخاب کنید.</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>قیمت اصلی (تومان) <span class="required">*</span></label>
                                        <input
                                            type="number"
                                            name="variants[{{ $index }}][price]"
                                            min="1"
                                            value="{{ $variant['price'] ?? '' }}"
                                            placeholder="مثلاً 350000"
                                            required
                                        >
                                    </div>

                                    <div class="form-group">
                                        <label>قیمت تخفیف (تومان)</label>
                                        <input
                                            type="number"
                                            name="variants[{{ $index }}][sale_price]"
                                            min="1"
                                            value="{{ $variant['sale_price'] ?? '' }}"
                                            placeholder="اختیاری"
                                        >
                                    </div>

                                    <div class="form-group">
                                        <label>موجودی <span class="required">*</span></label>
                                        <input
                                            type="number"
                                            name="variants[{{ $index }}][stock]"
                                            min="0"
                                            value="{{ $variant['stock'] ?? 0 }}"
                                            required
                                        >
                                    </div>

                                    <div class="form-group">
                                        <label>محدودیت خرید</label>
                                        <input
                                            type="number"
                                            name="variants[{{ $index }}][purchase_limit]"
                                            min="1"
                                            value="{{ $variant['purchase_limit'] ?? '' }}"
                                            placeholder="بدون محدودیت"
                                        >
                                    </div>

                                    <div class="form-group full-width">
                                        <label>سایر ویژگی‌ها</label>
                                        <textarea
                                            name="variants[{{ $index }}][attributes_text]"
                                            rows="2"
                                            placeholder="وزن: ۲ کیلوگرم&#10;جنس: سیلیکون"
                                        >{{ $variant['attributes_text'] ?? '' }}</textarea>
                                        <small class="field-hint">هر ویژگی را در یک خط و با قالب «نام: مقدار» وارد کنید.</small>
                                    </div>

                                </div>
                            </div>
                        @endforeach

                    </div>

                    <button type="button" id="add-variant" class="add-variant-btn">
                        ＋ افزودن تنوع جدید
                    </button>

                    @error('variants') <small class="field-error">{{ $message }}</small> @enderror
                    @error('variants.*.color_code') <small class="field-error">{{ $message }}</small> @enderror

                </div>

            </div>
        </div>


        {{-- تصاویر --}}
        <div class="product-card">
            <div class="product-card-header">
                <h3>تصاویر محصول</h3>
                <p>حداکثر ۱۰ تصویر با فرمت JPG، PNG یا WebP انتخاب کنید.</p>
            </div>

            <div class="product-card-body">

                @if($isEdit && $product->images->isNotEmpty())
                    <div class="existing-images">
                        @foreach($product->images as $image)
                            <div class="existing-image-item">
                                <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $image->alt ?: $product->name }}">

                                @if($image->is_primary)
                                    <span class="primary-image-label">تصویر اصلی</span>
                                @endif

                                <button
                                    type="button"
                                    class="remove-image"
                                    data-delete-url="{{ route('admin.products.images.destroy', ['image' => $image->id]) }}"
                                    data-token="{{ csrf_token() }}"
                                    title="حذف تصویر"
                                    aria-label="حذف تصویر"
                                >×</button>
                            </div>
                        @endforeach
                    </div>
                @endif

                <label for="product-images" class="images-upload-area">
                    <span>＋</span>
                    <strong>انتخاب تصاویر محصول</strong>
                    <small>می‌توانید چند تصویر را هم‌زمان انتخاب کنید.</small>
                </label>

                <input
                    type="file"
                    name="images[]"
                    id="product-images"
                    accept="image/jpeg,image/png,image/webp"
                    multiple
                    hidden
                >

                <div id="new-images-preview" class="new-images-preview"></div>

                @error('images') <small class="field-error">{{ $message }}</small> @enderror
                @error('images.*') <small class="field-error">{{ $message }}</small> @enderror

            </div>
        </div>


        {{-- تنظیمات سئو --}}
        <div class="product-card">
            <div class="product-card-header">
                <h3>تنظیمات سئو</h3>
                <p>اطلاعات موتورهای جستجو برای صفحه محصول.</p>
            </div>

            <div class="product-card-body">

                <div class="form-group">
                    <label>عنوان سئو</label>
                    <input
                        type="text"
                        name="seo_title"
                        value="{{ old('seo_title', $product->seo_title) }}"
                        placeholder="خرید محصول با بهترین قیمت"
                        maxlength="255"
                    >
                    @error('seo_title') <small class="field-error">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>توضیحات متا</label>
                    <textarea
                        name="seo_description"
                        rows="3"
                        maxlength="500"
                        placeholder="توضیحات کوتاه صفحه محصول برای گوگل..."
                    >{{ old('seo_description', $product->seo_description) }}</textarea>
                    @error('seo_description') <small class="field-error">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>آدرس Canonical</label>
                    <input
                        type="url"
                        name="canonical_url"
                        dir="ltr"
                        value="{{ old('canonical_url', $product->canonical_url) }}"
                        placeholder="https://example.com/product/example"
                    >
                    @error('canonical_url') <small class="field-error">{{ $message }}</small> @enderror
                </div>

            </div>
        </div>

    </div>


    {{-- ستون تنظیمات انتشار --}}
    <div class="product-side-column">

        <div class="product-card">
            <div class="product-card-header">
                <h3>انتشار محصول</h3>
            </div>

            <div class="product-card-body">

                <div class="form-group">
                    <label>وضعیت</label>
                    <select name="status">
                        <option value="draft" @selected(old('status', $product->status ?? 'draft') === 'draft')>پیش‌نویس</option>
                        <option value="active" @selected(old('status', $product->status ?? 'draft') === 'active')>فعال و منتشرشده</option>
                        <option value="archived" @selected(old('status', $product->status ?? 'draft') === 'archived')>بایگانی‌شده</option>
                    </select>
                    @error('status') <small class="field-error">{{ $message }}</small> @enderror
                </div>

                <div class="featured-row">
                    <div>
                        <strong>محصول ویژه</strong>
                        <small>نمایش در بخش محصولات ویژه</small>
                    </div>

                    <label class="switch">
                        <input
                            type="checkbox"
                            name="is_featured"
                            value="1"
                            @checked(old('is_featured', $product->is_featured ?? false))
                        >
                        <span class="switch-slider"></span>
                    </label>
                </div>

                <button type="submit" class="save-product-btn">
                    {{ $isEdit ? 'ذخیره تغییرات محصول' : 'ثبت محصول' }}
                </button>

                <a href="{{ route('admin.products.index') }}" class="cancel-product-btn">
                    انصراف
                </a>

            </div>
        </div>

        <div class="product-help-card">
            <strong>نکته مهم</strong>
            <p>
                برای محصول ساده یک قیمت و موجودی ثبت کنید. برای محصول متغیر، هر رنگ یا سایز را جداگانه بسازید؛
                قیمت اصلی، قیمت تخفیف و موجودی هر تنوع مستقل ذخیره می‌شود.
            </p>
        </div>

    </div>

</div>


@push('styles')
<style>
.product-form{
    display:grid;
    grid-template-columns:minmax(0,1fr) 290px;
    gap:20px;
    align-items:start;
}

.product-main-column,
.product-side-column{
    display:flex;
    flex-direction:column;
    gap:20px;
    min-width:0;
}

.product-card{
    background:#fff;
    border:1px solid #e9edf3;
    border-radius:13px;
    overflow:hidden;
}

.product-card-header{
    padding:19px 22px;
    border-bottom:1px solid #edf0f4;
}

.product-card-header h3{
    margin:0 0 6px;
    font-size:14px;
    color:#233b62;
}

.product-card-header p{
    margin:0;
    font-size:11px;
    color:#929baa;
    line-height:1.8;
}

.product-card-body{
    padding:22px;
}

.form-group{
    margin-bottom:19px;
    min-width:0;
}

.form-group:last-child{
    margin-bottom:0;
}

.form-group label{
    display:block;
    font-size:12px;
    font-weight:600;
    color:#34445d;
    margin-bottom:8px;
}

.required{
    color:#f05a28;
}

.form-group input,
.form-group select,
.form-group textarea{
    width:100%;
    max-width:100%;
    border:1px solid #e0e5ec;
    background:#fff;
    border-radius:8px;
    padding:11px 12px;
    font-family:inherit;
    font-size:12px;
    color:#26364f;
    outline:none;
    transition:.2s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus{
    border-color:#f05a28;
    box-shadow:0 0 0 3px rgba(240,90,40,.08);
}

.form-group textarea{
    resize:vertical;
    line-height:1.9;
}

.field-error{
    display:block;
    color:#dc3545;
    font-size:11px;
    margin-top:7px;
    line-height:1.8;
}

.field-hint{
    display:block;
    color:#929baa;
    font-size:10px;
    margin-top:7px;
    line-height:1.8;
}

.form-grid{
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:0 16px;
}

.full-width{
    grid-column:1/-1;
}

.product-type-options{
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:12px;
    margin-bottom:23px;
}

.type-option{
    display:flex;
    align-items:center;
    gap:10px;
    padding:15px;
    border:1px solid #e5e9ef;
    border-radius:10px;
    cursor:pointer;
}

.type-option:has(input:checked){
    border-color:#f05a28;
    background:#fff8f4;
}

.type-option input{
    accent-color:#f05a28;
}

.type-option strong{
    display:block;
    color:#34445d;
    font-size:12px;
}

.type-option small{
    display:block;
    color:#929baa;
    font-size:10px;
    margin-top:5px;
    line-height:1.7;
}

.variant-section{
    margin-top:3px;
}

.section-description{
    font-size:12px;
    font-weight:600;
    color:#53647f;
    margin-bottom:18px;
    line-height:1.8;
}

.variant-item{
    border:1px solid #e8edf3;
    border-radius:11px;
    padding:17px;
    margin-bottom:14px;
    background:#fcfcfd;
}

.variant-item-header{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    margin-bottom:17px;
}

.variant-item-header strong{
    font-size:12px;
    color:#233b62;
}

.remove-variant{
    border:0;
    background:#fff0ee;
    color:#d9534f;
    border-radius:7px;
    padding:7px 10px;
    font-family:inherit;
    font-size:10px;
    cursor:pointer;
}

.add-variant-btn{
    width:100%;
    border:1px dashed #f05a28;
    background:#fff8f4;
    color:#e65325;
    padding:12px;
    border-radius:9px;
    font-family:inherit;
    font-size:12px;
    cursor:pointer;
}

.variant-color-picker{
    display:flex;
    min-height:43px;
    align-items:center;
    gap:12px;
    padding:5px 10px;
    border:1px solid #e0e5ec;
    border-radius:8px;
    background:#fff;
}

.variant-color-picker input[type=color]{
    width:39px;
    height:32px;
    flex:0 0 39px;
    padding:2px;
    border:1px solid #e2e6ed;
    border-radius:7px;
    background:#fff;
    cursor:pointer;
}

.variant-color-picker span{
    color:#929baa;
    font-size:10px;
}


/* مشخصات و توضیحات داینامیک */

.dynamic-items{
    display:flex;
    flex-direction:column;
    gap:14px;
    min-width:0;
}

.dynamic-item{
    background:#fcfcfd;
    border:1px solid #e8edf3;
    border-radius:11px;
    padding:16px;
    min-width:0;
}

.dynamic-item-header{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    margin-bottom:17px;
}

.dynamic-item-header strong{
    font-size:12px;
    color:#233b62;
}

.dynamic-actions{
    display:flex;
    align-items:center;
    gap:6px;
    flex-shrink:0;
}

.dynamic-actions button{
    min-width:31px;
    height:30px;
    border:0;
    border-radius:7px;
    font-family:inherit;
    font-size:12px;
    cursor:pointer;
    transition:.2s;
}

.move-item-up,
.move-item-down{
    background:#edf2f8;
    color:#344b6c;
}

.move-item-up:hover,
.move-item-down:hover{
    background:#dce6f2;
}

.remove-dynamic-item{
    padding:0 10px;
    background:#fff0ee;
    color:#d9534f;
}

.remove-dynamic-item:hover{
    background:#ffe0dc;
}

.dynamic-add-btn{
    width:100%;
    margin-top:15px;
    padding:12px;
    border:1px dashed #f05a28;
    border-radius:9px;
    background:#fff8f4;
    color:#e65325;
    font-family:inherit;
    font-size:12px;
    cursor:pointer;
    transition:.2s;
}

.dynamic-add-btn:hover{
    background:#fff0e8;
    border-color:#d94a1f;
}


/* تصاویر */

.images-upload-area{
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    gap:8px;
    min-height:140px;
    border:1px dashed #d6dce5;
    border-radius:10px;
    background:#fafbfd;
    cursor:pointer;
    color:#53647f;
}

.images-upload-area span{
    font-size:27px;
    color:#f05a28;
}

.images-upload-area strong{
    font-size:12px;
}

.images-upload-area small{
    font-size:10px;
    color:#929baa;
}

.existing-images,
.new-images-preview{
    display:flex;
    flex-wrap:wrap;
    gap:12px;
    margin-bottom:17px;
}

.existing-image-item,
.new-image-item{
    position:relative;
    width:100px;
    height:100px;
    border:1px solid #e8edf3;
    border-radius:9px;
    overflow:hidden;
}

.existing-image-item img,
.new-image-item img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.primary-image-label{
    position:absolute;
    bottom:0;
    right:0;
    left:0;
    padding:5px;
    text-align:center;
    font-size:9px;
    color:#fff;
    background:rgba(35,59,98,.85);
}

.remove-image{
    position:absolute;
    top:5px;
    left:5px;
    width:23px;
    height:23px;
    border:0;
    border-radius:50%;
    color:#fff;
    background:#d9534f;
    cursor:pointer;
    font-size:16px;
}


/* انتشار */

.featured-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:10px;
    padding:14px 0 18px;
    border-bottom:1px solid #edf0f4;
}

.featured-row strong{
    display:block;
    color:#34445d;
    font-size:12px;
}

.featured-row small{
    display:block;
    color:#929baa;
    font-size:10px;
    margin-top:5px;
}

.switch{
    position:relative;
    display:inline-block;
    width:42px;
    height:23px;
    flex-shrink:0;
}

.switch input{
    position:absolute;
    opacity:0;
    width:1px;
    height:1px;
}

.switch-slider{
    position:absolute;
    inset:0;
    background:#d8dee7;
    border-radius:30px;
    cursor:pointer;
    transition:.2s;
}

.switch-slider:before{
    content:"";
    position:absolute;
    width:17px;
    height:17px;
    right:3px;
    top:3px;
    background:#fff;
    border-radius:50%;
    transition:.2s;
}

.switch input:checked+.switch-slider{
    background:#f05a28;
}

.switch input:checked+.switch-slider:before{
    transform:translateX(-19px);
}

.save-product-btn,
.cancel-product-btn{
    display:flex;
    width:100%;
    justify-content:center;
    align-items:center;
    padding:12px;
    border:0;
    border-radius:8px;
    font-family:inherit;
    font-size:12px;
    font-weight:600;
    text-decoration:none;
    cursor:pointer;
    margin-top:13px;
}

.save-product-btn{
    background:#f05a28;
    color:#fff;
}

.save-product-btn:hover{
    background:#d94a1f;
}

.cancel-product-btn{
    background:#f1f3f6;
    color:#59677c;
}

.product-help-card{
    background:#fff8f4;
    border:1px solid #f8d6c8;
    padding:17px;
    border-radius:11px;
}

.product-help-card strong{
    color:#d94a1f;
    font-size:12px;
}

.product-help-card p{
    color:#8a746c;
    font-size:11px;
    line-height:2;
    margin:8px 0 0;
}


/* Responsive */

@media(max-width:950px){
    .product-form{
        grid-template-columns:1fr;
    }
}

@media(max-width:600px){
    .form-grid,
    .product-type-options{
        grid-template-columns:1fr;
    }

    .product-card-body{
        padding:16px;
    }

    .variant-item,
    .dynamic-item{
        padding:13px;
    }

    .dynamic-item-header{
        align-items:flex-start;
    }

    .dynamic-actions{
        gap:4px;
    }

    .dynamic-actions button{
        min-width:29px;
        height:29px;
    }
}




.category-checkbox-list {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 9px;
    padding: 13px;
    border: 1px solid #e0e5ec;
    border-radius: 9px;
    background: #fcfcfd;
}

.category-checkbox-item {
    display: flex !important;
    align-items: center;
    gap: 9px;
    margin: 0 !important;
    padding: 10px;
    border-radius: 7px;
    background: #fff;
    border: 1px solid #edf0f4;
    cursor: pointer;
    min-width: 0;
}

.category-checkbox-item:has(input:checked) {
    border-color: #f05a28;
    background: #fff8f4;
}

.category-checkbox-item input {
    width: 16px !important;
    height: 16px;
    margin: 0;
    accent-color: #f05a28;
    flex-shrink: 0;
}

.category-checkbox-item span {
    font-size: 11px;
    color: #34445d;
    line-height: 1.8;
}

@media (max-width: 600px) {
    .category-checkbox-list {
        grid-template-columns: 1fr;
    }
}

</style>
@endpush


@push('scripts')
<script>
(function () {
    'use strict';

    const form = document.getElementById('product-form');

    if (!form || form.dataset.productFormReady === '1') return;

    form.dataset.productFormReady = '1';

    /* نوع محصول */

    const simpleFields = document.getElementById('simple-product-fields');
    const variableFields = document.getElementById('variable-product-fields');
    const typeInputs = form.querySelectorAll('input[name="type"]');

    const container = document.getElementById('variants-container');
    const addButton = document.getElementById('add-variant');

    function updateProductType() {
        const selected = form.querySelector('input[name="type"]:checked')?.value || 'simple';
        const isVariable = selected === 'variable';

        simpleFields.style.display = isVariable ? 'none' : 'block';
        variableFields.style.display = isVariable ? 'block' : 'none';

        simpleFields.querySelectorAll('input, select, textarea').forEach(field => {
            field.disabled = isVariable;
        });

        variableFields.querySelectorAll('input, select, textarea').forEach(field => {
            field.disabled = !isVariable;
        });
    }

    typeInputs.forEach(input => {
        input.addEventListener('change', updateProductType);
    });

    updateProductType();


    /* مدیریت تنوع‌ها */

    function updateVariantIndexes() {
        container.querySelectorAll('.variant-item').forEach((item, index) => {
            item.querySelectorAll('input, textarea, select').forEach(field => {
                if (field.name) {
                    field.name = field.name.replace(/variants\[\d+\]/, `variants[${index}]`);
                }
            });

            const heading = item.querySelector('.variant-item-header strong');

            if (heading) {
                heading.textContent = `تنوع محصول ${index + 1}`;
            }
        });
    }

    addButton.addEventListener('click', function () {
        const index = container.querySelectorAll('.variant-item').length;

        const html = `
            <div class="variant-item">
                <div class="variant-item-header">
                    <strong>تنوع محصول ${index + 1}</strong>
                    <button type="button" class="remove-variant">حذف تنوع</button>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>نام تنوع *</label>
                        <input type="text" name="variants[${index}][name]" placeholder="مثلاً قلاده قرمز" maxlength="150" required>
                    </div>

                    <div class="form-group">
                        <label>کد محصول (SKU)</label>
                        <input type="text" name="variants[${index}][sku]" dir="ltr" placeholder="COLLAR-RED" maxlength="100">
                    </div>

                    <div class="form-group">
                        <label>نام رنگ</label>
                        <input type="text" name="variants[${index}][color_name]" placeholder="مثلاً قرمز، آبی، طوسی" maxlength="50">
                    </div>

                    <div class="form-group">
                        <label>کد رنگ</label>
                        <div class="variant-color-picker">
                            <input type="color" name="variants[${index}][color_code]" value="#808080" aria-label="انتخاب کد رنگ">
                            <span>رنگ را انتخاب کنید.</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>قیمت اصلی (تومان) *</label>
                        <input type="number" name="variants[${index}][price]" min="1" placeholder="مثلاً 350000" required>
                    </div>

                    <div class="form-group">
                        <label>قیمت تخفیف (تومان)</label>
                        <input type="number" name="variants[${index}][sale_price]" min="1" placeholder="اختیاری">
                    </div>

                    <div class="form-group">
                        <label>موجودی *</label>
                        <input type="number" name="variants[${index}][stock]" min="0" value="0" required>
                    </div>

                    <div class="form-group">
                        <label>محدودیت خرید</label>
                        <input type="number" name="variants[${index}][purchase_limit]" min="1" placeholder="بدون محدودیت">
                    </div>

                    <div class="form-group full-width">
                        <label>سایر ویژگی‌ها</label>
                        <textarea name="variants[${index}][attributes_text]" rows="2" placeholder="وزن: ۲ کیلوگرم&#10;جنس: سیلیکون"></textarea>
                    </div>
                </div>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', html);

        updateProductType();
    });

    container.addEventListener('click', function (event) {
        const removeButton = event.target.closest('.remove-variant');

        if (!removeButton) return;

        const items = container.querySelectorAll('.variant-item');

        if (items.length <= 1) {
            alert('حداقل یک تنوع باید وجود داشته باشد.');
            return;
        }

        removeButton.closest('.variant-item').remove();

        updateVariantIndexes();
    });


    /* ابزار عمومی برای مشخصات و توضیحات */

    function updateDynamicIndexes(itemsContainer, selector, prefix, title) {
        itemsContainer.querySelectorAll(selector).forEach((item, index) => {
            item.querySelectorAll('input, textarea, select').forEach(field => {
                if (field.name) {
                    field.name = field.name.replace(
                        new RegExp(prefix + '\\[\\d+\\]'),
                        `${prefix}[${index}]`
                    );
                }
            });

            const heading = item.querySelector('.dynamic-item-header strong');

            if (heading) {
                heading.textContent = `${title} ${index + 1}`;
            }
        });
    }

    function createDynamicManager(options) {
        const {
            containerId,
            addButtonId,
            selector,
            prefix,
            title,
            template
        } = options;

        const itemsContainer = document.getElementById(containerId);
        const button = document.getElementById(addButtonId);

        if (!itemsContainer || !button) return;

        function update() {
            updateDynamicIndexes(
                itemsContainer,
                selector,
                prefix,
                title
            );
        }

        button.addEventListener('click', function () {
            const index = itemsContainer.querySelectorAll(selector).length;

            itemsContainer.insertAdjacentHTML(
                'beforeend',
                template(index)
            );

            update();
        });

        itemsContainer.addEventListener('click', function (event) {
            const item = event.target.closest(selector);

            if (!item) return;

            if (event.target.closest('.remove-dynamic-item')) {
                item.remove();

                // اگر آخرین ردیف حذف شد، یک ردیف خالی باقی بگذار.
                if (itemsContainer.querySelectorAll(selector).length === 0) {
                    itemsContainer.insertAdjacentHTML(
                        'beforeend',
                        template(0)
                    );
                }

                update();
                return;
            }

            if (event.target.closest('.move-item-up')) {
                const previous = item.previousElementSibling;

                if (previous) {
                    itemsContainer.insertBefore(item, previous);
                    update();
                }

                return;
            }

            if (event.target.closest('.move-item-down')) {
                const next = item.nextElementSibling;

                if (next) {
                    itemsContainer.insertBefore(next, item);
                    update();
                }
            }
        });

        update();
    }


    /* مشخصات محصول */

    createDynamicManager({
        containerId: 'specs-container',
        addButtonId: 'add-spec',
        selector: '.spec-item',
        prefix: 'specs',
        title: 'مشخصه',

        template: function (index) {
            return `
                <div class="dynamic-item spec-item">

                    <div class="dynamic-item-header">
                        <strong>مشخصه ${index + 1}</strong>

                        <div class="dynamic-actions">
                            <button type="button" class="move-item-up" title="انتقال به بالا">↑</button>
                            <button type="button" class="move-item-down" title="انتقال به پایین">↓</button>
                            <button type="button" class="remove-dynamic-item">حذف</button>
                        </div>
                    </div>

                    <div class="form-grid">

                        <div class="form-group">
                            <label>عنوان مشخصه</label>
                            <input
                                type="text"
                                name="specs[${index}][name]"
                                maxlength="150"
                                placeholder="مثلاً جنس"
                            >
                        </div>

                        <div class="form-group">
                            <label>مقدار مشخصه</label>
                            <input
                                type="text"
                                name="specs[${index}][value]"
                                maxlength="500"
                                placeholder="مثلاً پارچه مخمل"
                            >
                        </div>

                    </div>
                </div>
            `;
        }
    });


    /* بخش‌های توضیحات */

    createDynamicManager({
        containerId: 'content-sections-container',
        addButtonId: 'add-content-section',
        selector: '.content-section-item',
        prefix: 'content_sections',
        title: 'بخش توضیحات',

        template: function (index) {
            return `
                <div class="dynamic-item content-section-item">

                    <div class="dynamic-item-header">
                        <strong>بخش توضیحات ${index + 1}</strong>

                        <div class="dynamic-actions">
                            <button type="button" class="move-item-up" title="انتقال به بالا">↑</button>
                            <button type="button" class="move-item-down" title="انتقال به پایین">↓</button>
                            <button type="button" class="remove-dynamic-item">حذف</button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>عنوان بخش</label>
                        <input
                            type="text"
                            name="content_sections[${index}][title]"
                            maxlength="200"
                            placeholder="مثلاً ویژگی‌ها و مزایا"
                        >
                    </div>

                    <div class="form-group">
                        <label>متن توضیحات</label>
                        <textarea
                            name="content_sections[${index}][content]"
                            rows="5"
                            maxlength="50000"
                            placeholder="توضیحات این بخش را وارد کنید..."
                        ></textarea>
                    </div>

                </div>
            `;
        }
    });


    /* حذف تصویر */

    document.addEventListener('click', function (event) {
        const button = event.target.closest('.remove-image');

        if (!button) return;

        const deleteUrl = button.dataset.deleteUrl;
        const token = button.dataset.token;

        if (!deleteUrl || !token) {
            alert('اطلاعات حذف تصویر کامل نیست.');
            return;
        }

        if (!confirm('این تصویر حذف شود؟')) return;

        const deleteForm = document.createElement('form');

        deleteForm.method = 'POST';
        deleteForm.action = deleteUrl;
        deleteForm.hidden = true;

        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = token;

        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';

        deleteForm.append(csrfInput, methodInput);

        document.body.appendChild(deleteForm);

        deleteForm.submit();
    });


    /* پیش‌نمایش تصاویر */

    const imageInput = document.getElementById('product-images');
    const preview = document.getElementById('new-images-preview');

    imageInput?.addEventListener('change', function () {
        preview.innerHTML = '';

        Array.from(imageInput.files || []).forEach(file => {
            if (!file.type.startsWith('image/')) return;

            const url = URL.createObjectURL(file);

            const item = document.createElement('div');
            item.className = 'new-image-item';

            const img = document.createElement('img');

            img.src = url;
            img.alt = 'پیش‌نمایش تصویر انتخاب‌شده';

            img.onload = function () {
                URL.revokeObjectURL(url);
            };

            item.appendChild(img);
            preview.appendChild(item);
        });
    });

})();
</script>
@endpush
