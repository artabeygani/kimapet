
@extends('site.layouts.app')

@section('title', 'جزئیات سفارش ' . $order->order_number)

@section('content')
@php
    $fa = fn($value) => strtr(
        number_format((int) $value),
        ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']
    );

    $statuses = [
        'pending' => ['در انتظار بررسی', 'waiting'],
        'processing' => ['در حال آماده‌سازی', 'processing'],
        'shipped' => ['ارسال شده', 'shipped'],
        'completed' => ['تحویل شده', 'completed'],
        'cancelled' => ['لغو شده', 'cancelled'],
    ];

    $paymentStatuses = [
        'unpaid' => 'پرداخت نشده',
        'pending' => 'در انتظار پرداخت',
        'paid' => 'پرداخت شده',
        'failed' => 'پرداخت ناموفق',
        'refunded' => 'مسترد شده',
    ];

    $paymentMethods = [
        'online' => 'پرداخت آنلاین',
        'cod' => 'پرداخت در محل',
    ];

    [$statusLabel, $statusClass] =
        $statuses[$order->status] ?? ['نامشخص', 'waiting'];

    $itemsCount = $order->items->sum('quantity');
    $currency = $currency ?? 'تومان';

    $productDiscount = (int) $order->items->sum('discount_amount');
    $couponDiscount = max(0, (int) $order->discount_amount - $productDiscount);
@endphp

<style>
.kp-detail {
    --navy:#233b62;
    --orange:#f05a28;
    --muted:#788397;
    --line:#edf0f4;
    direction:rtl;
    max-width:1100px;
    margin:35px auto 75px;
    padding:0 18px;
    color:#202b3c;
}
.kp-detail * { box-sizing:border-box; }
.kp-detail a { text-decoration:none; }

.kpd-top {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:15px;
    margin-bottom:22px;
}
.kpd-heading h1 {
    font-size:22px;
    font-weight:900;
    color:var(--navy);
    margin:0 0 7px;
}
.kpd-heading p {
    color:var(--muted);
    font-size:12px;
    margin:0;
}
.kpd-back {
    display:inline-flex;
    align-items:center;
    gap:8px;
    color:var(--navy);
    font-size:13px;
    font-weight:700;
}
.kpd-back svg { width:18px;height:18px; }

