@extends('site.layouts.app')

@section('content')
@php
    // اعداد فارسی
    $fa = fn ($v) => strtr((string) $v, ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']);
    $formatPrice = fn ($value) => $fa(number_format((int) $value));

    $imageUrl = function ($path) {
        if (!$path) {
            return asset('images/product-placeholder.png');
        }
        if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }
        return asset('storage/' . ltrim($path, '/'));
    };

    $images = $product->images->filter(fn ($image) => filled($image->image))->values();
    $primaryImage = $images->firstWhere('is_primary', true) ?? $images->first();
    $mainImageUrl = $primaryImage ? $imageUrl($primaryImage->image) : asset('images/product-placeholder.png');

    $variants = $product->variants->where('is_active', true)->values();
    $defaultVariant = $variants->firstWhere('id', optional($product->defaultVariant)->id) ?? $variants->first();
    $hasVariants = $variants->isNotEmpty();

    $currentPrice    = $defaultVariant?->final_price ?? 0;
    $originalPrice   = $defaultVariant?->price ?? 0;
    $discountPercent = $defaultVariant?->discount_percentage ?? 0;
    $stock           = $defaultVariant?->stock ?? 0;
    $purchaseLimit   = $defaultVariant?->purchase_limit ?: 20;
    $isAvailable     = $hasVariants && $stock > 0;
    $maxQty          = max(1, min(20, $purchaseLimit, max(1, $stock)));

    $categoryList = $product->categories->isNotEmpty()
        ? $product->categories
        : collect([$product->category])->filter();

    $customer = auth('customer')->user();
    $customerCanReview = $customer && !$customerReview;

    $ratingLabels = [5 => 'عالی', 4 => 'خوب', 3 => 'معمولی', 2 => 'ضعیف', 1 => 'خیلی ضعیف'];

    // آدرس افزودن به سبد (اگر نام route شما فرق دارد اینجا عوض کنید)
    $cartAddUrl = \Illuminate\Support\Facades\Route::has('site.cart.add') ? route('site.cart.add') : '';
@endphp

<link rel="stylesheet" href="{{ asset('site/css/kps-product.css?v=3') }}">

