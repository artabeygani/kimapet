
@extends('admin.layouts.app')

@section('title', 'مدیریت مشتریان')
@section('header', 'مدیریت مشتریان')

@section('content')

<div class="customers-page">

    <div class="page-top">
        <div>
            <h2>مشتریان فروشگاه</h2>
            <p>اطلاعات مشتریان و سوابق خرید آن‌ها را مدیریت کنید.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    <div class="customer-stats">
        <div class="stat-card">
            <div class="stat-icon navy">♙</div>
            <div>
                <span>کل مشتریان</span>
                <strong>{{ number_format($totalCustomers) }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">✓</div>
            <div>
                <span>مشتریان فعال</span>
                <strong>{{ number_format($activeCustomers) }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">◷</div>
            <div>
                <span>مشتریان غیرفعال</span>
                <strong>{{ number_format($inactiveCustomers) }}</strong>
            </div>
        </div>
    </div>

    <div class="customers-card">

        <div class="filter-area">
            <form action="{{ route('admin.customers.index') }}" method="GET" class="filter-form">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="جستجوی نام، شماره موبایل یا ایمیل..."
                    class="search-input"
                >

                <select name="status">
                    <option value="">همه مشتریان</option>
                    <option value="active" @selected(request('status') === 'active')>فعال</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>غیرفعال</option>
                </select>

                <button type="submit" class="filter-btn">جستجو</button>

                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.customers.index') }}" class="clear-filter">پاک کردن</a>
                @endif

            </form>
        </div>

        <div class="customers-table-wrap">
            <table class="customers-table">

                <thead>
                    <tr>
                        <th>مشتری</th>
                        <th>شماره موبایل</th>
                        <th>ایمیل</th>
                        <th>تعداد سفارش</th>
                        <th>وضعیت</th>
                        <th>تاریخ عضویت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td>
                                <div class="customer-info">
                                    <div class="customer-avatar">
                                        {{ mb_substr($customer->name ?: 'م', 0, 1) }}
                                    </div>

                                    <div>
                                        <strong>{{ $customer->name ?: 'بدون نام' }}</strong>
                                        <small>مشتری #{{ $customer->id }}</small>
                                    </div>
                                </div>
                            </td>

                            <td dir="ltr" class="mobile-cell">
                                {{ $customer->mobile }}
                            </td>

                            <td>{{ $customer->email ?: '—' }}</td>

                            <td>
                                <span class="orders-count">
                                    {{ number_format($customer->orders_count) }}
                                </span>
                            </td>

                            <td>
                                @if($customer->status === 'active')
                                    <span class="status active">فعال</span>
                                @else
                                    <span class="status inactive">غیرفعال</span>
                                @endif
                            </td>

                            <td>
                                {{ $customer->created_at
                                    ? \Morilog\Jalali\Jalalian::fromDateTime($customer->created_at)->format('Y/m/d')
                                    : '—' }}
                            </td>

                            <td>
                                <a href="{{ route('admin.customers.show', $customer) }}"
                                   class="view-action">
                                    مشاهده جزئیات
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                <div>♙</div>
                                <strong>مشتری‌ای پیدا نشد.</strong>
                                <p>با تغییر فیلترها یا عبارت جستجو دوباره تلاش کنید.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        @if($customers->hasPages())
            <div class="pagination-wrap">
                {{ $customers->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

@push('styles')
<style>
.customers-page {display:flex;flex-direction:column;gap:20px;}

.page-top {display:flex;justify-content:space-between;align-items:center;gap:15px;}
.page-top h2 {font-size:17px;color:#233b62;margin:0 0 7px;}
.page-top p {font-size:12px;color:#929baa;margin:0;}

.customer-stats {display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:15px;}

.stat-card {
    display:flex;align-items:center;gap:14px;padding:18px;
    background:#fff;border:1px solid #e9edf3;border-radius:12px;
}

.stat-icon {
    width:42px;height:42px;border-radius:10px;
    display:flex;align-items:center;justify-content:center;font-size:20px;
}

.stat-icon.navy {background:#eef2f8;color:#233b62;}
.stat-icon.green {background:#eaf8f0;color:#26965a;}
.stat-icon.orange {background:#fff2eb;color:#f05a28;}

.stat-card span {display:block;color:#929baa;font-size:11px;margin-bottom:6px;}
.stat-card strong {font-size:20px;color:#233b62;}

.customers-card {
    background:#fff;border:1px solid #e9edf3;
    border-radius:13px;overflow:hidden;
}

.filter-area {padding:17px 19px;border-bottom:1px solid #edf0f4;}
.filter-form {display:flex;gap:9px;flex-wrap:wrap;}

.filter-form input,.filter-form select {
    height:40px;border:1px solid #e1e6ed;border-radius:8px;
    padding:0 11px;font-family:inherit;font-size:11px;
    color:#526077;background:#fff;outline:none;
}

.search-input {flex:1;min-width:200px;}
.filter-form select {min-width:140px;}

.filter-btn {
    height:40px;padding:0 17px;background:#233b62;color:#fff;
    border:0;border-radius:8px;font-family:inherit;font-size:11px;cursor:pointer;
}

.clear-filter {align-self:center;color:#929baa;font-size:11px;text-decoration:none;}

.customers-table-wrap {overflow-x:auto;}

.customers-table {width:100%;border-collapse:collapse;min-width:950px;}

.customers-table th {
    background:#fafbfd;color:#929baa;font-size:11px;font-weight:600;
    text-align:right;padding:15px 17px;white-space:nowrap;
}

.customers-table td {
    padding:13px 17px;border-top:1px solid #f0f2f5;
    color:#526077;font-size:11px;white-space:nowrap;
}

.customer-info {display:flex;align-items:center;gap:10px;min-width:180px;}

.customer-avatar {
    width:40px;height:40px;border-radius:10px;
    display:flex;align-items:center;justify-content:center;
    background:#eef2f8;color:#233b62;font-size:15px;font-weight:700;
}

.customer-info strong {display:block;color:#34445d;font-size:11px;margin-bottom:5px;}
.customer-info small {display:block;color:#9aa3b1;font-size:9px;}

.mobile-cell {font-family:Arial,sans-serif;font-size:11px!important;}

.orders-count {
    display:inline-block;background:#f0f3f8;color:#53647f;
    padding:5px 9px;border-radius:20px;
}

.status {
    display:inline-block;padding:5px 9px;border-radius:20px;font-size:10px;
}

.status.active {background:#eaf8f0;color:#26965a;}
.status.inactive {background:#fff0ee;color:#d9534f;}

.view-action {
    display:inline-block;background:#eef2f8;color:#233b62;
    padding:7px 11px;border-radius:7px;text-decoration:none;
    font-size:10px;
}

.view-action:hover {background:#e2e9f3;}

.empty-state {
    text-align:center!important;padding:55px 15px!important;
    white-space:normal!important;
}

.empty-state div {font-size:35px;color:#c2cad5;margin-bottom:10px;}
.empty-state strong {display:block;color:#34445d;font-size:14px;}
.empty-state p {font-size:11px;color:#929baa;margin:8px 0 0;}

.pagination-wrap {padding:17px;border-top:1px solid #edf0f4;}

.alert {padding:12px 15px;border-radius:9px;font-size:12px;}
.alert.success {background:#eaf8f0;color:#21834d;}

@media(max-width:700px) {
    .customer-stats {grid-template-columns:1fr;}
    .filter-form {flex-direction:column;}
    .filter-form input,.filter-form select,.filter-btn {width:100%;}
}
</style>
@endpush
