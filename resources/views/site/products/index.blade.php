@extends('site.layouts.app')

@section('title', 'فروشگاه کیما پت | خرید محصولات حیوانات خانگی')

@push('styles')
<link rel="stylesheet" href="{{ asset('site/css/kps-shop.css') }}?v=50">
@endpush

@section('content')

@php
    $selectedCategories = collect($selectedCategories ?? []);
    $selectedCategorySlugs = $selectedCategories
        ->map(fn ($item) => is_object($item) ? $item->slug : $item)
        ->map(fn ($item) => (string) $item)
        ->values()
        ->all();

    $sort = $sort ?? request('sort', 'newest');
    $search = trim((string) ($search ?? request('q', '')));
    $discountOnly = (bool) ($discountOnly ?? request()->boolean('discount'));

    $sortLabels = [
        'newest'     => 'جدیدترین',
        'price_asc'  => 'ارزان‌ترین',
        'price_desc' => 'گران‌ترین',
    ];

    $activeFiltersCount = count($selectedCategorySlugs) + ($discountOnly ? 1 : 0);

    $heading = 'فروشگاه کیما پت';

    if ($search !== '') {
        $heading = 'نتایج جستجو برای «' . $search . '»';
    } elseif ($selectedCategories->count() === 1) {
        $heading = $selectedCategories->first()->name ?? $heading;
    }

    $baseQuery = request()->except('page');

    $makeUrl = function (array $overrides = []) use ($baseQuery) {
        $query = array_merge($baseQuery, $overrides);
        $query = array_filter($query, fn($v) => $v !== null && $v !== '');
        return route('site.products.index', $query);
    };
@endphp

