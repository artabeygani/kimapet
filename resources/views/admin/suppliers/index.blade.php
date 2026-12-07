
@extends('admin.layouts.app')

@section('title', 'تأمین‌کنندگان')
@section('page-title', 'مدیریت تأمین‌کنندگان')

@section('content')

<style>
    .supplier-page {
        direction: rtl;
    }

    .supplier-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .supplier-card {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 14px;
        padding: 20px;
    }

    .supplier-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 16px;
        border-radius: 9px;
        text-decoration: none;
        border: 0;
        cursor: pointer;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
    }

    .supplier-btn-primary {
        background: #233b62;
        color: #fff;
    }

    .supplier-btn-light {
        background: #f1f4f8;
        color: #34445c;
    }

    .supplier-btn-danger {
        background: #fff0ee;
        color: #d94a3a;
    }

    .supplier-filters {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .supplier-filters input,
    .supplier-filters select {
        min-height: 42px;
        padding: 8px 12px;
        border: 1px solid #dfe5ed;
        border-radius: 9px;
        font-family: inherit;
        font-size: 13px;
        background: #fff;
    }

    .supplier-filters input {
        min-width: 240px;
        flex: 1;
    }

    .supplier-table-wrap {
        overflow-x: auto;
    }

    .supplier-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .supplier-table th {
        background: #f7f9fc;
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
        padding: 14px 12px;
        text-align: right;
        white-space: nowrap;
    }

    .supplier-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #edf0f4;
        color: #34445c;
        font-size: 13px;
    }

    .supplier-table tr:last-child td {
        border-bottom: 0;
    }

    .supplier-name {
        font-weight: 700;
        color: #233b62;
    }

    .supplier-company {
        display: block;
        color: #94a3b8;
        font-size: 11px;
        margin-top: 4px;
    }

    .supplier-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .supplier-status.active {
        background: #e8f7ef;
        color: #16834c;
    }

    .supplier-status.inactive {
        background: #f1f2f4;
        color: #64748b;
    }

    .supplier-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .supplier-alert {
        padding: 12px 15px;
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .supplier-alert-success {
        background: #eaf8f0;
        color: #167346;
    }

    .supplier-empty {
        text-align: center;
        padding: 45px 15px;
        color: #94a3b8;
    }

    .supplier-pagination {
        margin-top: 20px;
    }

    @media (max-width: 600px) {
        .supplier-card {
            padding: 12px;
        }

        .supplier-toolbar {
            align-items: stretch;
        }

        .supplier-toolbar .supplier-btn {
            width: 100%;
        }
    }
</style>

<div class="supplier-page">

    @if(session('success'))
        <div class="supplier-alert supplier-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="supplier-alert" style="background:#fff0ee;color:#c0392b;">
            {{ session('error') }}
        </div>
    @endif

    <div class="supplier-toolbar">
        <div>
            <h3 style="margin:0 0 6px;font-size:18px;color:#233b62;">
                تأمین‌کنندگان
            </h3>
            <p style="margin:0;color:#94a3b8;font-size:12px;">
                مدیریت اطلاعات و مشخصات تأمین‌کنندگان فروشگاه
            </p>
        </div>

        <a href="{{ route('admin.suppliers.create') }}"
           class="supplier-btn supplier-btn-primary">
            + افزودن تأمین‌کننده
        </a>
    </div>

    <div class="supplier-card">

        <form method="GET"
              action="{{ route('admin.suppliers.index') }}"
              class="supplier-filters">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="جستجو نام، شرکت، مسئول یا موبایل..."
            >

            <select name="status">
                <option value="">همه وضعیت‌ها</option>
                <option value="active" @selected(request('status') === 'active')>
                    فعال
                </option>
                <option value="inactive" @selected(request('status') === 'inactive')>
                    غیرفعال
                </option>
            </select>

            <button type="submit" class="supplier-btn supplier-btn-light">
                جستجو
            </button>

            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.suppliers.index') }}"
                   class="supplier-btn supplier-btn-light">
                    پاک کردن فیلتر
                </a>
            @endif
        </form>

        <div class="supplier-table-wrap">
            <table class="supplier-table">
                <thead>
                    <tr>
                        <th>تأمین‌کننده</th>
                        <th>مسئول تماس</th>
                        <th>شماره موبایل</th>
                        <th>ایمیل</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($suppliers as $supplier)
                        <tr>
                            <td>
                                <span class="supplier-name">
                                    {{ $supplier->name }}
                                </span>

                                @if($supplier->company_name)
                                    <span class="supplier-company">
                                        {{ $supplier->company_name }}
                                    </span>
                                @endif
                            </td>

                            <td>{{ $supplier->contact_person ?: '—' }}</td>
                            <td>{{ $supplier->mobile ?: '—' }}</td>
                            <td>{{ $supplier->email ?: '—' }}</td>

                            <td>
                                @if($supplier->is_active)
                                    <span class="supplier-status active">فعال</span>
                                @else
                                    <span class="supplier-status inactive">غیرفعال</span>
                                @endif
                            </td>

                            <td>
                                <div class="supplier-actions">
                                    <a href="{{ route('admin.suppliers.edit', $supplier) }}"
                                       class="supplier-btn supplier-btn-light">
                                        ویرایش
                                    </a>

                                    <form
                                        action="{{ route('admin.suppliers.destroy', $supplier) }}"
                                        method="POST"
                                        onsubmit="return confirm('از حذف این تأمین‌کننده مطمئن هستید؟')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="supplier-btn supplier-btn-danger">
                                            حذف
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="supplier-empty">
                                    <div style="font-size:32px;margin-bottom:10px;">📦</div>
                                    <strong>تأمین‌کننده‌ای پیدا نشد.</strong>
                                    <p style="font-size:12px;">
                                        می‌توانی اولین تأمین‌کننده را ثبت کنی.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="supplier-pagination">
            {{ $suppliers->links() }}
        </div>

    </div>
</div>

@endsection
