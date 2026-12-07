
@extends('admin.layouts.app')

@section('title', 'جزئیات سفارش')
@section('page-title', 'جزئیات سفارش')

@section('content')

<style>
    .order-detail {
        direction: rtl;
        max-width: 1150px;
        margin: auto;
    }

    .od-card {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 18px;
    }

    .od-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }

    .od-title {
        color: #233b62;
        font-size: 18px;
        font-weight: 800;
    }

    .od-heading {
        color: #233b62;
        font-size: 14px;
        font-weight: 700;
        padding-bottom: 13px;
        border-bottom: 1px solid #edf0f4;
        margin: 0 0 17px;
    }

    .od-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .od-info label {
        display: block;
        color: #94a3b8;
        font-size: 11px;
        margin-bottom: 6px;
    }

    .od-info strong {
        display: block;
        color: #34445c;
        font-size: 13px;
        overflow-wrap: anywhere;
    }

    .od-table-wrap {
        overflow-x: auto;
    }

    .od-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
    }

    .od-table th {
        background: #f7f9fc;
        color: #64748b;
        padding: 13px;
        text-align: right;
        font-size: 12px;
    }

    .od-table td {
        padding: 14px 13px;
        border-bottom: 1px solid #edf0f4;
        font-size: 13px;
        color: #34445c;
    }

    .od-table tr:last-child td {
        border-bottom: 0;
    }

    .od-summary {
        max-width: 420px;
        margin-right: auto;
        margin-top: 20px;
        background: #f7f9fc;
        padding: 16px;
        border-radius: 10px;
    }

    .od-summary-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 8px 0;
        font-size: 13px;
        color: #64748b;
    }

    .od-summary-row.total {
        border-top: 1px solid #dfe5ed;
        margin-top: 8px;
        padding-top: 15px;
        color: #233b62;
        font-weight: 800;
        font-size: 17px;
    }

    .od-status-form {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .od-status-form select,
    .od-status-form input {
        min-height: 42px;
        border: 1px solid #dfe5ed;
        border-radius: 9px;
        padding: 9px 12px;
        font-family: inherit;
        font-size: 12px;
        background: #fff;
    }

    .od-status-form select {
        min-width: 180px;
    }

    .od-status-form input {
        flex: 1;
        min-width: 180px;
    }

    .od-btn {
        border: 0;
        border-radius: 9px;
        padding: 10px 15px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .od-primary {
        background: #233b62;
        color: #fff;
    }

    .od-light {
        background: #f1f4f8;
        color: #34445c;
    }

    .od-badge {
        display: inline-block;
        border-radius: 20px;
        padding: 5px 10px;
        font-size: 11px;
        font-weight: 600;
    }

    .od-history {
        border-right: 2px solid #dfe5ed;
        margin-right: 8px;
        padding-right: 20px;
    }

    .od-history-item {
        position: relative;
        margin-bottom: 20px;
    }

    .od-history-item::before {
        content: '';
        position: absolute;
        right: -27px;
        top: 4px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #f05a28;
        border: 3px solid #fff;
        box-shadow: 0 0 0 1px #f05a28;
    }

    .od-history-item strong {
        color: #233b62;
        font-size: 13px;
    }

    .od-history-item small {
        display: block;
        color: #94a3b8;
        font-size: 11px;
        margin-top: 5px;
    }

    @media(max-width:700px) {
        .od-card { padding: 14px; }
        .od-grid { grid-template-columns: 1fr 1fr; }
        .od-status-form { flex-direction: column; }
        .od-status-form > * { width: 100%; }
    }
</style>

<div class="order-detail">

    <div style="margin-bottom:18px;">
        <a href="{{ route('admin.orders.index') }}"
           style="font-size:13px;color:#64748b;text-decoration:none;">
            ← بازگشت به سفارش‌ها
        </a>
    </div>

    @if(session('success'))
        <div style="background:#eaf8f0;color:#167346;padding:13px 16px;border-radius:9px;margin-bottom:18px;font-size:13px;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background:#fff0ee;color:#c0392b;padding:13px 16px;border-radius:9px;margin-bottom:18px;font-size:13px;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="od-card">
        <div class="od-header">
            <div>
                <div class="od-title">
                    سفارش {{ $order->order_number }}
                </div>

                <div style="font-size:12px;color:#94a3b8;margin-top:6px;">
                    ثبت شده در {{ $order->created_at->format('Y/m/d - H:i') }}
                </div>
            </div>

            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <span class="od-badge" style="background:#eaf2ff;color:#2862ae;">
                    {{ $order->status_label }}
                </span>

                <span class="od-badge"
                      style="background:{{ $order->payment_status === 'paid' ? '#e8f7ef' : '#fff5df' }};
                             color:{{ $order->payment_status === 'paid' ? '#16834c' : '#a66b00' }};">
                    {{ $order->payment_status_label }}
                </span>
            </div>
        </div>

        <div class="od-grid">
            <div class="od-info">
                <label>شماره سفارش</label>
                <strong>{{ $order->order_number }}</strong>
            </div>

            <div class="od-info">
                <label>منبع سفارش</label>
                <strong>{{ $order->source === 'admin' ? 'ثبت توسط مدیر' : 'ثبت آنلاین' }}</strong>
            </div>

            <div class="od-info">
                <label>روش پرداخت</label>
                <strong>
                    @php
                        $methods = [
                            'online' => 'پرداخت آنلاین',
                            'cash' => 'نقدی',
                            'card_to_card' => 'کارت به کارت',
                            'bank_transfer' => 'واریز بانکی',
                            'cod' => 'پرداخت در محل',
                        ];
                    @endphp

                    {{ $methods[$order->payment_method] ?? 'ثبت نشده' }}
                </strong>
            </div>
        </div>
    </div>

    <div class="od-card">
        <h3 class="od-heading">اطلاعات مشتری</h3>

        <div class="od-grid">
            <div class="od-info">
                <label>نام مشتری</label>
                <strong>{{ $order->customer_name }}</strong>
            </div>

            <div class="od-info">
                <label>موبایل مشتری</label>
                <strong dir="ltr">{{ $order->customer_mobile }}</strong>
            </div>

            <div class="od-info">
                <label>ایمیل</label>
                <strong>{{ $order->customer_email ?: '—' }}</strong>
            </div>
        </div>
    </div>

    <div class="od-card">
        <h3 class="od-heading">اطلاعات ارسال</h3>

        <div class="od-grid">
            <div class="od-info">
                <label>نام گیرنده</label>
                <strong>{{ $order->recipient_name ?: $order->customer_name }}</strong>
            </div>

            <div class="od-info">
                <label>موبایل گیرنده</label>
                <strong dir="ltr">{{ $order->recipient_mobile ?: $order->customer_mobile }}</strong>
            </div>

            <div class="od-info">
                <label>استان و شهر</label>
                <strong>{{ $order->province ?: '—' }} / {{ $order->city ?: '—' }}</strong>
            </div>

            <div class="od-info">
                <label>کد پستی</label>
                <strong>{{ $order->postal_code ?: '—' }}</strong>
            </div>

            <div class="od-info" style="grid-column:1/-1;">
                <label>آدرس</label>
                <strong>{{ $order->shipping_address ?: 'آدرسی ثبت نشده است.' }}</strong>
            </div>
        </div>
    </div>

    <div class="od-card">
        <h3 class="od-heading">محصولات سفارش</h3>

        <div class="od-table-wrap">
            <table class="od-table">
                <thead>
                    <tr>
                        <th>محصول</th>
                        <th>کد کالا</th>
                        <th>قیمت واحد</th>
                        <th>تعداد</th>
                        <th>جمع</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->product_name }}</strong>

                                @if($item->variant_name)
                                    <small style="display:block;color:#94a3b8;margin-top:5px;">
                                        {{ $item->variant_name }}
                                    </small>
                                @endif
                            </td>

                            <td>{{ $item->sku ?: '—' }}</td>

                            <td style="white-space:nowrap;">
                                {{ number_format($item->unit_price) }} تومان
                            </td>

                            <td>{{ $item->quantity }}</td>

                            <td style="font-weight:700;white-space:nowrap;">
                                {{ number_format($item->total) }} تومان
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="od-summary">
            <div class="od-summary-row">
                <span>جمع محصولات</span>
                <strong>{{ number_format($order->subtotal) }} تومان</strong>
            </div>

            <div class="od-summary-row">
                <span>تخفیف</span>
                <strong>{{ number_format($order->discount_amount) }} تومان</strong>
            </div>

            <div class="od-summary-row">
                <span>هزینه ارسال</span>
                <strong>{{ number_format($order->shipping_amount) }} تومان</strong>
            </div>

            <div class="od-summary-row total">
                <span>مبلغ نهایی</span>
                <strong>{{ number_format($order->total_amount) }} تومان</strong>
            </div>
        </div>
    </div>

    <div class="od-card">
        <h3 class="od-heading">مدیریت وضعیت سفارش</h3>

        <form action="{{ route('admin.orders.status.update', $order) }}"
              method="POST"
              class="od-status-form">

            @csrf
            @method('PATCH')

            <select name="status" required>
                <option value="pending" @selected($order->status === 'pending')>در انتظار بررسی</option>
                <option value="processing" @selected($order->status === 'processing')>در حال پردازش</option>
                <option value="shipped" @selected($order->status === 'shipped')>ارسال شده</option>
                <option value="completed" @selected($order->status === 'completed')>تکمیل شده</option>
                <option value="cancelled" @selected($order->status === 'cancelled')>لغو شده</option>
            </select>

            <input type="text" name="note" placeholder="توضیح تغییر وضعیت (اختیاری)">

            <button type="submit" class="od-btn od-primary"
                    onclick="return confirm('از تغییر وضعیت سفارش مطمئن هستید؟')">
                ذخیره وضعیت
            </button>
        </form>
    </div>

    <div class="od-card">
        <h3 class="od-heading">پرداخت‌های سفارش</h3>

        @forelse($order->payments as $payment)
            <div style="padding:13px 0;border-bottom:1px solid #edf0f4;">
                <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;">
                    <strong style="font-size:13px;color:#233b62;">
                        {{ $payment->payment_number }}
                    </strong>

                    <span style="font-size:12px;color:#64748b;">
                        {{ $payment->status_label }}
                    </span>
                </div>

                <div style="font-size:12px;color:#64748b;margin-top:8px;">
                    روش: {{ $payment->method_label }}
                    | مبلغ: {{ number_format($payment->amount) }} تومان
                </div>

                @if($payment->transaction_id)
                    <div style="font-size:11px;color:#94a3b8;margin-top:5px;">
                        شناسه تراکنش: {{ $payment->transaction_id }}
                    </div>
                @endif

                @if($payment->paid_at)
                    <div style="font-size:11px;color:#94a3b8;margin-top:5px;">
                        تاریخ پرداخت: {{ $payment->paid_at->format('Y/m/d H:i') }}
                    </div>
                @endif
            </div>
        @empty
            <p style="font-size:13px;color:#94a3b8;">
                هنوز پرداختی برای این سفارش ثبت نشده است.
            </p>
        @endforelse
    </div>

    <div class="od-card">
        <h3 class="od-heading">تاریخچه سفارش</h3>

        @forelse($order->statusHistories as $history)
            <div class="od-history">
                <div class="od-history-item">
                    <strong>{{ $history->to_status_label }}</strong>

                    <small>
                        {{ $history->created_at->format('Y/m/d - H:i') }}
                    </small>

                    @if($history->note)
                        <p style="font-size:12px;color:#64748b;margin:7px 0 0;">
                            {{ $history->note }}
                        </p>
                    @endif
                </div>
            </div>
        @empty
            <p style="font-size:12px;color:#94a3b8;">
                تاریخچه‌ای ثبت نشده است.
            </p>
        @endforelse
    </div>

    @if($order->customer_note || $order->admin_note)
        <div class="od-card">
            <h3 class="od-heading">یادداشت‌ها</h3>

            @if($order->customer_note)
                <div style="margin-bottom:15px;">
                    <label style="display:block;color:#94a3b8;font-size:11px;margin-bottom:6px;">
                        یادداشت مشتری
                    </label>
                    <p style="font-size:13px;color:#34445c;margin:0;">
                        {{ $order->customer_note }}
                    </p>
                </div>
            @endif

            @if($order->admin_note)
                <div>
                    <label style="display:block;color:#94a3b8;font-size:11px;margin-bottom:6px;">
                        یادداشت مدیر
                    </label>
                    <p style="font-size:13px;color:#34445c;margin:0;">
                        {{ $order->admin_note }}
                    </p>
                </div>
            @endif
        </div>
    @endif

</div>

@endsection