<div class="kp-shop">

    {{-- ═══ Breadcrumb ═══ --}}
    <div class="kp-container">
        <div class="kp-breadcrumb" role="navigation" aria-label="مسیر صفحه">
            <a href="{{ url('/') }}">خانه</a>
            <span aria-hidden="true">/</span>
            <strong>فروشگاه</strong>
        </div>
    </div>

    {{-- ═══ Hero ═══ --}}
    <div class="kp-container">
        <div class="kp-hero">
            <div class="kp-hero-copy">
                <span class="kp-hero-kicker">
                    <span class="kp-hero-dot" aria-hidden="true"></span>
                    KIMA PET STORE
                </span>
                <h1>{{ $heading }}</h1>
                <p>هر چیزی که برای شادی، سلامتی و مراقبت از دوست کوچولوی خود نیاز دارید.</p>
            </div>
            <div class="kp-hero-stats" aria-hidden="true">
                <div class="kp-hero-stat">
                    <strong>{{ $products->total() }}</strong>
                    <span>محصول</span>
                </div>
                <div class="kp-hero-stat">
                    <strong>{{ $categories->count() }}</strong>
                    <span>دسته</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══ Main ═══ --}}
    <div class="kp-container kp-main">

        {{-- Toolbar --}}
        <div class="kp-toolbar">
            <button type="button" class="kp-filter-btn" data-kp-open-filter>
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4 7h16M7 12h10m-7 5h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                <span>فیلتر</span>
                @if($activeFiltersCount > 0)
                    <span class="kp-filter-btn-badge">{{ $activeFiltersCount }}</span>
                @endif
            </button>

            <div class="kp-sort-pills" role="tablist" aria-label="مرتب‌سازی">
                @foreach($sortLabels as $key => $label)
                    <a
                        href="{{ $makeUrl(['sort' => $key]) }}"
                        class="kp-sort-pill {{ $sort === $key ? 'is-active' : '' }}"
                        role="tab"
                        aria-selected="{{ $sort === $key ? 'true' : 'false' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Active filters --}}
        @if($activeFiltersCount > 0 || $search !== '')
            <div class="kp-active-filters">
                @foreach($selectedCategories as $category)
                    @php
                        $categorySlug = is_object($category) ? $category->slug : $category;
                        $categoryName = is_object($category) ? $category->name : $category;
                        $remaining = array_values(array_filter(
                            $selectedCategorySlugs,
                            fn($slug) => $slug !== (string) $categorySlug
                        ));
                    @endphp

                    <a class="kp-active-chip" href="{{ $makeUrl(['categories' => $remaining ?: null]) }}">
                        {{ $categoryName }}
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M6 6l12 12M6 18 18 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </a>
                @endforeach

                @if($discountOnly)
                    <a class="kp-active-chip" href="{{ $makeUrl(['discount' => null]) }}">
                        تخفیف‌دار
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M6 6l12 12M6 18 18 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </a>
                @endif

                @if($search !== '')
                    <a class="kp-active-chip" href="{{ $makeUrl(['q' => null]) }}">
                        {{ $search }}
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M6 6l12 12M6 18 18 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </a>
                @endif

                <a class="kp-clear-all" href="{{ route('site.products.index') }}">
                    پاک کردن همه
                </a>
            </div>
        @endif

        {{-- Products --}}
        @if($products->count())
            <div class="kp-products">
                @foreach($products as $product)
                    @php
                        $variant = $product->variants->firstWhere('is_default', true)
                            ?? $product->variants->first();

                        $imgPath = optional($product->primaryImage)->image;

                        $hasStock = $variant && (int) $variant->stock > 0;
                        $hasPrice = $variant && $variant->price !== null;

                        $discount = $variant && $variant->discount_percentage
                            ? (float) $variant->discount_percentage
                            : 0;

                        $finalPrice = $variant ? (float) $variant->price : 0;
                        $oldPrice = $discount > 0
                            ? round($finalPrice / (1 - ($discount / 100)))
                            : null;
                    @endphp

                    <article class="kp-card">
                        <a
                            href="{{ route('site.products.show', $product->slug) }}"
                            class="kp-card-media"
                            aria-label="{{ $product->name }}"
                        >
                            @if($imgPath)
                                <img src="{{ asset('storage/' . $imgPath) }}" alt="{{ $product->name }}" loading="lazy">
                            @else
                                <span class="kp-card-placeholder" aria-hidden="true">🐾</span>
                            @endif

                            @if($discount > 0)
                                <span class="kp-badge kp-badge-sale">{{ number_format($discount) }}٪</span>
                            @endif
                            @if(!$hasStock)
                                <span class="kp-badge kp-badge-out">ناموجود</span>
                            @endif
                        </a>

                        <div class="kp-card-body">
                            @if($product->category)
                                <span class="kp-card-cat">{{ $product->category->name }}</span>
                            @endif

                            <h3 class="kp-card-title">
                                <a href="{{ route('site.products.show', $product->slug) }}">
                                    {{ $product->name }}
                                </a>
                            </h3>

                            <div class="kp-card-foot">
                                <div class="kp-card-price">
                                    @if($hasPrice)
                                        @if($discount > 0)
                                            <span class="kp-price-old">{{ number_format($oldPrice) }}</span>
                                        @endif
                                        <strong class="kp-price-new">
                                            {{ number_format($finalPrice) }}
                                            <small>تومان</small>
                                        </strong>
                                    @else
                                        <span class="kp-price-none">مشاهده</span>
                                    @endif
                                </div>

                                @if($variant)
                                    <button
                                        type="button"
                                        class="kp-card-cart js-add-to-cart"
                                        data-variant-id="{{ $variant->id }}"
                                        aria-label="افزودن {{ $product->name }} به سبد خرید"
                                        {{ !$hasStock ? 'disabled' : '' }}
                                    >
                                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <path d="M3 4h2l2.2 11.1a2 2 0 0 0 2 1.6h8.5a2 2 0 0 0 1.9-1.4L21 9H6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                            <circle cx="10" cy="20" r="1.3" fill="currentColor"/>
                                            <circle cx="18" cy="20" r="1.3" fill="currentColor"/>
                                        </svg>
                                    </button>
                                @else
                                    <a href="{{ route('site.products.show', $product->slug) }}" class="kp-card-cart" aria-label="مشاهده محصول">
                                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <path d="M7 17 17 7M7 7h10v10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($products->hasPages())
                <div class="kp-pagination">
                    {{ $products->withQueryString()->links() }}
                </div>
            @endif

        @else
            <div class="kp-empty">
                <div class="kp-empty-icon" aria-hidden="true">🐾</div>
                <h3>محصولی پیدا نشد</h3>
                <p>با تغییر فیلترها دوباره امتحان کنید.</p>
                <a href="{{ route('site.products.index') }}" class="kp-empty-btn">
                    مشاهده همه محصولات
                </a>
            </div>
        @endif
    </div>
</div>

