
@extends('admin.layouts.app')

@section('title', 'جزئیات مشتری')
@section('header', 'جزئیات مشتری')

@section('content')

<div class="customer-detail-page">

    <div class="detail-top">
        <div>
            <h2>اطلاعات مشتری</h2>
            <p>مشاهده اطلاعات حساب و سوابق خرید مشتری</p>
        </div>

        <a href="{{ route('admin.customers.index') }}" class="back-btn">
            بازگشت به مشتریان
        </a>
    </div>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    <div class="detail-card">

        <div class="profile-header">
            <div class="profile-avatar">
                {{ mb_substr($customer->name ?: 'م', 0, 1) }}
            </div>

            <div class="profile-name">
                <h3>{{ $customer->name ?: 'بدون نام' }}</h3>
                <span>مشتری شماره {{ $customer->id }}</span>
            </div>

            @if($customer->status === 'active')
                <span class="status active">فعال</span>
            @else
                <span class="status inactive">غیرفعال</span>
            @endif
        </div>

        <div class="info-grid">
            <div class="info-item">
                <span>شماره موبایل</span>
                <strong dir="ltr">{{ $customer->mobile }}</strong>
            </div>

            <div class="info-item">
                <span>ایمیل</span>
                <strong>{{ $customer->email ?: 'ثبت نشده' }}</strong>
            </div>

            <div class="info-item">
                <span>تاریخ عضویت</span>
                <strong>
                    {{ $customer->created_at
                        ? \Morilog\Jalali\Jalalian::fromDateTime($customer->created_at)->format('Y/m/d')
                        : '—' }}
                </strong>
            </div>

            <div class="info-item">
                <span>تأیید شماره موبایل</span>
                <strong>
                    {{ $customer->mobile_verified_at ? 'تأیید شده' : 'تأیید نشده' }}
                </strong>
            </div>

            <div class="info-item">
                <span>آخرین ورود</span>
                <strong>
                    {{ $customer->last_login_at
                        ? \Morilog\Jalali\Jalalian::fromDateTime($customer->last_login_at)->format('Y/m/d H:i')
                        : 'هنوز وارد نشده' }}
                </strong>
            </div>

            <div class="info-item">
                <span>تعداد سفارش‌ها</span>
                <strong>{{ number_format($orders->total()) }}</strong>
            </div>
        </div>

        <div class="status-control">
            <div>
                <strong>وضعیت حساب مشتری</strong>
                <p>در صورت غیرفعال کردن، در مراحل بعدی ورود مشتری را نیز مسدود می‌کنیم.</p>
            </div>

            <form action="{{ route('admin.customers.status.update', $customer) }}" method="POST">
                @csrf
                @method('PATCH')

                <input
                    type="hidden"
                    name="status"
                    value="{{ $customer->status === 'active' ? 'inactive' : 'active' }}"
                >

                <button type="submit"
                        class="{{ $customer->status === 'active' ? 'deactivate-btn' : 'activate-btn' }}"
                        onclick="return confirm('از تغییر وضعیت این مشتری مطمئن هستید؟')">
                    {{ $customer->status === 'active' ? 'غیرفعال کردن حساب' : 'فعال کردن حساب' }}
                </button>
            </form>
        </div>

    </div>

