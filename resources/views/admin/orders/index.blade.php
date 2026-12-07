
@extends('admin.layouts.app')

@section('title', 'سفارش‌ها')
@section('page-title', 'مدیریت سفارش‌ها')

@section('content')

<style>
    .orders-page {
        direction: rtl;
    }

    .orders-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .orders-card {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 14px;
        padding: 20px;
    }

    .orders-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        border: 0;
        border-radius: 9px;
        padding: 10px 15px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
    }

    .orders-btn-primary {
        background: #233b62;
        color: #fff;
    }

    .orders-btn-light {
        background: #f1f4f8;
        color: #34445c;
    }

    .orders-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }

    .orders-filters input,
    .orders-filters select {
        min-height: 42px;
        padding: 8px 12px;
        border: 1px solid #dfe5ed;
        border-radius: 9px;
        background: #fff;
        font-family: inherit;
        font-size: 13px;
    }

    .orders-filters input {
        flex: 1;
        min-width: 220px;
    }

    .orders-table-wrap {
        overflow-x: auto;
    }

    .orders-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .orders-table th {
        background: #f7f9fc;
        color: #64748b;
        padding: 14px 12px;
        text-align: right;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .orders-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #edf0f4;
        font-size: 13px;
        color: #34445c;
        vertical-align: middle;
    }

    .orders-table tr:last-child td {
        border-bottom: 0;
    }

    .order-number {
        color: #233b62;
        font-weight: 700;
    }

    .order-subtext {
        display: block;
        color: #94a3b8;
        font-size: 11px;
        margin-top: 5px;
    }

    .order-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-pending { background: #fff5df; color: #a66b00; }
    .status-processing { background: #eaf2ff; color: #2862ae; }
    .status-shipped { background: #f1eaff; color: #7543aa; }
    .status-completed { background: #e8f7ef; color: #16834c; }
    .status-cancelled { background: #fff0ee; color: #d94a3a; }

    .payment-paid { background: #e8f7ef; color: #16834c; }
    .payment-unpaid { background: #fff5df; color: #a66b00; }
    .payment-pending { background: #eaf2ff; color: #2862ae; }
    .payment-failed { background: #fff0ee; color: #d94a3a; }
    .payment-refunded { background: #f1eaff; color: #7543aa; }

    .order-empty {
        text-align: center;
        padding: 45px 15px;
        color: #94a3b8;
    }

    .orders-pagination {
        margin-top: 20px;
    }

    .orders-alert {
        padding: 12px 15px;
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    @media(max-width:600px) {
        .orders-card { padding: 12px; }
        .orders-toolbar { align-items: stretch; }
        .orders-toolbar .orders-btn { width: 100%; }
    }
</style>

<div class="orders-page">

    @if(session('success'))
        <div class="orders-alert" style="background:#eaf8f0;color:#167346;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="orders-alert" style="background:#fff0ee;color:#c0392b;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="orders-toolbar">
        <div>
            <h3 style="margin:0 0 6px;font-size:18px;color:#233b62;">
                سفارش‌ها
            </h3>
            <p style="margin:0;color:#94a3b8;font-size:12px;">
                مشاهده و مدیریت سفارش‌های فروشگاه
            </p>
        </div>

        <a href="{{ route('admin.orders.create') }}"
           class="orders-btn orders-btn-primary">
            + ثبت سفارش جدید
        </a>
    </div>

    <div class="orders-card">

        <form method="GET"
              action="{{ route('admin.orders.index') }}"
              class="orders-filters">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="شماره سفارش، نام مشتری یا موبایل..."
            >

            <select name="status">
                <option value="">همه وضعیت‌های سفارش</option>
                <option value="pending" @selected(request('status') === 'pending')>در انتظار بررسی</option>
                <option value="processing" @selected(request('status') === 'processing')>در حال پردازش</option>
                <option value="shipped" @selected(request('status') === 'shipped')>ارسال شده</option>
                <option value="completed" @selected(request('status') === 'completed')>تکمیل شده</option>
                <option value="cancelled" @selected(request('status') === 'cancelled')>لغو شده</option>
            </select>

            <select name="payment_status">
                <option value="">همه وضعیت‌های پرداخت</option>
                <option value="unpaid" @selected(request('payment_status') === 'unpaid')>پرداخت نشده</option>
                <option value="pending" @selected(request('payment_status') === 'pending')>در انتظار پرداخت</option>
                <option value="paid" @selected(request('payment_status') === 'paid')>پرداخت شده</option>
                <option value="failed" @selected(request('payment_status') === 'failed')>ناموفق</option>
                <option value="refunded" @selected(request('payment_status') === 'refunded')>مسترد شده</option>
            </select>

            <button type="submit" class="orders-btn orders-btn-light">
                اعمال فیلتر
            </button>

            @if(request()->hasAny(['search', 'status', 'payment_status']))
                <a href="{{ route('admin.orders.index') }}"
                   class="orders-btn orders-btn-light">
                    پاک کردن
                </a>
            @endif
        </form>

        <div class="orders-table-wrap">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>شماره سفارش</th>
                        <th>مشتری</th>
                        <th>تاریخ ثبت</th>
                        <th>مبلغ نهایی</th>
                        <th>وضعیت سفارش</th>
                        <th>وضعیت پرداخت</th>
                        <th>جزئیات</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>
                                <span class="order-number">
                                    {{ $order->order_number }}
                                </span>
                                <span class="order-subtext">
                                    {{ $order->items->count() }} قلم محصول
                                </span>
                            </td>

                            <td>
                                <strong>{{ $order->customer_name }}</strong>
                                <span class="order-subtext" dir="ltr" style="text-align:right;">
                                    {{ $order->customer_mobile }}
                                </span>
                            </td>

                            <td>
                                {{ $order->created_at->format('Y/m/d') }}
                                <span class="order-subtext">
                                    {{ $order->created_at->format('H:i') }}
                                </span>
                            </td>

                            <td style="font-weight:700;color:#233b62;white-space:nowrap;">
                                {{ number_format($order->total_amount) }}
                                <small>تومان</small>
                            </td>

                            <td>
                                @php
                                    $statusClasses = [
                                        'pending' => 'status-pending',
                                        'processing' => 'status-processing',
                                        'shipped' => 'status-shipped',
                                        'completed' => 'status-completed',
                                        'cancelled' => 'status-cancelled',
                                    ];
                                @endphp

                                <span class="order-badge {{ $statusClasses[$order->status] ?? '' }}">
                                    {{ $order->status_label }}
                                </span>
                            </td>

                            <td>
                                @php
                                    $paymentClasses = [
                                        'paid' => 'payment-paid',
                                        'unpaid' => 'payment-unpaid',
                                        'pending' => 'payment-pending',
                                        'failed' => 'payment-failed',
                                        'refunded' => 'payment-refunded',
                                    ];
                                @endphp

                                <span class="order-badge {{ $paymentClasses[$order->payment_status] ?? '' }}">
                                    {{ $order->payment_status_label }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="orders-btn orders-btn-light">
                                    مشاهده سفارش
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="order-empty">
                                    <div style="font-size:35px;margin-bottom:10px;">🛍️</div>
                                    <strong>هنوز سفارشی ثبت نشده است.</strong>
                                    <p style="font-size:12px;">
                                        برای شروع، اولین سفارش را ثبت کن.
                                    </p>
                                    <a href="{{ route('admin.orders.create') }}"
                                       class="orders-btn orders-btn-primary"
                                       style="margin-top:10px;">
                                        ثبت سفارش جدید
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="orders-pagination">
            {{ $orders->links() }}
        </div>

    </div>
</div>

@endsection