{{-- ═══════════ Filter Modal ═══════════ --}}
<div class="kp-modal" id="kpFilterModal" aria-hidden="true">
    <div class="kp-modal-backdrop" data-kp-close></div>

    <div class="kp-modal-panel" role="dialog" aria-modal="true" aria-labelledby="kpModalTitle">

        <div class="kp-modal-head">
            <div class="kp-modal-head-text">
                <span class="kp-modal-kicker">FILTERS</span>
                <h2 id="kpModalTitle">فیلتر محصولات</h2>
            </div>
            <button type="button" class="kp-modal-close" data-kp-close aria-label="بستن">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M6 6l12 12M6 18 18 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
            </button>
        </div>

        <form action="{{ route('site.products.index') }}" method="GET" id="kpFilterForm">
            @if($search !== '')
                <input type="hidden" name="q" value="{{ $search }}">
            @endif

            <div class="kp-modal-body">

                {{-- Categories --}}
                <div class="kp-filter-group">
                    <h3 class="kp-filter-title">دسته‌بندی</h3>

                    <div class="kp-cat-list">
                        @foreach($categories as $cat)
                            @php
                                $children = $cat->children ?? collect();
                                $hasChildren = $children->count() > 0;
                                $groupOpen = in_array($cat->slug, $selectedCategorySlugs)
                                    || $children->contains(fn($child) => in_array($child->slug, $selectedCategorySlugs));
                            @endphp

                            @if($hasChildren)
                                <div class="kp-cat-group {{ $groupOpen ? 'is-open' : '' }}">
                                    {{-- 
                                        ردیف والد: 
                                        - کلیک روی مثلث → باز/بسته
                                        - کلیک روی چک‌باکس → انتخاب دسته والد
                                        - کلیک روی متن → باز/بسته (بدون انتخاب)
                                    --}}
                                    <div class="kp-cat-row">
                                        <label class="kp-check" data-kp-stop>
                                            <input
                                                type="checkbox"
                                                name="categories[]"
                                                value="{{ $cat->slug }}"
                                                data-parent-category
                                                {{ in_array($cat->slug, $selectedCategorySlugs) ? 'checked' : '' }}
                                            >
                                            <span class="kp-check-box"></span>
                                        </label>

                                        <button
                                            type="button"
                                            class="kp-cat-toggle"
                                            aria-expanded="{{ $groupOpen ? 'true' : 'false' }}"
                                        >
                                            <span class="kp-cat-name">{{ $cat->name }}</span>
                                            <svg class="kp-cat-chevron" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <path d="m7 10 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </button>

                                        @if(in_array($cat->slug, $selectedCategorySlugs))
                                            <span class="kp-cat-selected-dot" aria-hidden="true"></span>
                                        @endif
                                    </div>

                                    <div class="kp-cat-children">
                                        @foreach($children as $child)
                                            <label class="kp-check kp-subcat">
                                                <input
                                                    type="checkbox"
                                                    name="categories[]"
                                                    value="{{ $child->slug }}"
                                                    data-child-category
                                                    {{ in_array($child->slug, $selectedCategorySlugs) ? 'checked' : '' }}
                                                >
                                                <span class="kp-check-box"></span>
                                                <span>{{ $child->name }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <label class="kp-check kp-cat-single">
                                    <input
                                        type="checkbox"
                                        name="categories[]"
                                        value="{{ $cat->slug }}"
                                        {{ in_array($cat->slug, $selectedCategorySlugs) ? 'checked' : '' }}
                                    >
                                    <span class="kp-check-box"></span>
                                    <span>{{ $cat->name }}</span>
                                </label>
                            @endif
                        @endforeach
                    </div>
                </div>

                {{-- Sort --}}
                <div class="kp-filter-group">
                    <h3 class="kp-filter-title">مرتب‌سازی</h3>

                    <div class="kp-sort-options">
                        @foreach($sortLabels as $key => $label)
                            <label class="kp-sort-option {{ $sort === $key ? 'is-selected' : '' }}">
                                <input
                                    type="radio"
                                    name="sort"
                                    value="{{ $key }}"
                                    {{ $sort === $key ? 'checked' : '' }}
                                >
                                <span class="kp-radio"></span>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Discount --}}
                <div class="kp-filter-group">
                    <label class="kp-discount-option">
                        <span class="kp-discount-text">
                            <strong>فقط تخفیف‌دارها</strong>
                            <small>محصولات با قیمت ویژه</small>
                        </span>
                        <span class="kp-switch">
                            <input type="checkbox" name="discount" value="1" {{ $discountOnly ? 'checked' : '' }}>
                            <span class="kp-switch-track" aria-hidden="true"></span>
                        </span>
                    </label>
                </div>
            </div>

            <div class="kp-modal-foot">
                <button type="button" class="kp-btn-reset" data-kp-clear>پاک کردن</button>
                <button type="submit" class="kp-btn-apply">نمایش محصولات</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
