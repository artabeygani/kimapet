
@extends('admin.layouts.app')

@section('title', 'داشبورد')
@section('header', 'داشبورد مدیریت')

@section('content')

<style>
.dashboard {
    display:flex;
    flex-direction:column;
    gap:22px;
    color:#24344d;
}

.dashboard * {
    box-sizing:border-box;
}

.dashboard-welcome {
    background:linear-gradient(115deg,#233b62,#385b89);
    border-radius:18px;
    padding:25px 28px;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:20px;
}

.dashboard-welcome h2 {
    font-size:21px;
    margin:0 0 9px;
    font-weight:800;
}

.dashboard-welcome p {
    font-size:12px;
    line-height:2;
    color:#dce6f3;
    margin:0;
}

.dashboard-date {
    background:rgba(255,255,255,.12);
    padding:11px 16px;
    border-radius:12px;
    font-size:12px;
    white-space:nowrap;
}

.dashboard-stats {
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:16px;
}

.dashboard-stat {
    background:#fff;
    border:1px solid #edf0f5;
    border-radius:16px;
    padding:19px;
    min-width:0;
}

.dashboard-stat-top {
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:17px;
}

.dashboard-stat-icon {
    width:43px;
    height:43px;
    border-radius:13px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:21px;
}

.ds-blue {background:#edf4ff;color:#3974c7}
.ds-green {background:#eaf8f0;color:#26965d}
.ds-orange {background:#fff3e8;color:#e68b35}
.ds-purple {background:#f3edff;color:#8961ce}
.ds-red {background:#fff0ef;color:#df5b57}

.dashboard-stat-number {
    font-size:25px;
    font-weight:800;
    color:#263b59;
    direction:ltr;
    text-align:right;
}

.dashboard-stat-title {
    font-size:12px;
    color:#7c8798;
    margin-top:7px;
}

.dashboard-stat-sub {
    font-size:11px;
    color:#8b96a7;
    margin-top:9px;
}

.dashboard-section-grid {
    display:grid;
    grid-template-columns:1.55fr 1fr;
    gap:18px;
}

.dashboard-card {
    background:#fff;
    border:1px solid #edf0f5;
    border-radius:16px;
    padding:20px;
    min-width:0;
}

.dashboard-card-header {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    margin-bottom:20px;
}

.dashboard-card-title {
    font-size:14px;
    font-weight:800;
    color:#293e5c;
    margin:0;
}

.dashboard-link {
    font-size:11px;
    color:#426b9d;
    text-decoration:none;
}

.dashboard-link:hover {
    color:#e77d32;
}

.dashboard-revenue-box {
    background:#f7f9fc;
    padding:15px;
    border-radius:12px;
    margin-bottom:20px;
}

.dashboard-revenue-box small {
    color:#8390a2;
    font-size:11px;
}

.dashboard-revenue-box strong {
    display:block;
    font-size:21px;
    color:#263e61;
    margin-top:8px;
}

.dashboard-chart {
    display:flex;
    align-items:flex-end;
    gap:12px;
    height:175px;
    padding-top:10px;
}

.dashboard-chart-item {
    flex:1;
    height:100%;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:flex-end;
    gap:9px;
    min-width:0;
}

.dashboard-chart-bar-wrap {
    height:135px;
    width:100%;
    display:flex;
    align-items:flex-end;
    justify-content:center;
}

.dashboard-chart-bar {
    width:min(34px,75%);
    min-height:4px;
    background:linear-gradient(180deg,#527eb6,#2b4c76);
    border-radius:7px 7px 3px 3px;
    transition:.2s;
}

.dashboard-chart-bar:hover {
    background:#e98c43;
}

.dashboard-chart-label {
    color:#8994a4;
    font-size:10px;
    direction:ltr;
}

.dashboard-chart-value {
    font-size:9px;
    color:#8290a2;
}

.dashboard-table-wrap {
    overflow-x:auto;
}

.dashboard-table {
    width:100%;
    border-collapse:collapse;
    white-space:nowrap;
}

.dashboard-table th {
    text-align:right;
    font-size:11px;
    color:#8994a4;
    font-weight:600;
    padding:12px 10px;
    background:#f8f9fb;
}

.dashboard-table td {
    padding:14px 10px;
    border-bottom:1px solid #f0f2f5;
    font-size:11px;
    color:#526176;
}

.dashboard-table tr:last-child td {
    border-bottom:0;
}

.dashboard-table strong {
    color:#344761;
}

.dashboard-status {
    display:inline-flex;
    padding:5px 9px;
    border-radius:7px;
    font-size:10px;
    font-weight:700;
}

.status-pending {background:#fff4df;color:#c28a27}
.status-processing {background:#eaf2ff;color:#4777bc}
.status-shipped {background:#f0eaff;color:#8763c5}
.status-completed {background:#e8f7ef;color:#26915a}
.status-cancelled {background:#fff0ef;color:#d65b55}
.status-paid {background:#e8f7ef;color:#26915a}
.status-unpaid {background:#fff3e5;color:#ce8734}

.dashboard-list {
    display:flex;
    flex-direction:column;
}

.dashboard-list-item {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    padding:13px 0;
    border-bottom:1px solid #f0f2f5;
}

.dashboard-list-item:last-child {
    border-bottom:0;
}

.dashboard-list-main {
    min-width:0;
}

.dashboard-list-main strong {
    display:block;
    color:#40516a;
    font-size:12px;
    overflow:hidden;
    text-overflow:ellipsis;
    white-space:nowrap;
}

.dashboard-list-main small {
    display:block;
    font-size:10px;
    color:#929dad;
    margin-top:6px;
}

.dashboard-list-value {
    font-size:11px;
    font-weight:700;
    color:#344b69;
    white-space:nowrap;
}

.dashboard-product-icon,
.dashboard-customer-avatar {
    width:37px;
    height:37px;
    border-radius:11px;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
    background:#f0f4fa;
    color:#45668f;
    font-size:15px;
    font-weight:800;
}

.dashboard-empty {
    padding:28px 10px;
    text-align:center;
    color:#9aa4b3;
    font-size:12px;
}

.dashboard-stock {
    color:#dc6a50;
    font-weight:800;
}

.dashboard-stock-ok {
    color:#299765;
    font-weight:800;
}

.dashboard-quick-grid {
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:13px;
}

.dashboard-quick {
    text-decoration:none;
    color:#405675;
    background:#fff;
    border:1px solid #edf0f5;
    padding:17px;
    border-radius:14px;
    display:flex;
    align-items:center;
    gap:12px;
    transition:.2s;
}

.dashboard-quick:hover {
    border-color:#c7d6e9;
    background:#f8faff;
    transform:translateY(-2px);
}

.dashboard-quick-icon {
    width:39px;
    height:39px;
    background:#edf3fb;
    border-radius:11px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:18px;
}

.dashboard-quick strong {
    font-size:12px;
}

.dashboard-quick small {
    display:block;
    color:#929dad;
    font-size:10px;
    margin-top:5px;
}

@media(max-width:1100px) {
    .dashboard-stats {
        grid-template-columns:repeat(2,minmax(0,1fr));
    }

    .dashboard-section-grid {
        grid-template-columns:1fr;
    }

    .dashboard-quick-grid {
        grid-template-columns:repeat(2,minmax(0,1fr));
    }
}

@media(max-width:600px) {
    .dashboard-welcome {
        padding:20px;
        flex-direction:column;
        align-items:flex-start;
    }

    .dashboard-stats {
        gap:10px;
    }

    .dashboard-stat {
        padding:14px;
    }

    .dashboard-stat-number {
        font-size:20px;
    }

    .dashboard-card {
        padding:14px;
    }

    .dashboard-quick-grid {
        grid-template-columns:1fr;
    }
}
</style>

@php
    $money = fn($value) => number_format((float) $value) . ' تومان';

    $statusClasses = [
        'pending' => 'status-pending',
        'processing' => 'status-processing',
        'shipped' => 'status-shipped',
        'completed' => 'status-completed',
        'cancelled' => 'status-cancelled',
    ];

    $paymentClasses = [
        'paid' => 'status-paid',
        'unpaid' => 'status-unpaid',
    ];
@endphp

<div class="dashboard">

    {{-- خوش آمدگویی --}}
    <div class="dashboard-welcome">
        <div>
            <h2>سلام، {{ auth()->user()->name }} 👋</h2>
            <p>
                به پنل مدیریت KimaPet خوش آمدید.
                اینجا می‌توانید وضعیت فروشگاه، سفارش‌ها و محصولات خود را بررسی کنید.
            </p>
        </div>

        <div class="dashboard-date">
            📅 {{ now()->format('Y/m/d') }}
        </div>
    </div>

    {{-- آمار کلی --}}
    <div class="dashboard-stats">

        <div class="dashboard-stat">
            <div class="dashboard-stat-top">
                <div class="dashboard-stat-icon ds-blue">📦</div>
            </div>
            <div class="dashboard-stat-number">
                {{ number_format($totalProducts) }}
            </div>
            <div class="dashboard-stat-title">کل محصولات</div>
            <div class="dashboard-stat-sub">
                {{ number_format($activeProducts) }} محصول فعال
            </div>
        </div>

        <div class="dashboard-stat">
            <div class="dashboard-stat-top">
                <div class="dashboard-stat-icon ds-orange">🛍️</div>
            </div>
            <div class="dashboard-stat-number">
                {{ number_format($totalOrders) }}
            </div>
            <div class="dashboard-stat-title">کل سفارش‌ها</div>
            <div class="dashboard-stat-sub">
                {{ number_format($todayOrders) }} سفارش امروز
            </div>
        </div>

        <div class="dashboard-stat">
            <div class="dashboard-stat-top">
                <div class="dashboard-stat-icon ds-green">👥</div>
            </div>
            <div class="dashboard-stat-number">
                {{ number_format($totalCustomers) }}
            </div>
            <div class="dashboard-stat-title">مشتریان فروشگاه</div>
            <div class="dashboard-stat-sub">
                آخرین اطلاعات مشتریان
            </div>
        </div>

        <div class="dashboard-stat">
            <div class="dashboard-stat-top">
                <div class="dashboard-stat-icon ds-purple">✍️</div>
            </div>
            <div class="dashboard-stat-number">
                {{ number_format($totalPosts) }}
            </div>
            <div class="dashboard-stat-title">مقالات وبلاگ</div>
            <div class="dashboard-stat-sub">
                مجموع مقالات ثبت‌شده
            </div>
        </div>

    </div>

    {{-- فروش و نمودار --}}
    <div class="dashboard-section-grid">

        <div class="dashboard-card">

            <div class="dashboard-card-header">
                <h3 class="dashboard-card-title">📈 گزارش فروش ۷ روز اخیر</h3>
                <span class="dashboard-link">فروش پرداخت‌شده</span>
            </div>

            <div class="dashboard-revenue-box">
                <small>مجموع فروش امروز</small>
                <strong>{{ $money($todayRevenue) }}</strong>
                <small>
                    {{ number_format($todayPaidOrders) }} سفارش پرداخت‌شده
                </small>
            </div>

            <div class="dashboard-chart">

                @foreach($salesChart as $day)

                    @php
                        $height = $chartMax > 0
                            ? ($day['total'] / $chartMax) * 100
                            : 0;
                    @endphp

                    <div class="dashboard-chart-item">

                        <span class="dashboard-chart-value">
                            {{ $day['orders'] }}
                        </span>

                        <div class="dashboard-chart-bar-wrap">
                            <div
                                class="dashboard-chart-bar"
                                style="height:{{ $height > 0 ? max(4, $height) : 3 }}%"
                                title="{{ $money($day['total']) }}"
                            ></div>
                        </div>

                        <span class="dashboard-chart-label">
                            {{ $day['label'] }}
                        </span>

                    </div>

                @endforeach

            </div>

            <div style="font-size:10px;color:#929dad;margin-top:12px">
                اعداد بالای نمودار نشان‌دهنده تعداد سفارش‌های پرداخت‌شده هستند.
            </div>

        </div>

        <div class="dashboard-card">

            <div class="dashboard-card-header">
                <h3 class="dashboard-card-title">💰 وضعیت درآمد</h3>
            </div>

            <div class="dashboard-list">

                <div class="dashboard-list-item">
                    <div class="dashboard-list-main">
                        <strong>فروش امروز</strong>
                        <small>پرداخت‌های موفق امروز</small>
                    </div>
                    <div class="dashboard-list-value">
                        {{ $money($todayRevenue) }}
                    </div>
                </div>

                <div class="dashboard-list-item">
                    <div class="dashboard-list-main">
                        <strong>فروش این ماه</strong>
                        <small>از ابتدای ماه تا امروز</small>
                    </div>
                    <div class="dashboard-list-value">
                        {{ $money($monthRevenue) }}
                    </div>
                </div>

                <div class="dashboard-list-item">
                    <div class="dashboard-list-main">
                        <strong>کل فروش</strong>
                        <small>مجموع سفارش‌های پرداخت‌شده</small>
                    </div>
                    <div class="dashboard-list-value">
                        {{ $money($totalRevenue) }}
                    </div>
                </div>

                <div class="dashboard-list-item">
                    <div class="dashboard-list-main">
                        <strong>سفارش‌های در انتظار</strong>
                        <small>نیازمند بررسی مدیر</small>
                    </div>
                    <div class="dashboard-list-value">
                        {{ number_format($pendingOrders) }}
                    </div>
                </div>

                <div class="dashboard-list-item">
                    <div class="dashboard-list-main">
                        <strong>سفارش‌های در حال پردازش</strong>
                        <small>در حال آماده‌سازی</small>
                    </div>
                    <div class="dashboard-list-value">
                        {{ number_format($processingOrders) }}
                    </div>
                </div>

                <div class="dashboard-list-item">
                    <div class="dashboard-list-main">
                        <strong>سفارش‌های تکمیل‌شده</strong>
                        <small>تحویل و تکمیل شده</small>
                    </div>
                    <div class="dashboard-list-value">
                        {{ number_format($completedOrders) }}
                    </div>
                </div>

            </div>

        </div>

    </div>

    {{-- آخرین سفارش‌ها --}}
    <div class="dashboard-card">

        <div class="dashboard-card-header">
            <h3 class="dashboard-card-title">🛍️ آخرین سفارش‌ها</h3>
            <a href="{{ route('admin.orders.index') }}" class="dashboard-link">
                مشاهده همه سفارش‌ها ←
            </a>
        </div>

        <div class="dashboard-table-wrap">

            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>شماره سفارش</th>
                        <th>مشتری</th>
                        <th>مبلغ سفارش</th>
                        <th>وضعیت سفارش</th>
                        <th>وضعیت پرداخت</th>
                        <th>تاریخ ثبت</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($recentOrders as $order)

                        <tr>
                            <td>
                                <strong>{{ $order->order_number }}</strong>
                            </td>

                            <td>{{ $order->customer_name }}</td>

                            <td>
                                {{ $money($order->total_amount) }}
                            </td>

                            <td>
                                <span class="dashboard-status {{ $statusClasses[$order->status] ?? 'status-pending' }}">
                                    {{ $order->status_label }}
                                </span>
                            </td>

                            <td>
                                <span class="dashboard-status {{ $paymentClasses[$order->payment_status] ?? 'status-pending' }}">
                                    {{ $order->payment_status_label }}
                                </span>
                            </td>

                            <td>
                                {{ $order->created_at?->format('Y/m/d') }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6">
                                <div class="dashboard-empty">
                                    هنوز سفارشی ثبت نشده است.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

    </div>

    {{-- محصولات و موجودی --}}
    <div class="dashboard-section-grid">

        <div class="dashboard-card">

            <div class="dashboard-card-header">
                <h3 class="dashboard-card-title">🏆 محصولات پرفروش</h3>
                <a href="{{ route('admin.products.index') }}" class="dashboard-link">
                    مدیریت محصولات ←
                </a>
            </div>

            <div class="dashboard-list">

                @forelse($topProducts as $product)

                    <div class="dashboard-list-item">

                        <div style="display:flex;align-items:center;gap:11px;min-width:0">
                            <div class="dashboard-product-icon">📦</div>

                            <div class="dashboard-list-main">
                                <strong>{{ $product->product_name }}</strong>
                                <small>
                                    فروش {{ number_format($product->sold_quantity) }} عدد
                                </small>
                            </div>
                        </div>

                        <div class="dashboard-list-value">
                            {{ $money($product->sold_amount) }}
                        </div>

                    </div>

                @empty

                    <div class="dashboard-empty">
                        هنوز فروش ثبت‌شده‌ای برای محصولات وجود ندارد.
                    </div>

                @endforelse

            </div>

        </div>

        <div class="dashboard-card">

            <div class="dashboard-card-header">
                <h3 class="dashboard-card-title">⚠️ وضعیت موجودی انبار</h3>
                <span class="dashboard-link">
                    {{ number_format($totalStock) }} عدد موجود
                </span>
            </div>

            <div style="display:flex;gap:12px;margin-bottom:15px">

                <div style="flex:1;background:#fff1ef;padding:13px;border-radius:11px">
                    <small style="font-size:10px;color:#bd756b">ناموجود</small>
                    <strong style="display:block;font-size:20px;color:#d65d54;margin-top:5px">
                        {{ number_format($outOfStockCount) }}
                    </strong>
                </div>

                <div style="flex:1;background:#fff6e9;padding:13px;border-radius:11px">
                    <small style="font-size:10px;color:#b88a4c">موجودی کم</small>
                    <strong style="display:block;font-size:20px;color:#d58c37;margin-top:5px">
                        {{ number_format($lowStockVariants->where('stock', '>', 0)->count()) }}
                    </strong>
                </div>

            </div>

            <div class="dashboard-list">

                @forelse($lowStockVariants as $variant)

                    <div class="dashboard-list-item">

                        <div class="dashboard-list-main">
                            <strong>
                                {{ $variant->product?->name ?? 'محصول حذف‌شده' }}
                            </strong>

                            <small>{{ $variant->name }}</small>
                        </div>

                        <div class="{{ $variant->stock <= 0 ? 'dashboard-stock' : 'dashboard-stock-ok' }}">
                            {{ number_format($variant->stock) }} عدد
                        </div>

                    </div>

                @empty

                    <div class="dashboard-empty">
                        تمام تنوع‌های فعال موجودی مناسبی دارند.
                    </div>

                @endforelse

            </div>

        </div>

    </div>

    {{-- مشتریان و مقالات --}}
    <div class="dashboard-section-grid">

        <div class="dashboard-card">

            <div class="dashboard-card-header">
                <h3 class="dashboard-card-title">👥 آخرین مشتریان</h3>
            </div>

            <div class="dashboard-list">

                @forelse($recentCustomers as $customer)

                    <div class="dashboard-list-item">

                        <div style="display:flex;align-items:center;gap:11px">

                            <div class="dashboard-customer-avatar">
                                {{ mb_substr($customer->name ?? 'م', 0, 1) }}
                            </div>

                            <div class="dashboard-list-main">
                                <strong>{{ $customer->name }}</strong>
                                <small>{{ $customer->mobile }}</small>
                            </div>

                        </div>

                        <div class="dashboard-list-value">
                            {{ $customer->created_at?->format('Y/m/d') }}
                        </div>

                    </div>

                @empty

                    <div class="dashboard-empty">
                        هنوز مشتری ثبت نشده است.
                    </div>

                @endforelse

            </div>

        </div>

        <div class="dashboard-card">

            <div class="dashboard-card-header">
                <h3 class="dashboard-card-title">✍️ آخرین مقالات</h3>
            </div>

            <div class="dashboard-list">

                @forelse($recentPosts as $post)

                    <div class="dashboard-list-item">

                        <div class="dashboard-list-main">
                            <strong>{{ $post->title }}</strong>

                            <small>
                                {{ $post->status === 'published' ? 'منتشر شده' : 'پیش‌نویس یا سایر وضعیت‌ها' }}
                                ·
                                {{ $post->created_at?->format('Y/m/d') }}
                            </small>
                        </div>

                        <div class="dashboard-list-value">
                            {{ number_format($post->views_count ?? 0) }}
                            <small>بازدید</small>
                        </div>

                    </div>

                @empty

                    <div class="dashboard-empty">
                        هنوز مقاله‌ای ثبت نشده است.
                    </div>

                @endforelse

            </div>

        </div>

    </div>

    {{-- دسترسی سریع --}}
    <div class="dashboard-card">

        <div class="dashboard-card-header">
            <h3 class="dashboard-card-title">⚡ دسترسی سریع</h3>
        </div>

        <div class="dashboard-quick-grid">

            <a href="{{ route('admin.products.index') }}" class="dashboard-quick">
                <div class="dashboard-quick-icon">📦</div>
                <div>
                    <strong>مدیریت محصولات</strong>
                    <small>افزودن و ویرایش محصولات</small>
                </div>
            </a>

            <a href="{{ route('admin.orders.index') }}" class="dashboard-quick">
                <div class="dashboard-quick-icon">🛍️</div>
                <div>
                    <strong>مدیریت سفارش‌ها</strong>
                    <small>بررسی سفارش‌های مشتریان</small>
                </div>
            </a>

        </div>

    </div>

</div>

@endsection
