@extends('site.layouts.app')

@section('title', 'Kima Pet | فروشگاه تخصصی حیوانات خانگی')

@push('styles')
<link rel="stylesheet" href="{{ asset('site/css/home.css') }}?v=2">
@endpush

@section('content')
<main class="wrap">
    {{-- === بنر اصلی بالای سایت === --}}
    <div class="hero-banner">
        <img
            src="{{ asset('assets/images/kima-hero.jpg') }}"
            alt="Kima Pet | دنیای دوست‌داشتنی حیوانات خانگی"
        >
    </div>
    
    {{-- === بخش دسته‌بندی‌ها === --}}
    <section class="category-section" id="cats">
        <div class="sh">
            <span class="section-kicker">EXPLORE CATEGORIES</span>
            <h2>از کجا شروع کنیم؟</h2>
            <div class="st"><i></i><svg viewBox="0 0 14 14"><use href="#star"/></svg><i></i></div>
            <p>همه چیز برای یک زندگی شادتر در کنار پت شما</p>
        </div>
  
        <div class="cats-grid">
            <div class="cat-stack">
                <div class="cat-row" style="--row:0">
                    <a class="cat-card" href="{{ route('site.products.index', ['categories' => ['dog-food', 'cat-food']]) }}" style="--cat-bg:#F2E6E3;--index:0">
                        <span class="cat-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M4 9h16l-2 10H6L4 9Z"/><path d="M4 9l3-5h10l3 5"/>
                                <path d="M8 13h.01M12 15h.01M16 13h.01"/><path d="M9 4V2m6 2V2"/>
                            </svg>
                        </span>
                        <div><h3>غذا و تغذیه</h3><small>غذای سگ و گربه</small></div>
                    </a>

                    <a class="cat-card" href="{{ route('site.products.index', ['categories' => ['dog-toys', 'cat-toys']]) }}" style="--cat-bg:#E9EAF0;--index:1">
                        <span class="cat-icon">
                            <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="8"/><path d="M4.7 8h14.6M4.7 16h14.6"/>
                                <path d="M8 5.1c2 3 2 10.8 0 13.8M16 5.1c-2 3-2 10.8 0 13.8"/>
                                <circle cx="12" cy="12" r="2"/>
                            </svg>
                        </span>
                        <div><h3>اسباب‌بازی</h3><small>بازی و سرگرمی</small></div>
                    </a>
                </div>

                <div class="cat-row" style="--row:1">
                    <a class="cat-card" href="{{ route('site.products.index', ['categories' => ['dog-beds-carriers', 'cat-beds-carriers']]) }}" style="--cat-bg:#E7E8EF;--index:2">
                        <span class="cat-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M3 13h18v7H3zM3 13l2-6h14l2 6"/>
                                <path d="M6 10h4v3H6zM14 10h4v3h-4z"/><path d="M5 20v2m14-2v2"/>
                            </svg>
                        </span>
                        <div><h3>تخت و جای خواب</h3><small>استراحت راحت</small></div>
                    </a>

                    <a class="cat-card" href="{{ route('site.products.index', ['categories' => ['dog-collars-leashes']]) }}" style="--cat-bg:#F2E6E3;--index:3">
                        <span class="cat-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M5 8h14l2 4-2 4H5l-2-4 2-4Z"/><circle cx="12" cy="12" r="2.5"/>
                                <path d="M12 9.5V5m-4 11 1 3m6-3-1 3"/>
                            </svg>
                        </span>
                        <div><h3>قلاده و هارنس</h3><small>پیاده‌روی ایمن</small></div>
                    </a>
                </div>
            </div>

            <div class="cat-last">
                <a class="cat-card" href="{{ route('site.products.index', ['categories' => ['dog-grooming', 'cat-grooming']]) }}" style="--cat-bg:#E9EAF0;--index:4">
                    <span class="cat-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M8 3h8v4H8z"/><path d="M9 7h6l2 3v10H7V10l2-3Z"/>
                            <path d="M10 12h4m-4 3h4"/><path d="M12 10v1"/>
                        </svg>
                    </span>
                    <div><h3>بهداشت و مراقبت</h3><small>شامپو و برس</small></div>
                </a>
            </div>
        </div>
    </section>
  
    {{-- === بخش محصولات پرفروش === --}}
    <section id="products">
        <div class="sh">
            <span class="section-kicker">OUR BEST SELLERS</span>
            <h2>محبوب‌ترین انتخاب‌ها</h2>
            <div class="st"><i></i><svg viewBox="0 0 14 14"><use href="#star"/></svg><i></i></div>
            <p>محصولاتی که صاحبان پت بیشتر دوستشان دارند</p>
        </div>
  
        {{-- بنر تایتل بخش پرفروش‌ها — استایل جدید کیما پت --}}
        <div class="kp-banner">
            <div class="kp-banner-text">
                <strong>انتخاب‌های محبوب برای روزهای بهتر</strong>
                <p>کیفیت و کاربرد را کنار هم تجربه کنید.</p>
            </div>
            <div class="kp-banner-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" stroke-linejoin="round"/>
                </svg>
            </div>
        </div>
  
        <div class="row p">
            @forelse($latestProducts as $product)
                @php
                    $variant = $product->defaultVariant ?? $product->variants->first();
                    $oldPrice = $variant ? $variant->price : 0;
                    $finalPrice = $variant ? $variant->final_price : 0;
                    $pct = $variant ? $variant->discount_percentage : 0;
                    $inStock = $variant && $variant->stock > 0;
                @endphp
                <article class="c" data-product="{{ $product->id }}" data-category="{{ $product->category->slug ?? '' }}">
                    {{-- لینک نامرئی که کل کارت را کلیک‌پذیر می‌کند --}}
                    <a href="{{ route('site.products.show', $product->slug) }}" class="card-link" aria-label="مشاهده {{ $product->name }}"></a>

                    <div class="im">
                        @if($pct > 0)
                            <span class="image-discount">{{ $pct }}٪ تخفیف</span>
                        @endif
                        @if($product->primaryImage)
                            <img src="{{ asset('storage/' . $product->primaryImage->image) }}" alt="{{ $product->name }}" loading="lazy">
                        @else
                            <span style="color:#A1A7B3">Kima Pet</span>
                        @endif
                    </div>
                    <div class="bd">
                        <h3>{{ $product->name }}</h3>
                        <div class="m">{{ $product->short_description ?? 'محصول باکیفیت کیمیا پت' }}</div>
                        <div class="pr">
                            <div class="price-box">
                                @if($pct > 0 && $oldPrice > $finalPrice)
                                    <span class="old-price">{{ number_format($oldPrice) }} تومان</span>
                                @endif
                                <span class="new-price">{{ number_format($finalPrice) }} تومان</span>
                            </div>
                            <button class="add js-add-to-cart" 
                                    data-variant-id="{{ $variant->id ?? '' }}" 
                                    aria-label="افزودن {{ $product->name }} به سبد خرید"
                                    {{ !$inStock ? 'disabled' : '' }}>
                                @if($inStock)
                                    <svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                                @else
                                    <svg viewBox="0 0 24 24"><path d="m6 6 12 12M18 6 6 18"/></svg>
                                @endif
                            </button>
                        </div>
                    </div>
                </article>
            @empty
                <p style="grid-column: 1 / -1; text-align: center; color: #999; padding: 20px;">محصولی برای نمایش وجود ندارد.</p>
            @endforelse
        </div>
  
        {{-- === بخش محصولات تخفیف‌دار === --}}
        <div class="kp-banner" style="margin-top: 40px;">
            <div class="kp-banner-text">
                <strong>برای مراقبت‌های روزمره و لحظه‌های شاد</strong>
                <p>از تغذیه تا سرگرمی؛ انتخاب‌هایی برای هر روز.</p>
            </div>
            <div class="kp-banner-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" stroke-linecap="round"/>
                </svg>
            </div>
        </div>
  
        <div class="row p">
            @forelse($discountedProducts as $product)
                @php
                    $variant = $product->defaultVariant ?? $product->variants->first();
                    $oldPrice = $variant ? $variant->price : 0;
                    $finalPrice = $variant ? $variant->final_price : 0;
                    $pct = $variant ? $variant->discount_percentage : 0;
                    $inStock = $variant && $variant->stock > 0;
                @endphp
                <article class="c" data-product="{{ $product->id }}" data-category="{{ $product->category->slug ?? '' }}">
                    <a href="{{ route('site.products.show', $product->slug) }}" class="card-link" aria-label="مشاهده {{ $product->name }}"></a>

                    <div class="im">
                        @if($pct > 0)
                            <span class="image-discount">{{ $pct }}٪ تخفیف</span>
                        @endif
                        @if($product->primaryImage)
                            <img src="{{ asset('storage/' . $product->primaryImage->image) }}" alt="{{ $product->name }}" loading="lazy">
                        @else
                            <span style="color:#A1A7B3">Kima Pet</span>
                        @endif
                    </div>
                    <div class="bd">
                        <h3>{{ $product->name }}</h3>
                        <div class="m">{{ $product->short_description ?? 'محصول باکیفیت کیمیا پت' }}</div>
                        <div class="pr">
                            <div class="price-box">
                                @if($pct > 0 && $oldPrice > $finalPrice)
                                    <span class="old-price">{{ number_format($oldPrice) }} تومان</span>
                                @endif
                                <span class="new-price">{{ number_format($finalPrice) }} تومان</span>
                            </div>
                            <button class="add js-add-to-cart" 
                                    data-variant-id="{{ $variant->id ?? '' }}" 
                                    aria-label="افزودن {{ $product->name }} به سبد خرید"
                                    {{ !$inStock ? 'disabled' : '' }}>
                                @if($inStock)
                                    <svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                                @else
                                    <svg viewBox="0 0 24 24"><path d="m6 6 12 12M18 6 6 18"/></svg>
                                @endif
                            </button>
                        </div>
                    </div>
                </article>
            @empty
                <p style="grid-column: 1 / -1; text-align: center; color: #999; padding: 20px;">محصول تخفیف‌داری وجود ندارد.</p>
            @endforelse
        </div>
  
        <div class="view-all-wrap">
            <a class="view-all" href="{{ route('site.products.index') }}">
                مشاهده همه محصولات
                <svg viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>
    </section>
  
    {{-- === بخش دنیای پت‌ها === --}}
    <section class="pet-choice">
        <div class="sh">
            <span class="section-kicker">MADE FOR YOUR PET</span>
            <h2>برای کدام دوست کوچولو خرید می‌کنید؟</h2>
            <div class="st"><i></i><svg viewBox="0 0 14 14"><use href="#star"/></svg><i></i></div>
            <p>دنیای مخصوص هر کدام از همراهان دوست‌داشتنی شما</p>
        </div>
  
        <div class="pet-grid">
            <article class="pet-card">
                <img src="https://images.unsplash.com/photo-1552053831-71594a27632d?q=85&w=1000&auto=format&fit=crop" alt="سگ دوست‌داشتنی" loading="lazy">
                <div class="pet-card-content">
                    <small>FOR DOG LOVERS</small>
                    <h3>دنیای سگ‌ها</h3>
                    <p>از تغذیه و بازی تا پیاده‌روی و مراقبت روزانه.</p>
                    <a href="{{ route('site.products.index', ['categories' => ['dog']]) }}">مشاهده محصولات <svg class="i" viewBox="0 0 24 24"><use href="#arr"/></svg></a>
                </div>
            </article>
  
            <article class="pet-card">
                <img src="https://images.unsplash.com/photo-1573865526739-10659fec78a5?q=85&w=1000&auto=format&fit=crop" alt="گربه دوست‌داشتنی" loading="lazy">
                <div class="pet-card-content">
                    <small>FOR CAT LOVERS</small>
                    <h3>دنیای گربه‌ها</h3>
                    <p>هر چیزی برای آرامش، سرگرمی و سلامت گربه شما.</p>
                    <a href="{{ route('site.products.index', ['categories' => ['cat']]) }}">مشاهده محصولات <svg class="i" viewBox="0 0 24 24"><use href="#arr"/></svg></a>
                </div>
            </article>
        </div>
    </section>
  
    {{-- === بخش خدمات === --}}
    <section id="repair" style="padding-top:0">
        <div class="rep">
            <div>
                <h2>سلامت و زیبایی پت شما، اولویت ماست.</h2>
                <p>خدمات تخصصی دامپزشکی، واکسیناسیون، شستشو و آرایش توسط کادر مجرب.</p>
                <ul>
                    <li><svg class="i" viewBox="0 0 24 24"><path d="m20 6-11 11-5-5"/></svg>ویزیت و معاینه</li>
                    <li><svg class="i" viewBox="0 0 24 24"><path d="m20 6-11 11-5-5"/></svg>شستشو و برس‌کشی</li>
                    <li><svg class="i" viewBox="0 0 24 24"><path d="m20 6-11 11-5-5"/></svg>کوتاهی ناخن و مو</li>
                </ul>
            </div>
            <a class="btn" href="/clinic">رزرو نوبت <svg class="i" viewBox="0 0 24 24"><use href="#arr"/></svg></a>
        </div>
    </section>
  
    {{-- === بخش تجربه خرید === --}}
    <section>
        <div class="experience">
            <div class="exp-copy">
                <small>THE KIMA PET EXPERIENCE</small>
                <h2>خریدی آسوده، برای کسانی که عضوی از خانواده‌اند.</h2>
                <p>ما باور داریم حیوانات خانگی فقط حیوان نیستند؛ بخشی از خانواده‌اند. به همین دلیل تجربه خرید را ساده، مطمئن و دوست‌داشتنی طراحی کرده‌ایم.</p>
            </div>
            <div class="exp-points">
                <div class="exp-point"><i>✦</i><b>انتخاب باکیفیت</b><span>محصولات کاربردی و منتخب</span></div>
                <div class="exp-point"><i>♡</i><b>توجه به نیاز پت</b><span>برای هر سن و سلیقه</span></div>
                <div class="exp-point"><i>⌂</i><b>خرید آسان</b><span>تجربه‌ای ساده و سریع</span></div>
                <div class="exp-point"><i>✓</i><b>همراه شما</b><span>از انتخاب تا دریافت سفارش</span></div>
            </div>
        </div>
    </section>
  
    {{-- === بخش بلاگ === --}}
    <section id="blog" style="padding-top:10px">
        <div class="sh">
            <span class="section-kicker">KIMA PET JOURNAL</span>
            <h2>چیزهایی که بهتر است بدانید</h2>
            <div class="st"><i></i><svg viewBox="0 0 14 14"><use href="#star"/></svg><i></i></div>
            <p>راهنماهای کاربردی برای نگهداری بهتر از حیوانات خانگی</p>
        </div>
  
        <div class="row b">
            <article class="c">
                <div class="im w"><img src="https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?q=80&w=800&auto=format&fit=crop" alt="گربه خانگی" loading="lazy"><span>تغذیه</span></div>
                <div class="bd">
                    <h3>گربه‌ها چه غذاهایی نباید بخورند؟</h3>
                    <div class="blog-foot">
                        <span class="read-time"><svg class="i" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>۵ دقیقه مطالعه</span>
                        <a class="rd" href="#">ادامه مطلب <svg class="i" style="width:16px;height:16px" viewBox="0 0 24 24"><use href="#arr"/></svg></a>
                    </div>
                </div>
            </article>
  
            <article class="c">
                <div class="im w"><img src="https://images.unsplash.com/photo-1583337130417-3346a1be7dee?q=80&w=800&auto=format&fit=crop" alt="سگ خانگی" loading="lazy"><span>سلامت</span></div>
                <div class="bd">
                    <h3>راهنمای کامل واکسیناسیون سگ‌ها</h3>
                    <div class="blog-foot">
                        <span class="read-time"><svg class="i" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>۴ دقیقه مطالعه</span>
                        <a class="rd" href="#">ادامه مطلب <svg class="i" style="width:16px;height:16px" viewBox="0 0 24 24"><use href="#arr"/></svg></a>
                    </div>
                </div>
            </article>
  
            <article class="c">
                <div class="im w"><img src="https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?q=80&w=800&auto=format&fit=crop" alt="مراقبت از حیوانات" loading="lazy"><span>بهداشت</span></div>
                <div class="bd">
                    <h3>چطور پت خود را در خانه حمام کنیم؟</h3>
                    <div class="blog-foot">
                        <span class="read-time"><svg class="i" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>۶ دقیقه مطالعه</span>
                        <a class="rd" href="#">ادامه مطلب <svg class="i" style="width:16px;height:16px" viewBox="0 0 24 24"><use href="#arr"/></svg></a>
                    </div>
                </div>
            </article>
        </div>
    </section>
  
    {{-- === بخش تضمین‌ها === --}}
    <section style="padding-top:0">
        <div class="tr">
            <div>
                <svg class="i" viewBox="0 0 24 24"><path d="M3 7h11v9H3zM14 10h4l3 3v3h-7z"/><circle cx="7" cy="19" r="1.5"/><circle cx="17" cy="19" r="1.5"/></svg>
                <h4>ارسال سریع</h4><p>تحویل ۲ تا ۴ روز کاری</p>
            </div>
            <div>
                <svg class="i" viewBox="0 0 24 24"><path d="m12 3 8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="m9 12 2 2 4-4"/></svg>
                <h4>اصالت کالا</h4><p>ضمانت اصالت محصولات</p>
            </div>
            <div>
                <svg class="i" viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 3-6.7"/><path d="M3 4v5h5"/></svg>
                <h4>۷ روز بازگشت</h4><p>طبق شرایط بازگشت کالا</p>
            </div>
            <div>
                <svg class="i" viewBox="0 0 24 24"><rect x="3" y="6" width="18" height="12" rx="3"/><path d="M3 10h18"/></svg>
                <h4>پرداخت امن</h4><p>پرداخت از درگاه معتبر</p>
            </div>
        </div>
    </section>
  
    {{-- === بخش خبرنامه === --}}
    <section class="newsletter-wrap">
        <div class="newsletter-box">
            <div class="nl-text">
                <h3>عضو خانواده Kima Pet شوید 🐾</h3>
                <p>از محصولات جدید و پیشنهادهای ویژه باخبر شوید.</p>
                <div class="newsletter-message" id="newsletterMessage" role="status"></div>
            </div>
            <form id="newsletterForm">
                <input type="email" id="newsletterEmail" placeholder="ایمیل خود را وارد کنید..." aria-label="ایمیل شما" required>
                <button type="submit">عضویت در خبرنامه</button>
            </form>
        </div>
    </section>
</main>
@endsection