(function () {
    'use strict';

    function initFilterModal() {
        const modal = document.getElementById('kpFilterModal');
        if (!modal || modal.dataset.ready === '1') return;
        modal.dataset.ready = '1';

        const openBtn = document.querySelector('[data-kp-open-filter]');
        const closeEls = modal.querySelectorAll('[data-kp-close]');
        const panel = modal.querySelector('.kp-modal-panel');
        const form = document.getElementById('kpFilterForm');

        let lastFocus = null;

        function open() {
            lastFocus = document.activeElement;
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('kp-modal-open');

            /* فوکوس به دکمه بستن تا کاربر با Tab گم نشود */
            setTimeout(() => {
                const closeBtn = modal.querySelector('.kp-modal-close');
                if (closeBtn) closeBtn.focus({ preventScroll: true });
            }, 150);
        }

        function close() {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('kp-modal-open');

            if (lastFocus && typeof lastFocus.focus === 'function') {
                lastFocus.focus({ preventScroll: true });
            }
        }

        if (openBtn) {
            openBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                open();
            });
        }

        closeEls.forEach(el => {
            el.addEventListener('click', function (e) {
                e.preventDefault();
                close();
            });
        });

        document.addEventListener('keydown', function (e) {
            if (!modal.classList.contains('is-open')) return;

            if (e.key === 'Escape') {
                e.preventDefault();
                close();
            }

            if (e.key === 'Tab') {
                const focusable = [...panel.querySelectorAll(
                    'button:not(:disabled), input:not(:disabled), a[href]'
                )].filter(el => el.offsetParent !== null);

                if (!focusable.length) return;
                const first = focusable[0];
                const last = focusable[focusable.length - 1];

                if (e.shiftKey && document.activeElement === first) {
                    e.preventDefault(); last.focus();
                } else if (!e.shiftKey && document.activeElement === last) {
                    e.preventDefault(); first.focus();
                }
            }
        });

        /* ═══ باز/بسته کردن گروه با کلیک روی دکمه toggle ═══ */
        modal.querySelectorAll('.kp-cat-toggle').forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                const group = this.closest('.kp-cat-group');
                if (!group) return;

                group.classList.toggle('is-open');
                this.setAttribute(
                    'aria-expanded',
                    group.classList.contains('is-open') ? 'true' : 'false'
                );
            });
        });

        /* ═══ همگام‌سازی parent/child ═══ */
        function syncParents() {
            modal.querySelectorAll('.kp-cat-group').forEach(group => {
                const parent = group.querySelector('[data-parent-category]');
                const children = [...group.querySelectorAll('[data-child-category]')];
                if (!parent || !children.length) return;

                /* اگر زیرمجموعه انتخاب شده، والد را تیک نزن */
                if (children.some(c => c.checked) && parent.checked) {
                    parent.checked = false;
                }
            });
        }

        modal.querySelectorAll('[data-parent-category]').forEach(parent => {
            parent.addEventListener('change', function () {
                if (!this.checked) return;
                const group = this.closest('.kp-cat-group');
                if (!group) return;
                group.querySelectorAll('[data-child-category]').forEach(c => {
                    c.checked = false;
                });
            });
        });

        modal.querySelectorAll('[data-child-category]').forEach(child => {
            child.addEventListener('change', function () {
                if (!this.checked) return;
                const parent = this.closest('.kp-cat-group')
                    ?.querySelector('[data-parent-category]');
                if (parent) parent.checked = false;
            });
        });

        /* Radio مرتب‌سازی */
        modal.querySelectorAll('.kp-sort-option input').forEach(input => {
            input.addEventListener('change', function () {
                modal.querySelectorAll('.kp-sort-option').forEach(opt => {
                    opt.classList.toggle(
                        'is-selected',
                        opt.querySelector('input').checked
                    );
                });
            });
        });

        /* Clear */
        const clearBtn = modal.querySelector('[data-kp-clear]');
        if (clearBtn) {
            clearBtn.addEventListener('click', function (e) {
                e.preventDefault();
                form.querySelectorAll('input[name="categories[]"]').forEach(i => {
                    i.checked = false;
                });
                const d = form.querySelector('input[name="discount"]');
                if (d) d.checked = false;
                syncParents();
            });
        }

        syncParents();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initFilterModal);
    } else {
        initFilterModal();
    }
})();
</script>
@endpush

@endsection