{{-- مدیریت آدرس‌های مشتری --}}
<div class="addresses-card">

    <div class="section-heading">
        <div>
            <h3>آدرس‌های مشتری</h3>
            <p>مدیریت نشانی‌های ثبت‌شده برای ارسال سفارش‌ها</p>
        </div>

        <span class="orders-total">
            {{ $customer->addresses()->count() }} آدرس
        </span>
    </div>

    <div class="address-content">

        @forelse($customer->addresses as $address)

            <div class="address-item">

                <div class="address-item-top">
                    <div>
                        <strong>{{ $address->title ?: 'آدرس مشتری' }}</strong>

                        @if($address->is_default)
                            <span class="default-address">آدرس پیش‌فرض</span>
                        @endif
                    </div>

                    <span class="address-id">#{{ $address->id }}</span>
                </div>

                <div class="address-details">
                    <div>
                        <span>گیرنده</span>
                        <strong>{{ $address->recipient_name }}</strong>
                    </div>

                    <div>
                        <span>موبایل</span>
                        <strong dir="ltr">{{ $address->recipient_mobile }}</strong>
                    </div>

                    <div>
                        <span>استان و شهر</span>
                        <strong>{{ $address->province }}، {{ $address->city }}</strong>
                    </div>

                    <div>
                        <span>کد پستی</span>
                        <strong>{{ $address->postal_code ?: 'ثبت نشده' }}</strong>
                    </div>
                </div>

                <div class="address-full">
                    <span>نشانی کامل</span>
                    <p>{{ $address->address }}</p>
                </div>

                <details class="address-edit">
                    <summary>ویرایش آدرس</summary>

                    <form action="{{ route('admin.customers.addresses.update', [$customer, $address->id]) }}"
                          method="POST" class="address-form">
                        @csrf
                        @method('PUT')

                        <div class="address-form-grid">

                            <div class="form-group">
                                <label>عنوان آدرس</label>
                                <input type="text" name="title"
                                       value="{{ $address->title }}"
                                       placeholder="مثلاً منزل">
                            </div>

                            <div class="form-group">
                                <label>نام گیرنده *</label>
                                <input type="text" name="recipient_name"
                                       value="{{ $address->recipient_name }}" required>
                            </div>

                            <div class="form-group">
                                <label>موبایل گیرنده *</label>
                                <input type="text" name="recipient_mobile"
                                       value="{{ $address->recipient_mobile }}"
                                       dir="ltr" required>
                            </div>

                            <div class="form-group">
                                <label>استان *</label>
                                <input type="text" name="province"
                                       value="{{ $address->province }}" required>
                            </div>

                            <div class="form-group">
                                <label>شهر *</label>
                                <input type="text" name="city"
                                       value="{{ $address->city }}" required>
                            </div>

                            <div class="form-group">
                                <label>کد پستی</label>
                                <input type="text" name="postal_code"
                                       value="{{ $address->postal_code }}">
                            </div>

                            <div class="form-group full">
                                <label>نشانی کامل *</label>
                                <textarea name="address" rows="3" required>{{ $address->address }}</textarea>
                            </div>

                            <div class="form-group full">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="is_default" value="1"
                                           @checked($address->is_default)>
                                    آدرس پیش‌فرض مشتری باشد
                                </label>
                            </div>

                        </div>

                        <button type="submit" class="save-address-btn">
                            ذخیره تغییرات
                        </button>
                    </form>
                </details>

                <form action="{{ route('admin.customers.addresses.destroy', [$customer, $address->id]) }}"
                      method="POST" class="delete-address-form"
                      onsubmit="return confirm('از حذف این آدرس مطمئن هستید؟')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="delete-address-btn">
                        حذف آدرس
                    </button>
                </form>

            </div>

        @empty

            <div class="address-empty">
                هنوز آدرسی برای این مشتری ثبت نشده است.
            </div>

        @endforelse

        {{-- فرم افزودن آدرس --}}
        <details class="add-address-box">
            <summary>＋ افزودن آدرس جدید</summary>

            <form action="{{ route('admin.customers.addresses.store', $customer) }}"
                  method="POST" class="address-form">
                @csrf

                <div class="address-form-grid">

                    <div class="form-group">
                        <label>عنوان آدرس</label>
                        <input type="text" name="title" placeholder="مثلاً منزل">
                    </div>

                    <div class="form-group">
                        <label>نام گیرنده *</label>
                        <input type="text" name="recipient_name" required>
                    </div>

                    <div class="form-group">
                        <label>موبایل گیرنده *</label>
                        <input type="text" name="recipient_mobile"
                               placeholder="09123456789" dir="ltr" required>
                    </div>

                    <div class="form-group">
                        <label>استان *</label>
                        <input type="text" name="province" required>
                    </div>

                    <div class="form-group">
                        <label>شهر *</label>
                        <input type="text" name="city" required>
                    </div>

                    <div class="form-group">
                        <label>کد پستی</label>
                        <input type="text" name="postal_code">
                    </div>

                    <div class="form-group full">
                        <label>نشانی کامل *</label>
                        <textarea name="address" rows="3" required></textarea>
                    </div>

                    <div class="form-group full">
                        <label class="checkbox-label">
                            <input type="checkbox" name="is_default" value="1">
                            این آدرس، آدرس پیش‌فرض مشتری باشد
                        </label>
                    </div>

                </div>

                <button type="submit" class="save-address-btn">
                    ثبت آدرس
                </button>
            </form>
        </details>

    </div>