<main class="kpp-page" id="kppProduct"
      data-cart-url="{{ $cartAddUrl }}"
      data-csrf="{{ csrf_token() }}"
      data-product-id="{{ $product->id }}">

    <div class="kpp-container">

        {{-- Breadcrumb --}}
        <nav class="kpp-breadcrumb" aria-label="مسیر صفحه">
            <a href="{{ route('site.home') }}">خانه</a>
            <i>‹</i>
            <a href="{{ route('site.products.index') }}">فروشگاه</a>
            @foreach($categoryList as $category)
                <i>‹</i>
                <a href="{{ route('site.products.index', ['categories' => [$category->slug]]) }}">{{ $category->name }}</a>
            @endforeach
            <i>‹</i>
            <span class="kpp-breadcrumb-current">{{ $product->name }}</span>
        </nav>

        {{-- Product main --}}
        <section class="kpp-product-layout">

            {{-- Gallery --}}
            <div class="kpp-gallery">
                <div class="kpp-gallery-main" id="kppGalleryMain">
                    @if($discountPercent > 0)
                        <span class="kpp-gallery-tag kpp-gallery-discount" id="kppGalleryDiscount">{{ $fa($discountPercent) }}٪ تخفیف</span>
                    @elseif($product->is_featured)
                        <span class="kpp-gallery-tag">انتخاب ویژه کیما پت</span>
                    @endif

                    <button type="button" class="kpp-wishlist" id="kppWishlist" aria-label="افزودن به علاقه‌مندی‌ها">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/></svg>
                    </button>

                    <button type="button" class="kpp-gallery-zoom" id="kppOpenLightbox" aria-label="بزرگ‌نمایی تصویر">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5M10.8 7.8v6M7.8 10.8h6"/></svg>
                    </button>

                    <img src="{{ $mainImageUrl }}"
                         alt="{{ $primaryImage?->alt ?: $product->name }}"
                         id="kppMainImage" class="kpp-main-image" loading="eager">
                </div>

                @if($images->count() > 1)
                    <div class="kpp-gallery-thumbs" id="kppGalleryThumbs">
                        @foreach($images as $index => $image)
                            <button type="button"
                                    class="kpp-thumb {{ $image->id === $primaryImage?->id ? 'is-active' : '' }}"
                                    data-image="{{ $imageUrl($image->image) }}"
                                    data-alt="{{ $image->alt ?: $product->name }}"
                                    aria-label="تصویر شماره {{ $fa($index + 1) }}">
                                <img src="{{ $imageUrl($image->image) }}" alt="{{ $image->alt ?: $product->name }}" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif

                <div class="kpp-gallery-caption">
                    <span>تصاویر محصول</span>
                    <span>برای بزرگ‌نمایی روی تصویر بزنید</span>
                </div>
            </div>

            {{-- Info --}}
            <div class="kpp-product-info">

                <div class="kpp-labels">
                    <span class="kpp-label is-navy">Kima Pet</span>
                    @if($product->is_featured)
                        <span class="kpp-label is-orange">محصول منتخب</span>
                    @endif
                </div>

                <h1 class="kpp-product-title">{{ $product->name }}</h1>

                @if($product->short_description)
                    <p class="kpp-product-short-description">{{ $product->short_description }}</p>
                @endif

                <div class="kpp-product-rating">
                    <div class="kpp-rating-stars" aria-label="امتیاز {{ $averageRating }} از ۵">
                        @for($i = 1; $i <= 5; $i++)
                            <span class="{{ $i <= round($averageRating) ? 'is-filled' : '' }}">★</span>
                        @endfor
                    </div>
                    <strong>{{ $reviewCount ? $fa(number_format($averageRating, 1)) : '—' }}</strong>
                    <a href="#kppReviews">{{ $reviewCount ? $fa($reviewCount) . ' دیدگاه' : 'هنوز دیدگاهی ثبت نشده' }}</a>
                </div>

                <div class="kpp-stock-line" id="kppStockLine">
                    @if($isAvailable)
                        <span class="kpp-stock-indicator is-available"></span>
                        <span>موجود در انبار</span>
                        <span class="kpp-stock-low" id="kppStockLow" style="{{ $stock <= 5 ? '' : 'display:none' }}">تنها {{ $fa($stock) }} عدد باقی مانده</span>
                    @elseif($hasVariants)
                        <span class="kpp-stock-indicator is-unavailable"></span>
                        <span>در حال حاضر ناموجود</span>
                    @else
                        <span class="kpp-stock-indicator is-unavailable"></span>
                        <span>تنوع فعالی برای این محصول ثبت نشده است</span>
                    @endif
                </div>

                {{-- Price --}}
                <div class="kpp-price-panel">
                    <div class="kpp-price-top">
                        <div class="kpp-old-price" id="kppOldPrice" style="{{ $discountPercent > 0 ? '' : 'visibility:hidden' }}">
                            <del>{{ $formatPrice($originalPrice) }}</del> <span>تومان</span>
                        </div>
                        <span class="kpp-discount-badge" id="kppDiscountBadge" style="{{ $discountPercent > 0 ? '' : 'display:none' }}">
                            {{ $fa($discountPercent) }}٪ تخفیف
                        </span>
                    </div>
                    <div class="kpp-price-current">
                        <strong id="kppCurrentPrice">{{ $formatPrice($currentPrice) }}</strong>
                        <span>تومان</span>
                    </div>
                    <div class="kpp-price-note">هزینه ارسال در مرحله ثبت سفارش محاسبه می‌شود.</div>
                </div>

                {{-- Variants --}}
                @if($hasVariants && $variants->count() > 1)
                    <div class="kpp-variant-section">
                        <div class="kpp-field-heading">
                            <strong>انتخاب مدل محصول:</strong>
                            <span id="kppSelectedVariantName">{{ $defaultVariant->name }}</span>
                        </div>

                        <div class="kpp-variants" id="kppVariants">
                            @foreach($variants as $variant)
                                @php
                                    $attributes = $variant->attributes ?? [];
                                    $colorCode = data_get($attributes, 'color_code');
                                    $colorName = data_get($attributes, 'color_name');
                                    $variantAvailable = $variant->stock > 0;
                                @endphp
                                <button type="button"
                                        class="kpp-variant {{ $variant->id === $defaultVariant->id ? 'is-active' : '' }} {{ !$variantAvailable ? 'is-out' : '' }}"
                                        data-variant-id="{{ $variant->id }}"
                                        data-name="{{ $variant->name }}"
                                        data-price="{{ (int) $variant->final_price }}"
                                        data-old-price="{{ (int) $variant->price }}"
                                        data-discount="{{ (int) $variant->discount_percentage }}"
                                        data-stock="{{ (int) $variant->stock }}"
                                        data-limit="{{ $variant->purchase_limit ?: 20 }}"
                                        data-sku="{{ $variant->sku }}"
                                        data-color="{{ $colorCode ?: '' }}"
                                        data-color-name="{{ $colorName ?: '' }}"
                                        {{ !$variantAvailable ? 'disabled' : '' }}>
                                    @if($colorCode)
                                        <span class="kpp-variant-color" style="--variant-color: {{ $colorCode }}"></span>
                                    @endif
                                    <span>{{ $variant->name }}</span>
                                    @if(!$variantAvailable)
                                        <small>ناموجود</small>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- SKU --}}
                <div class="kpp-sku-line" id="kppSkuWrapper" style="{{ $defaultVariant?->sku ? '' : 'display:none' }}">
                    کد محصول: <strong id="kppSku">{{ $defaultVariant?->sku }}</strong>
                </div>

                {{-- Buy --}}
                <div class="kpp-buy-area">
                    <div class="kpp-buy-controls">
                        <div class="kpp-quantity" aria-label="تعداد محصول">
                            <button type="button" id="kppQtyPlus" aria-label="افزایش تعداد">+</button>
                            <input type="number" id="kppQuantity" value="1" min="1" max="{{ $maxQty }}" inputmode="numeric" aria-label="تعداد">
                            <button type="button" id="kppQtyMinus" aria-label="کاهش تعداد">−</button>
                        </div>

                        <button type="button" class="kpp-add-to-cart" id="kppAddToCart"
                                data-product-id="{{ $product->id }}" {{ !$isAvailable ? 'disabled' : '' }}>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3h2l2.2 11.2a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 2-1.6L22 7H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
                            <span id="kppAddButtonText">{{ $isAvailable ? 'افزودن به سبد خرید' : 'ناموجود' }}</span>
                        </button>
                    </div>
                    <p class="kpp-buy-hint">خرید آسان و مطمئن از فروشگاه اینترنتی کیما پت</p>
                </div>

                {{-- Delivery --}}
                <div class="kpp-delivery-box">
                    <div class="kpp-delivery-item">
                        <span class="kpp-delivery-icon">🚚</span>
                        <div><strong>ارسال سفارش</strong><small>ارسال به سراسر کشور</small></div>
                    </div>
                    <div class="kpp-delivery-item">
                        <span class="kpp-delivery-icon">🛡️</span>
                        <div><strong>خرید مطمئن</strong><small>پشتیبانی کیما پت</small></div>
                    </div>
                    <div class="kpp-delivery-item">
                        <span class="kpp-delivery-icon">🐾</span>
                        <div><strong>انتخاب با عشق</strong><small>برای دوست کوچولوی شما</small></div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Trust strip --}}
        <section class="kpp-trust-strip">
            <div><span>🚚</span><div><strong>ارسال سریع</strong><small>به سراسر ایران</small></div></div>
            <div><span>📦</span><div><strong>بسته‌بندی مناسب</strong><small>با دقت برای شما</small></div></div>
            <div><span>🐾</span><div><strong>تخصصی حیوانات</strong><small>انتخاب محصولات پت</small></div></div>
            <div><span>💬</span><div><strong>پشتیبانی پاسخ‌گو</strong><small>در کنار شما هستیم</small></div></div>
        </section>

        {{-- Details --}}
        <section class="kpp-details-section">
            <nav class="kpp-details-nav" aria-label="بخش‌های محصول">
                <a href="#kppDescription">معرفی محصول</a>
                <a href="#kppSpecifications">مشخصات</a>
                <a href="#kppReviews">نظرات کاربران ({{ $fa($reviewCount) }})</a>
            </nav>

            {{-- Description --}}
            <section class="kpp-content-card" id="kppDescription">
                <div class="kpp-section-heading">
                    <h2>معرفی محصول</h2>
                    <p>همه چیز درباره {{ $product->name }}</p>
                </div>

                @if($product->description)
                    <div class="kpp-description-content">{!! nl2br(e(strip_tags($product->description))) !!}</div>
                @else
                    <div class="kpp-empty-content">توضیحات این محصول هنوز ثبت نشده است.</div>
                @endif

                @foreach($product->contentSections as $section)
                    @if($section->title || $section->content)
                        <div class="kpp-content-subsection">
                            @if($section->title)<h3>{{ $section->title }}</h3>@endif
                            @if($section->content)<div>{!! nl2br(e(strip_tags($section->content))) !!}</div>@endif
                        </div>
                    @endif
                @endforeach
            </section>

            {{-- Specs --}}
            <section class="kpp-content-card kpp-spec-card" id="kppSpecifications">
                <div class="kpp-section-heading">
                    <h2>مشخصات محصول</h2>
                    <p>اطلاعات فنی و ویژگی‌ها</p>
                </div>

                @if($product->specs->isNotEmpty())
                    <div class="kpp-spec-list">
                        @foreach($product->specs as $spec)
                            <div class="kpp-spec-row">
                                <span>{{ $spec->name }}</span>
                                <strong>{{ $spec->value }}</strong>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="kpp-empty-content">مشخصاتی برای این محصول ثبت نشده است.</div>
                @endif
            </section>

            {{-- Reviews --}}
            <section class="kpp-content-card kpp-reviews-section" id="kppReviews">
                <div class="kpp-section-heading">
                    <h2>نظرات مشتریان</h2>
                    <p>تجربه خرید و استفاده از محصول</p>
                </div>

                <div class="kpp-reviews-summary">
                    <div class="kpp-reviews-score">
                        <strong>{{ $reviewCount ? $fa(number_format($averageRating, 1)) : '—' }}</strong>
                        <div class="kpp-rating-stars">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="{{ $i <= round($averageRating) ? 'is-filled' : '' }}">★</span>
                            @endfor
                        </div>
                        <small>از {{ $fa($reviewCount) }} دیدگاه تأییدشده</small>
                    </div>

                    <div class="kpp-rating-bars">
                        @foreach($ratingLabels as $star => $label)
                            @php
                                $count = $ratingDistribution[$star] ?? 0;
                                $percentage = $reviewCount > 0 ? ($count / $reviewCount) * 100 : 0;
                            @endphp
                            <div class="kpp-rating-bar-row">
                                <span>{{ $fa($star) }} ستاره</span>
                                <div class="kpp-rating-bar"><span style="width: {{ $percentage }}%"></span></div>
                                <small>{{ $fa($count) }}</small>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if($customerReview)
                    <div class="kpp-review-status">
                        @if($customerReview->status === 'approved')
                            <strong>نظر شما ثبت و منتشر شده است.</strong>
                            <p>{{ $customerReview->comment }}</p>
                        @elseif($customerReview->status === 'pending')
                            <strong>نظر شما در انتظار بررسی است.</strong>
                            <p>پس از بررسی مدیریت، در همین صفحه نمایش داده می‌شود.</p>
                        @else
                            <strong>نظر قبلی شما تأیید نشده است.</strong>
                            <p>برای پیگیری می‌توانید با پشتیبانی کیما پت تماس بگیرید.</p>
                        @endif
                    </div>
                @endif

                @if($customerCanReview)
                    <div class="kpp-review-form-wrap">
                        <h3>نظر شما درباره این محصول</h3>
                        <p>تجربه خودتان را با دیگر خریداران به اشتراک بگذارید.</p>

                        <form action="{{ route('site.products.reviews.store', $product->slug) }}" method="POST" class="kpp-review-form" id="kppReviewForm">
                            @csrf
                            <label class="kpp-form-label">امتیاز شما</label>
                            <div class="kpp-star-picker" dir="ltr">
                                @for($i = 5; $i >= 1; $i--)
                                    <input type="radio" name="rating" id="kppStar{{ $i }}" value="{{ $i }}" {{ old('rating') == $i ? 'checked' : '' }}>
                                    <label for="kppStar{{ $i }}" title="{{ $fa($i) }} از ۵">★</label>
                                @endfor
                            </div>
                            @error('rating')<small class="kpp-field-error">{{ $message }}</small>@enderror

                            <label for="kppReviewComment" class="kpp-form-label">متن دیدگاه</label>
                            <textarea name="comment" id="kppReviewComment" rows="5" maxlength="5000" placeholder="تجربه‌تان از این محصول را بنویسید..." required>{{ old('comment') }}</textarea>
                            @error('comment')<small class="kpp-field-error">{{ $message }}</small>@enderror

                            <div class="kpp-review-form-bottom">
                                <small>نظر شما پس از بررسی مدیریت منتشر می‌شود.</small>
                                <button type="submit">ثبت دیدگاه</button>
                            </div>
                        </form>
                    </div>
                @elseif(!$customer)
                    <div class="kpp-review-login-note">
                        <span>برای ثبت دیدگاه ابتدا وارد حساب کاربری خود شوید.</span>
                        <button type="button" onclick="window.dispatchEvent(new CustomEvent('kpp:open-login'))">ورود به حساب کاربری</button>
                    </div>
                @endif

                <div class="kpp-review-list">
                    @forelse($reviews as $review)
                        <article class="kpp-review-item">
                            <div class="kpp-review-top">
                                <div class="kpp-review-user">
                                    <div class="kpp-review-avatar">{{ mb_substr($review->customer?->name ?? 'م', 0, 1) }}</div>
                                    <div>
                                        <strong>{{ $review->customer?->name ?: 'مشتری کیما پت' }}</strong>
                                        <small>{{ optional($review->created_at)->format('Y/m/d') }}</small>
                                    </div>
                                </div>
                                <div class="kpp-rating-stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="{{ $i <= $review->rating ? 'is-filled' : '' }}">★</span>
                                    @endfor
                                </div>
                            </div>

                            <p>{{ $review->comment }}</p>
                            <span class="kpp-verified">✓ خریدار تأییدشده</span>

                            @if($review->admin_reply)
                                <div class="kpp-admin-reply">
                                    <strong>پاسخ کیما پت</strong>
                                    <p>{{ $review->admin_reply }}</p>
                                </div>
                            @endif
                        </article>
                    @empty
                        <div class="kpp-no-reviews">
                            <span>💬</span>
                            <strong>هنوز نظری برای این محصول ثبت نشده</strong>
                            <p>اولین نفری باشید که تجربه‌اش را با دیگران به اشتراک می‌گذارد.</p>
                        </div>
                    @endforelse
                </div>

                @if($reviews->hasPages())
                    <div class="kpp-review-pagination">{{ $reviews->links() }}</div>
                @endif
            </section>
        </section>

        {{-- Related --}}
        @if($related->isNotEmpty())
            <section class="kpp-related-section">
                <div class="kpp-related-heading">
                    <div>
                        <h2>محصولات مرتبط</h2>
                        <p>محصولات دیگری که ممکن است دوست داشته باشید</p>
                    </div>
                    <a href="{{ route('site.products.index') }}">مشاهده همه ←</a>
                </div>

                <div class="kpp-related-grid">
                    @foreach($related as $item)
                        @php
                            $itemVariant = $item->defaultVariant ?? $item->variants->first();
                            $itemImage = $item->primaryImage ?? $item->images->first();
                        @endphp
                        <a href="{{ route('site.products.show', $item->slug) }}" class="kpp-related-card">
                            <div class="kpp-related-image">
                                <img src="{{ $imageUrl($itemImage?->image) }}" alt="{{ $itemImage?->alt ?: $item->name }}" loading="lazy">
                            </div>
                            <div class="kpp-related-info">
                                <h3>{{ $item->name }}</h3>
                                @if($itemVariant)
                                    <div class="kpp-related-price">
                                        @if($itemVariant->discount_percentage > 0)
                                            <del>{{ $formatPrice($itemVariant->price) }}</del>
                                        @endif
                                        <strong>{{ $formatPrice($itemVariant->final_price) }}</strong>
                                        <span>تومان</span>
                                    </div>
                                @else
                                    <span class="kpp-related-unavailable">ناموجود</span>
                                @endif
                                <span class="kpp-related-buy">مشاهده محصول</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    {{-- Mobile buy bar --}}
    <div class="kpp-mobile-buybar" id="kppMobileBuybar">
        <div class="kpp-mobile-price">
            <small>قیمت محصول</small>
            <div><strong id="kppMobilePrice">{{ $formatPrice($currentPrice) }}</strong> <span>تومان</span></div>
        </div>
        <button type="button" id="kppMobileAddToCart" {{ !$isAvailable ? 'disabled' : '' }}>
            {{ $isAvailable ? 'افزودن به سبد' : 'ناموجود' }}
        </button>
    </div>

    {{-- Lightbox --}}
    <div class="kpp-lightbox" id="kppLightbox" aria-hidden="true">
        <button type="button" class="kpp-lightbox-close" id="kppCloseLightbox" aria-label="بستن">×</button>
        <button type="button" class="kpp-lightbox-nav kpp-lightbox-prev" id="kppLightboxPrev" aria-label="تصویر قبلی">›</button>
        <img src="{{ $mainImageUrl }}" alt="{{ $product->name }}" id="kppLightboxImage">
        <button type="button" class="kpp-lightbox-nav kpp-lightbox-next" id="kppLightboxNext" aria-label="تصویر بعدی">‹</button>
    </div>

    <div class="kpp-toast" id="kppToast" role="status" aria-live="polite"></div>
</main>

<script src="{{ asset('site/js/kps-product.js?v=3') }}" defer></script>

@if(session('success') || session('error'))
    <div class="kpp-flash-message" id="kppFlashMessage"
         data-type="{{ session('success') ? 'success' : 'error' }}"
         data-message="{{ session('success') ?? session('error') }}"></div>
@endif
@endsection