.kpd-hero {
    background:linear-gradient(120deg,#233b62,#172b4b);
    border-radius:22px;
    padding:25px 27px;
    color:#fff;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:20px;
    margin-bottom:20px;
}
.kpd-hero-label {
    font-size:12px;
    color:rgba(255,255,255,.65);
    margin-bottom:8px;
}
.kpd-order-number {
    font-size:21px;
    font-weight:900;
    letter-spacing:.4px;
    direction:ltr;
    text-align:right;
}
.kpd-order-date {
    color:rgba(255,255,255,.7);
    font-size:12px;
    margin-top:9px;
}
.kpd-status {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:10px 16px;
    border-radius:30px;
    font-size:12px;
    font-weight:800;
    white-space:nowrap;
}
.kpd-status.waiting { background:#fff0d6;color:#94620d; }
.kpd-status.processing { background:#e4efff;color:#24549a; }
.kpd-status.shipped { background:#e5f6f0;color:#16815d; }
.kpd-status.completed { background:#e5f6e9;color:#238344; }
.kpd-status.cancelled { background:#ffe8e8;color:#bd3d3d; }

.kpd-layout {
    display:grid;
    grid-template-columns:minmax(0,1fr) 310px;
    gap:20px;
    align-items:start;
}
.kpd-main,.kpd-side {
    display:flex;
    flex-direction:column;
    gap:18px;
    min-width:0;
}
.kpd-card {
    background:#fff;
    border:1px solid var(--line);
    border-radius:18px;
    padding:21px;
    box-shadow:0 5px 22px rgba(25,42,68,.035);
}
.kpd-card-title {
    font-size:15px;
    font-weight:900;
    color:var(--navy);
    margin:0 0 19px;
}
.kpd-products { display:flex;flex-direction:column; }
.kpd-product {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:15px;
    padding:15px 0;
    border-bottom:1px solid #f0f2f5;
}
.kpd-product:first-child { padding-top:0; }
.kpd-product:last-child { border-bottom:0;padding-bottom:0; }
.kpd-product-info { min-width:0; }
.kpd-product-name {
    font-size:13px;
    font-weight:800;
    color:#26364c;
    line-height:1.9;
}
.kpd-product-variant {
    font-size:11px;
    color:var(--muted);
    margin-top:3px;
}
.kpd-product-sku {
    font-size:10px;
    color:#9ba4b2;
    margin-top:4px;
    direction:ltr;
    text-align:right;
}
.kpd-product-price {
    text-align:left;
    flex-shrink:0;
}
.kpd-product-price strong {
    display:block;
    font-size:13px;
    color:var(--navy);
    font-weight:900;
    white-space:nowrap;
}
.kpd-product-price span {
    display:block;
    color:var(--muted);
    font-size:11px;
    margin-top:6px;
    white-space:nowrap;
}
.kpd-old-price {
    text-decoration:line-through;
    color:#9ba4b2 !important;
}

.kpd-info-grid {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:17px 22px;
}
.kpd-info-item { min-width:0; }
.kpd-info-label {
    color:var(--muted);
    font-size:11px;
    margin-bottom:7px;
}
.kpd-info-value {
    color:#27364b;
    font-size:13px;
    font-weight:750;
    line-height:1.9;
    overflow-wrap:anywhere;
}
.kpd-info-value.ltr {
    direction:ltr;
    text-align:right;
}

.kpd-summary { display:flex;flex-direction:column;gap:14px; }
.kpd-summary-row {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    font-size:12px;
}
.kpd-summary-row span { color:var(--muted); }
.kpd-summary-row strong {
    color:#29374b;
    font-size:13px;
    font-weight:800;
    text-align:left;
}
.kpd-summary-row.discount strong { color:#16815d; }
.kpd-summary-divider {
    border:0;
    border-top:1px dashed #e4e8ee;
    margin:2px 0;
}
.kpd-coupon {
    padding:11px 12px;
    background:#f0f8f3;
    border:1px dashed #b8dfc7;
    border-radius:11px;
    color:#16815d;
    font-size:12px;
    display:flex;
    justify-content:space-between;
    gap:10px;
}
.kpd-coupon strong {
    direction:ltr;
}
.kpd-total {
    background:#f4f7fb;
    border-radius:13px;
    padding:15px;
    margin-top:3px;
}
.kpd-total .kpd-summary-row span {
    color:var(--navy);
    font-weight:800;
}
.kpd-total .kpd-summary-row strong {
    color:var(--orange);
    font-size:17px;
    font-weight:900;
}
.kpd-note {
    background:#fff9f5;
    border:1px solid #ffeadf;
    border-radius:12px;
    padding:13px;
    font-size:12px;
    color:#72513f;
    line-height:2;
}
.kpd-note-title {
    font-weight:900;
    margin-bottom:5px;
    color:#9a5835;
}
.kpd-actions {
    display:flex;
    flex-direction:column;
    gap:10px;
}
.kpd-btn {
    min-height:46px;
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    font-size:12px;
    font-weight:800;
}
.kpd-btn-primary { background:var(--navy);color:#fff; }
.kpd-btn-light { background:#f2f5f9;color:var(--navy); }
.kpd-empty {
    text-align:center;
    padding:25px 10px;
    color:var(--muted);
    font-size:12px;
}

@media(max-width:800px) {
    .kp-detail { margin:22px auto 50px;padding:0 14px; }
    .kpd-layout { grid-template-columns:1fr; }
}
@media(max-width:560px) {
    .kp-detail { margin-top:16px;padding:0 12px; }
    .kpd-top { align-items:flex-start;margin-bottom:17px; }
    .kpd-heading h1 { font-size:19px; }
    .kpd-heading p { font-size:11px;line-height:1.8; }
    .kpd-back { font-size:11px;white-space:nowrap;margin-top:4px; }
    .kpd-hero {
        border-radius:17px;
        padding:19px 17px;
        align-items:flex-start;
        flex-direction:column;
        gap:14px;
    }
    .kpd-order-number { font-size:18px; }
    .kpd-status { padding:8px 13px;font-size:11px; }
    .kpd-card { padding:17px 15px;border-radius:15px; }
    .kpd-card-title { font-size:14px;margin-bottom:16px; }
    .kpd-info-grid { grid-template-columns:1fr 1fr;gap:16px 12px; }
    .kpd-info-value { font-size:12px; }
    .kpd-product { gap:10px; }
    .kpd-product-name { font-size:12px; }
    .kpd-product-price strong { font-size:12px; }
    .kpd-product-price span { font-size:10px; }
}
@media(max-width:360px) {
    .kpd-info-grid { grid-template-columns:1fr; }
}
</style>

<div class="kp-detail">

    <div class="kpd-top">
        <div class="kpd-heading">
            <h1>جزئیات سفارش</h1>
            <p>اطلاعات و وضعیت سفارش ثبت‌شده شما</p>
        </div>

        <a href="{{ route('auth.orders.index') }}" class="kpd-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M15 18l-6-6 6-6"/>
            </svg>
            بازگشت به سفارش‌ها
        </a>
    </div>

    <div class="kpd-hero">
        <div>
            <div class="kpd-hero-label">شماره سفارش</div>
            <div class="kpd-order-number">{{ $order->order_number }}</div>

            <div class="kpd-order-date">
                ثبت سفارش:
                <time class="jalali-date"
                      datetime="{{ $order->created_at?->toIso8601String() }}">
                    {{ $order->created_at?->format('Y/m/d - H:i') ?? '—' }}
                </time>
            </div>
        </div>

        <span class="kpd-status {{ $statusClass }}">{{ $statusLabel }}</span>
    </div>

    <div class="kpd-layout">

        <div class="kpd-main">

            {{-- محصولات سفارش --}}
            <section class="kpd-card">
                <h2 class="kpd-card-title">🛍️ محصولات سفارش</h2>

                <div class="kpd-products">
                    @forelse($order->items as $item)
                        <div class="kpd-product">
                            <div class="kpd-product-info">
                                <div class="kpd-product-name">
                                    {{ $item->product_name }}
                                </div>

                                @if($item->variant_name)
                                    <div class="kpd-product-variant">
                                        {{ $item->variant_name }}
                                    </div>
                                @endif

                                @if($item->sku)
                                    <div class="kpd-product-sku">
                                        SKU: {{ $item->sku }}
                                    </div>
                                @endif
                            </div>

                            <div class="kpd-product-price">
                                @if((int) $item->discount_amount > 0)
                                    <span class="kpd-old-price">
                                        {{ $fa($item->subtotal) }} {{ $currency }}
                                    </span>
                                @endif

                                <strong>
                                    {{ $fa($item->total) }} {{ $currency }}
                                </strong>

                                <span>تعداد: {{ $fa($item->quantity) }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="kpd-empty">
                            محصولی برای این سفارش ثبت نشده است.
                        </div>
                    @endforelse
                </div>
            </section>

            {{-- مشخصات گیرنده --}}
            <section class="kpd-card">
                <h2 class="kpd-card-title">📍 اطلاعات گیرنده و ارسال</h2>

                <div class="kpd-info-grid">
                    <div class="kpd-info-item">
                        <div class="kpd-info-label">نام تحویل‌گیرنده</div>
                        <div class="kpd-info-value">
                            {{ $order->recipient_name ?: $order->customer_name ?: '—' }}
                        </div>
                    </div>

                    <div class="kpd-info-item">
                        <div class="kpd-info-label">شماره تماس</div>
                        <div class="kpd-info-value ltr">
                            {{ $order->recipient_mobile ?: $order->customer_mobile ?: '—' }}
                        </div>
                    </div>

                    <div class="kpd-info-item">
                        <div class="kpd-info-label">استان</div>
                        <div class="kpd-info-value">{{ $order->province ?: '—' }}</div>
                    </div>

                    <div class="kpd-info-item">
                        <div class="kpd-info-label">شهر</div>
                        <div class="kpd-info-value">{{ $order->city ?: '—' }}</div>
                    </div>

                    <div class="kpd-info-item" style="grid-column:1/-1">
                        <div class="kpd-info-label">آدرس تحویل سفارش</div>
                        <div class="kpd-info-value">{{ $order->shipping_address ?: '—' }}</div>
                    </div>

                    <div class="kpd-info-item">
                        <div class="kpd-info-label">کد پستی</div>
                        <div class="kpd-info-value ltr">{{ $order->postal_code ?: '—' }}</div>
                    </div>

                    <div class="kpd-info-item">
                        <div class="kpd-info-label">روش ارسال</div>
                        <div class="kpd-info-value">{{ $order->admin_note ?: '—' }}</div>
                    </div>
                </div>
            </section>

            {{-- اطلاعات پرداخت --}}
            <section class="kpd-card">
                <h2 class="kpd-card-title">💳 اطلاعات پرداخت</h2>

                <div class="kpd-info-grid">
                    <div class="kpd-info-item">
                        <div class="kpd-info-label">روش پرداخت</div>
                        <div class="kpd-info-value">
                            {{ $paymentMethods[$order->payment_method] ?? '—' }}
                        </div>
                    </div>

                    <div class="kpd-info-item">
                        <div class="kpd-info-label">وضعیت پرداخت</div>
                        <div class="kpd-info-value">
                            {{ $paymentStatuses[$order->payment_status] ?? 'نامشخص' }}
                        </div>
                    </div>
                </div>
            </section>

            @if($order->customer_note)
                <section class="kpd-note">
                    <div class="kpd-note-title">توضیحات شما برای سفارش</div>
                    {{ $order->customer_note }}
                </section>
            @endif

        </div>

        <aside class="kpd-side">

            {{-- خلاصه مالی --}}
            <section class="kpd-card">
                <h2 class="kpd-card-title">🧾 خلاصه سفارش</h2>

                <div class="kpd-summary">

                    <div class="kpd-summary-row">
                        <span>تعداد اقلام سفارش</span>
                        <strong>{{ $fa($itemsCount) }} عدد</strong>
                    </div>

                    <div class="kpd-summary-row">
                        <span>مبلغ اولیه محصولات</span>
                        <strong>{{ $fa($order->subtotal) }} {{ $currency }}</strong>
                    </div>

                    @if($productDiscount > 0)
                        <div class="kpd-summary-row discount">
                            <span>تخفیف محصولات</span>
                            <strong>
                                − {{ $fa($productDiscount) }} {{ $currency }}
                            </strong>
                        </div>
                    @endif

                    @if($couponDiscount > 0)
                        <div class="kpd-summary-row discount">
                            <span>تخفیف کد تخفیف</span>
                            <strong>
                                − {{ $fa($couponDiscount) }} {{ $currency }}
                            </strong>
                        </div>

                        @if($order->coupon_code)
                            <div class="kpd-coupon">
                                <span>کد تخفیف استفاده‌شده</span>
                                <strong>{{ $order->coupon_code }}</strong>
                            </div>
                        @endif
                    @endif

                    <div class="kpd-summary-row">
                        <span>مجموع تخفیف</span>
                        <strong style="color:#16815d">
                            {{ $fa($order->discount_amount) }} {{ $currency }}
                        </strong>
                    </div>

                    <div class="kpd-summary-row">
                        <span>هزینه ارسال</span>
                        <strong>
                            {{ $order->shipping_amount > 0
                                ? $fa($order->shipping_amount) . ' ' . $currency
                                : 'رایگان' }}
                        </strong>
                    </div>

                    <hr class="kpd-summary-divider">

                    <div class="kpd-total">
                        <div class="kpd-summary-row">
                            <span>مبلغ نهایی</span>
                            <strong>
                                {{ $fa($order->total_amount) }} {{ $currency }}
                            </strong>
                        </div>
                    </div>

                </div>
            </section>

            <div class="kpd-actions">
                <a href="{{ route('auth.orders.index') }}" class="kpd-btn kpd-btn-primary">
                    مشاهده همه سفارش‌ها
                </a>

                <a href="{{ route('site.products.index') }}" class="kpd-btn kpd-btn-light">
                    ادامه خرید
                </a>
            </div>

        </aside>

    </div>
</div>

{{-- نمایش تاریخ شمسی --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const formatter = new Intl.DateTimeFormat('fa-IR-u-ca-persian', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        hourCycle: 'h23'
    });

    document.querySelectorAll('.jalali-date').forEach(function (element) {
        const value = element.getAttribute('datetime');
        if (!value) return;

        const date = new Date(value);
        if (Number.isNaN(date.getTime())) return;

        element.textContent = formatter.format(date);
    });
});
</script>
@endsection