</div>

    <div class="orders-card">

        <div class="section-heading">
            <div>
                <h3>سفارش‌های مشتری</h3>
                <p>سوابق سفارش‌های ثبت‌شده توسط این مشتری</p>
            </div>

            <span class="orders-total">{{ number_format($orders->total()) }} سفارش</span>
        </div>

        <div class="orders-table-wrap">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>شماره سفارش</th>
                        <th>وضعیت سفارش</th>
                        <th>تاریخ ثبت</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>

                            <td>
                                <span class="order-status">
                                    {{ $order->status_label ?? $order->status }}
                                </span>
                            </td>

                            <td>
                                {{ $order->created_at
                                    ? \Morilog\Jalali\Jalalian::fromDateTime($order->created_at)->format('Y/m/d H:i')
                                    : '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-state">
                                هنوز سفارشی برای این مشتری ثبت نشده است.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="pagination-wrap">
                {{ $orders->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

@push('styles')
<style>
.customer-detail-page {display:flex;flex-direction:column;gap:20px;}

.detail-top {display:flex;align-items:center;justify-content:space-between;gap:15px;}
.detail-top h2 {font-size:17px;color:#233b62;margin:0 0 7px;}
.detail-top p {font-size:12px;color:#929baa;margin:0;}

.back-btn {
    background:#eef2f8;color:#233b62;text-decoration:none;
    padding:10px 14px;border-radius:8px;font-size:11px;
}

.detail-card,.orders-card {
    background:#fff;border:1px solid #e9edf3;border-radius:13px;overflow:hidden;
}

.profile-header {
    display:flex;align-items:center;gap:13px;
    padding:22px;border-bottom:1px solid #edf0f4;
}

.profile-avatar {
    width:52px;height:52px;border-radius:13px;
    display:flex;align-items:center;justify-content:center;
    background:#eef2f8;color:#233b62;font-size:20px;font-weight:700;
}

.profile-name {flex:1;}
.profile-name h3 {font-size:14px;color:#34445d;margin:0 0 6px;}
.profile-name span {font-size:10px;color:#929baa;}

.status {
    padding:6px 11px;border-radius:20px;font-size:10px;
}
.status.active {background:#eaf8f0;color:#26965a;}
.status.inactive {background:#fff0ee;color:#d9534f;}

.info-grid {
    display:grid;grid-template-columns:repeat(3,minmax(0,1fr));
    gap:0;
}

.info-item {padding:19px 22px;border-bottom:1px solid #f0f2f5;}
.info-item span {display:block;color:#929baa;font-size:10px;margin-bottom:8px;}
.info-item strong {font-size:12px;color:#34445d;}

.status-control {
    display:flex;justify-content:space-between;align-items:center;
    gap:15px;padding:20px 22px;background:#fafbfd;
}

.status-control strong {font-size:12px;color:#34445d;}
.status-control p {font-size:10px;color:#929baa;margin:6px 0 0;}

.status-control form {margin:0;}

.activate-btn,.deactivate-btn {
    border:0;border-radius:8px;padding:10px 14px;
    font-family:inherit;font-size:10px;cursor:pointer;
}

.activate-btn {background:#eaf8f0;color:#26965a;}
.deactivate-btn {background:#fff0ee;color:#d9534f;}

.section-heading {
    display:flex;align-items:center;justify-content:space-between;
    padding:19px;border-bottom:1px solid #edf0f4;
}

.section-heading h3 {font-size:14px;color:#233b62;margin:0 0 6px;}
.section-heading p {font-size:10px;color:#929baa;margin:0;}

.orders-total {
    background:#eef2f8;color:#53647f;
    padding:6px 10px;border-radius:20px;font-size:10px;
}

.orders-table-wrap {overflow-x:auto;}
.orders-table {width:100%;border-collapse:collapse;min-width:500px;}

.orders-table th {
    background:#fafbfd;color:#929baa;font-size:11px;
    text-align:right;padding:14px 18px;
}

.orders-table td {
    padding:14px 18px;border-top:1px solid #f0f2f5;
    color:#526077;font-size:11px;
}

.order-status {
    background:#eef2f8;color:#53647f;
    padding:5px 9px;border-radius:20px;font-size:10px;
}

.empty-state {text-align:center!important;padding:35px!important;color:#929baa!important;}

.pagination-wrap {padding:17px;border-top:1px solid #edf0f4;}

.alert {padding:12px 15px;border-radius:9px;font-size:12px;}
.alert.success {background:#eaf8f0;color:#21834d;}

@media(max-width:700px) {
    .detail-top {align-items:flex-start;flex-direction:column;}
    .info-grid {grid-template-columns:1fr 1fr;}
    .status-control {align-items:flex-start;flex-direction:column;}
}


.addresses-card {
    background:#fff;
    border:1px solid #e9edf3;
    border-radius:13px;
    overflow:hidden;
}

.address-content {
    padding:18px;
    display:flex;
    flex-direction:column;
    gap:14px;
}

.address-item {
    border:1px solid #e9edf3;
    border-radius:11px;
    padding:17px;
    background:#fff;
}

.address-item-top {
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:17px;
}

.address-item-top strong {
    color:#34445d;
    font-size:12px;
}

.default-address {
    display:inline-block;
    margin-right:8px;
    background:#eaf8f0;
    color:#26965a;
    padding:5px 8px;
    border-radius:20px;
    font-size:9px;
}

.address-id {
    color:#929baa;
    font-size:10px;
}

.address-details {
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:15px;
}

.address-details span,.address-full span {
    display:block;
    color:#929baa;
    font-size:10px;
    margin-bottom:7px;
}

.address-details strong {
    color:#34445d;
    font-size:11px;
}

.address-full {
    margin-top:17px;
    padding:13px;
    background:#fafbfd;
    border-radius:8px;
}

.address-full p {
    margin:0;
    color:#526077;
    font-size:11px;
    line-height:2;
    white-space:normal;
}

.address-edit,.add-address-box {
    margin-top:15px;
    border-top:1px solid #edf0f4;
    padding-top:14px;
}

.address-edit summary,.add-address-box summary {
    cursor:pointer;
    color:#233b62;
    font-size:11px;
    font-weight:600;
    list-style:none;
}

.address-edit summary::-webkit-details-marker,
.add-address-box summary::-webkit-details-marker {
    display:none;
}

.address-form {margin-top:17px;}

.address-form-grid {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:13px;
}

.form-group {
    display:flex;
    flex-direction:column;
    gap:7px;
}

.form-group.full {grid-column:1/-1;}

.form-group label {
    color:#526077;
    font-size:10px;
}

.form-group input,.form-group textarea {
    width:100%;
    box-sizing:border-box;
    border:1px solid #e1e6ed;
    border-radius:8px;
    padding:10px;
    font-family:inherit;
    font-size:11px;
    outline:none;
    color:#34445d;
}

.form-group input:focus,.form-group textarea:focus {
    border-color:#233b62;
}

.form-group textarea {
    resize:vertical;
    line-height:2;
}

.checkbox-label {
    display:flex!important;
    align-items:center;
    gap:8px;
    cursor:pointer;
}

.checkbox-label input {width:auto;}

.save-address-btn {
    margin-top:15px;
    border:0;
    border-radius:8px;
    padding:10px 17px;
    background:#233b62;
    color:#fff;
    font-family:inherit;
    font-size:11px;
    cursor:pointer;
}

.delete-address-form {margin-top:12px;}

.delete-address-btn {
    border:0;
    border-radius:7px;
    padding:7px 11px;
    background:#fff0ee;
    color:#d9534f;
    font-family:inherit;
    font-size:10px;
    cursor:pointer;
}

.address-empty {
    padding:30px;
    text-align:center;
    color:#929baa;
    font-size:11px;
    background:#fafbfd;
    border-radius:9px;
}

.add-address-box {
    padding:17px;
    border:1px dashed #dce2eb;
    border-radius:10px;
}

.add-address-box[open] {
    border-style:solid;
    border-color:#cbd5e3;
}

@media(max-width:700px) {
    .address-details {
        grid-template-columns:repeat(2,minmax(0,1fr));
    }

    .address-form-grid {
        grid-template-columns:1fr;
    }

    .form-group.full {
        grid-column:auto;
    }
}

</style>
@endpush
