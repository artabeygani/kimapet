
@extends('site.layouts.app')

@section('title', 'سفارش‌های من | Kima Pet')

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

    $currency = $currency ?? 'تومان';
@endphp

<style>
.kp-orders {
    --navy:#233b62;
    --orange:#f05a28;
    --muted:#788397;
    --line:#edf0f4;
    direction:rtl;
    max-width:1050px;
    margin:35px auto 75px;
    padding:0 18px;
    color:#202b3c;
}
.kp-orders * { box-sizing:border-box; }

.kpo-heading {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
    margin-bottom:22px;
}
.kpo-heading h1 {
    margin:0 0 7px;
    color:var(--navy);
    font-size:22px;
    font-weight:900;
}
.kpo-heading p {
    margin:0;
    color:var(--muted);
    font-size:12px;
}
.kpo-back {
    color:var(--navy);
    font-size:12px;
    font-weight:800;
    text-decoration:none;
}
.kpo-list {
    display:flex;
    flex-direction:column;
    gap:14px;
}
.kpo-card {
    background:#fff;
    border:1px solid var(--line);
    border-radius:17px;
    padding:19px;
    box-shadow:0 5px 20px rgba(25,42,68,.035);
}
.kpo-top {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    padding-bottom:15px;
    border-bottom:1px solid #f0f2f5;
}
.kpo-number {
    color:var(--navy);
    font-weight:900;
    font-size:14px;
    direction:ltr;
    text-align:right;
}
.kpo-date {
    color:var(--muted);
    font-size:11px;
    margin-top:6px;
}
.kpo-status {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:8px 13px;
    border-radius:30px;
    font-size:11px;
    font-weight:800;
    white-space:nowrap;
}
.kpo-status.waiting { background:#fff0d6;color:#94620d; }
.kpo-status.processing { background:#e4efff;color:#24549a; }
.kpo-status.shipped { background:#e5f6f0;color:#16815d; }
.kpo-status.completed { background:#e5f6e9;color:#238344; }
.kpo-status.cancelled { background:#ffe8e8;color:#bd3d3d; }

.kpo-bottom {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
    padding-top:15px;
}
.kpo-meta {
    display:flex;
    flex-wrap:wrap;
    gap:18px;
}
.kpo-meta-item {
    display:flex;
    flex-direction:column;
    gap:5px;
}
.kpo-meta-item span {
    color:var(--muted);
    font-size:10px;
}
.kpo-meta-item strong {
    color:#29374b;
    font-size:13px;
    font-weight:900;
}
.kpo-meta-item strong.discount { color:#16815d; }

.kpo-detail-btn {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width:115px;
    min-height:39px;
    padding:0 14px;
    border-radius:10px;
    background:var(--navy);
    color:#fff;
    font-size:11px;
    font-weight:800;
    text-decoration:none;
    white-space:nowrap;
}
.kpo-detail-btn:hover {
    background:#172b4b;
    color:#fff;
}
.kpo-empty {
    padding:45px 20px;
    background:#fff;
    border:1px solid var(--line);
    border-radius:17px;
    text-align:center;
    color:var(--muted);
    font-size:13px;
}
.kpo-empty-icon {
    font-size:35px;
    margin-bottom:12px;
}
.kpo-pagination {
    margin-top:22px;
}
@media(max-width:600px) {
    .kp-orders { margin:22px auto 50px;padding:0 12px; }
    .kpo-heading h1 { font-size:19px; }
    .kpo-card { padding:15px; }
    .kpo-bottom { align-items:flex-start;flex-direction:column; }
    .kpo-meta { gap:14px 20px; }
    .kpo-detail-btn { width:100%; }
}
</style>

<div class="kp-orders">

    <div class="kpo-heading">
        <div>
            <h1>سفارش‌های من</h1>
            <p>مشاهده سفارش‌ها و پیگیری وضعیت خریدها</p>
        </div>

        <a href="{{ route('site.products.index') }}" class="kpo-back">
            ادامه خرید ←
        </a>
    </div>

    <div class="kpo-list">

        @forelse($orders as $order)
            @php
                [$statusLabel, $statusClass] =
                    $statuses[$order->status] ?? ['نامشخص', 'waiting'];

                $itemsCount = (int) ($order->items_count ?? 0);
            @endphp

            <article class="kpo-card">

                <div class="kpo-top">
                    <div>
                        <div class="kpo-number">
                            {{ $order->order_number }}
                        </div>

                        <div class="kpo-date">
                            تاریخ ثبت:
                            <time class="jalali-date"
                                  datetime="{{ $order->created_at?->toIso8601String() }}">
                                {{ $order->created_at?->format('Y/m/d') ?? '—' }}
                            </time>
                        </div>
                    </div>

                    <span class="kpo-status {{ $statusClass }}">
                        {{ $statusLabel }}
                    </span>
                </div>

                <div class="kpo-bottom">

                    <div class="kpo-meta">

                        <div class="kpo-meta-item">
                            <span>تعداد اقلام</span>
                            <strong>{{ $fa($itemsCount) }} عدد</strong>
                        </div>

                        <div class="kpo-meta-item">
                            <span>مجموع تخفیف</span>
                            <strong class="discount">
                                {{ $fa($order->discount_amount) }} {{ $currency }}
                            </strong>
                        </div>

                        <div class="kpo-meta-item">
                            <span>مبلغ نهایی</span>
                            <strong>
                                {{ $fa($order->total_amount) }} {{ $currency }}
                            </strong>
                        </div>

                    </div>

                    <a
                        href="{{ route('auth.orders.show', $order->id) }}"
                        class="kpo-detail-btn"
                    >
                        مشاهده جزئیات سفارش
                    </a>

                </div>

            </article>

        @empty
            <div class="kpo-empty">
                <div class="kpo-empty-icon">📦</div>
                <strong>هنوز سفارشی ثبت نکرده‌اید.</strong>
                <p>بعد از ثبت اولین سفارش، اطلاعات آن را اینجا مشاهده می‌کنید.</p>
                <a href="{{ route('site.products.index') }}" class="kpo-detail-btn">
                    مشاهده محصولات
                </a>
            </div>
        @endforelse

    </div>

    @if($orders->hasPages())
        <div class="kpo-pagination">
            {{ $orders->links() }}
        </div>
    @endif

</div>

{{-- تبدیل تاریخ میلادی به شمسی --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const formatter = new Intl.DateTimeFormat('fa-IR-u-ca-persian', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit'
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
