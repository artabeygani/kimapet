
@extends('admin.layouts.app')

@section('title', 'مدیریت تخفیف‌ها')
@section('header', 'کدهای تخفیف')

@section('content')

@push('styles')
<style>
.discount-page { direction: rtl; }
.page-top {
    display:flex; justify-content:space-between; align-items:center;
    gap:15px; margin-bottom:22px; flex-wrap:wrap;
}
.page-description { color:#8290a5; font-size:13px; margin-top:6px; }
.btn-primary {
    display:inline-flex; align-items:center; justify-content:center;
    gap:8px; padding:11px 18px; border-radius:10px;
    background:#f05a28; color:#fff; text-decoration:none;
    font-size:13px; font-weight:700; border:0; cursor:pointer;
}
.btn-primary:hover { background:#df4d20; color:#fff; }
.discount-stats {
    display:grid; grid-template-columns:repeat(3,1fr);
    gap:15px; margin-bottom:22px;
}
.stat-card {
    background:#fff; border:1px solid #edf0f5; border-radius:14px;
    padding:19px; display:flex; align-items:center; gap:14px;
}
.stat-icon {
    width:45px; height:45px; border-radius:12px;
    display:flex; align-items:center; justify-content:center;
    background:#fff2ec; color:#f05a28; font-size:21px;
}
.stat-card strong { display:block; font-size:22px; color:#233b62; }
.stat-card span { color:#8491a5; font-size:12px; }
.discount-card {
    background:#fff; border:1px solid #edf0f5;
    border-radius:14px; overflow:hidden;
}
.filter-form {
    padding:17px; display:flex; gap:10px;
    flex-wrap:wrap; border-bottom:1px solid #edf0f5;
}
.filter-form input, .filter-form select {
    height:42px; border:1px solid #e5e9f0;
    border-radius:9px; padding:0 12px;
    font-family:inherit; font-size:12px; outline:none;
    background:#fff; color:#233b62;
}
.filter-form input { flex:1; min-width:180px; }
.filter-form select { min-width:140px; }
.filter-form input:focus, .filter-form select:focus {
    border-color:#f05a28;
}
.btn-filter {
    border:0; border-radius:9px; padding:0 18px;
    background:#233b62; color:#fff; cursor:pointer;
    font-family:inherit; font-size:12px;
}
.btn-reset {
    display:flex; align-items:center; padding:0 14px;
    border:1px solid #e5e9f0; border-radius:9px;
    color:#66758c; text-decoration:none; font-size:12px;
}
.discount-table { width:100%; border-collapse:collapse; }
.discount-table th {
    background:#f8f9fb; color:#8793a6;
    font-size:11px; font-weight:700; padding:14px 16px;
    text-align:right; white-space:nowrap;
}
.discount-table td {
    padding:15px 16px; border-top:1px solid #f0f2f6;
    font-size:12px; color:#52627a; vertical-align:middle;
}
.discount-table tbody tr:hover { background:#fcfcfd; }
.discount-title { color:#233b62; font-weight:700; margin-bottom:5px; }
.discount-code {
    display:inline-block; direction:ltr; font-family:monospace;
    background:#f3f5f8; color:#233b62; padding:5px 9px;
    border-radius:6px; font-size:12px; font-weight:700;
}
.type-badge {
    display:inline-block; padding:5px 9px; border-radius:7px;
    font-size:11px; background:#eef3ff; color:#365c9a;
}
.status {
    display:inline-flex; align-items:center; gap:5px;
    padding:5px 9px; border-radius:20px; font-size:11px;
}
.status.active { background:#e9f8ef; color:#219653; }
.status.inactive { background:#f2f3f5; color:#8993a2; }
.status.expired { background:#fff0ed; color:#d94a28; }
.action-group { display:flex; gap:7px; align-items:center; }
.action-btn {
    display:inline-flex; align-items:center; justify-content:center;
    padding:7px 10px; border-radius:7px; border:1px solid #e7eaf0;
    color:#53647e; text-decoration:none; background:#fff;
    font-family:inherit; font-size:11px; cursor:pointer;
}
.action-btn:hover { border-color:#f05a28; color:#f05a28; }
.action-delete { color:#d94a28; }
.empty-state { text-align:center; padding:55px 15px; color:#8793a6; }
.empty-state strong { display:block; color:#233b62; margin-bottom:8px; }
.pagination-wrap { padding:17px; }
.alert-success {
    padding:12px 15px; border-radius:9px; margin-bottom:16px;
    background:#e9f8ef; color:#219653; font-size:13px;
}
@media(max-width:900px) {
    .discount-table { min-width:900px; }
    .table-scroll { overflow-x:auto; }
}
@media(max-width:600px) {
    .discount-stats { grid-template-columns:1fr; }
    .page-top { align-items:flex-start; }
}
</style>
@endpush

<div class="discount-page">

    <div class="page-top">
        <div>
            <h2 style="color:#233b62;font-size:19px;font-weight:800;margin:0">
                کدهای تخفیف
            </h2>
            <div class="page-description">
                مدیریت، ایجاد و پیگیری کدهای تخفیف فروشگاه
            </div>
        </div>

        <a href="{{ route('admin.discounts.create') }}" class="btn-primary">
            <span>＋</span>
            ایجاد کد تخفیف
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="discount-stats">
        <div class="stat-card">
            <div class="stat-icon">٪</div>
            <div>
                <strong>{{ number_format($totalDiscounts) }}</strong>
                <span>کل کدهای تخفیف</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">✓</div>
            <div>
                <strong>{{ number_format($activeDiscounts) }}</strong>
                <span>کدهای فعال</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">⊘</div>
            <div>
                <strong>{{ number_format($inactiveDiscounts) }}</strong>
                <span>کدهای غیرفعال</span>
            </div>
        </div>
    </div>

    <div class="discount-card">

        <form method="GET" action="{{ route('admin.discounts.index') }}" class="filter-form">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="جستجو بر اساس عنوان یا کد تخفیف..."
            >

            <select name="type">
                <option value="">همه انواع</option>
                <option value="percentage" @selected(request('type') === 'percentage')>
                    درصدی
                </option>
                <option value="fixed" @selected(request('type') === 'fixed')>
                    مبلغ ثابت
                </option>
            </select>

            <select name="status">
                <option value="">همه وضعیت‌ها</option>
                <option value="active" @selected(request('status') === 'active')>
                    فعال
                </option>
                <option value="inactive" @selected(request('status') === 'inactive')>
                    غیرفعال
                </option>
            </select>

            <button type="submit" class="btn-filter">اعمال فیلتر</button>

            <a href="{{ route('admin.discounts.index') }}" class="btn-reset">
                پاک کردن
            </a>
        </form>

        <div class="table-scroll">
            <table class="discount-table">
                <thead>
                    <tr>
                        <th>عنوان / کد</th>
                        <th>نوع تخفیف</th>
                        <th>مقدار</th>
                        <th>میزان استفاده</th>
                        <th>بازه اعتبار</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($discounts as $discount)
                        @php
                            $expired = $discount->expires_at && $discount->expires_at->isPast();
                            $notStarted = $discount->starts_at && $discount->starts_at->isFuture();
                        @endphp

                        <tr>
                            <td>
                                <div class="discount-title">{{ $discount->title }}</div>
                                <span class="discount-code">{{ $discount->code }}</span>
                            </td>

                            <td>
                                <span class="type-badge">
                                    {{ $discount->type === 'percentage' ? 'درصدی' : 'مبلغ ثابت' }}
                                </span>
                            </td>

                            <td style="font-weight:700;color:#233b62">
                                @if($discount->type === 'percentage')
                                    {{ number_format((float)$discount->value, 0) }}٪
                                @else
                                    {{ number_format((float)$discount->value) }} تومان
                                @endif
                            </td>

                            <td>
                                {{ number_format($discount->used_count) }}
                                /
                                {{ $discount->usage_limit !== null ? number_format($discount->usage_limit) : '∞' }}
                            </td>

                            <td>
                                <div>
                                    {{ $discount->starts_at
                                        ? \Morilog\Jalali\Jalalian::fromDateTime($discount->starts_at)->format('Y/m/d')
                                        : 'بدون محدودیت' }}
                                </div>
                                <div style="color:#9aa4b2;margin-top:4px">
                                    تا
                                    {{ $discount->expires_at
                                        ? \Morilog\Jalali\Jalalian::fromDateTime($discount->expires_at)->format('Y/m/d')
                                        : 'بدون محدودیت' }}
                                </div>
                            </td>

                            <td>
                                @if(!$discount->is_active)
                                    <span class="status inactive">غیرفعال</span>
                                @elseif($expired)
                                    <span class="status expired">منقضی شده</span>
                                @elseif($notStarted)
                                    <span class="status inactive">شروع نشده</span>
                                @elseif(!$discount->isAvailable())
                                    <span class="status expired">تکمیل ظرفیت</span>
                                @else
                                    <span class="status active">فعال</span>
                                @endif
                            </td>

                            <td>
                                <div class="action-group">
                                    <a href="{{ route('admin.discounts.edit', $discount) }}" class="action-btn">
                                        ویرایش
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.discounts.toggle-status', $discount) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="action-btn">
                                            {{ $discount->is_active ? 'غیرفعال‌سازی' : 'فعال‌سازی' }}
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('admin.discounts.destroy', $discount) }}"
                                          onsubmit="return confirm('از حذف این کد تخفیف مطمئن هستید؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn action-delete">
                                            حذف
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <strong>هنوز کد تخفیفی ثبت نشده است.</strong>
                                    اولین کد تخفیف فروشگاه را ایجاد کنید.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($discounts->hasPages())
            <div class="pagination-wrap">
                {{ $discounts->links() }}
            </div>
        @endif

    </div>
</div>

@endsection
