@extends('admin.layouts.app')

@section('title', 'مدیریت دسته‌بندی‌ها')
@section('header', 'مدیریت دسته‌بندی‌ها')

@section('content')

<div class="categories-page">

    <div class="page-top">
        <div>
            <h2>دسته‌بندی محصولات</h2>
            <p>دسته‌بندی‌ها و زیر‌دسته‌های فروشگاه را مدیریت کنید.</p>
        </div>

        <a href="{{ route('admin.categories.create') }}" class="add-category-btn">
            <span>＋</span>
            افزودن دسته‌بندی
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="category-stats">

        <div class="stat-card">
            <div class="stat-icon navy">▦</div>
            <div>
                <span>کل دسته‌بندی‌ها</span>
                <strong>{{ number_format($totalCategories) }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">✓</div>
            <div>
                <span>دسته‌های فعال</span>
                <strong>{{ number_format($activeCategories) }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">◷</div>
            <div>
                <span>دسته‌های غیرفعال</span>
                <strong>{{ number_format($inactiveCategories) }}</strong>
            </div>
        </div>

    </div>

    <div class="admin-card">

        <div class="filter-bar">
            <form action="{{ route('admin.categories.index') }}" method="GET" class="filter-form">

                <div class="search-box">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="جستجو در نام یا نامک دسته‌بندی..."
                    >
                </div>

                <select name="status">
                    <option value="">همه وضعیت‌ها</option>
                    <option value="active" @selected(request('status') === 'active')>فعال</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>غیرفعال</option>
                </select>

                <button type="submit" class="filter-btn">اعمال فیلتر</button>

                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.categories.index') }}" class="clear-filter">پاک کردن</a>
                @endif

            </form>
        </div>

        <div class="categories-table-wrap">

            <table class="categories-table">

                <thead>
                    <tr>
                        <th>دسته‌بندی</th>
                        <th>نامک</th>
                        <th>زیر‌دسته‌ها</th>
                        <th>ترتیب</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($categories as $category)

                        <tr class="parent-row">

                            <td>
                                <div class="category-info">

                                    @if($category->image)
                                        <img
                                            src="{{ asset('storage/' . $category->image) }}"
                                            alt="{{ $category->name }}"
                                            class="category-thumb"
                                        >
                                    @else
                                        <div class="category-thumb-placeholder">▦</div>
                                    @endif

                                    <div>
                                        <strong>{{ $category->name }}</strong>
                                        <small>دسته اصلی</small>
                                    </div>

                                </div>
                            </td>

                            <td>
                                <span class="slug-text" dir="ltr">{{ $category->slug }}</span>
                            </td>

                            <td>
                                <span class="children-count">
                                    {{ $category->children->count() }} زیر‌دسته
                                </span>
                            </td>

                            <td>{{ $category->sort_order }}</td>

                            <td>
                                @if($category->is_active)
                                    <span class="status-badge active">فعال</span>
                                @else
                                    <span class="status-badge inactive">غیرفعال</span>
                                @endif
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <a
                                        href="{{ route('admin.categories.edit', $category) }}"
                                        class="action-btn edit"
                                    >
                                        ویرایش
                                    </a>

                                    <form
                                        action="{{ route('admin.categories.destroy', $category) }}"
                                        method="POST"
                                        onsubmit="return confirm('از حذف این دسته‌بندی مطمئن هستید؟')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="action-btn delete">
                                            حذف
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                        @foreach($category->children->sortBy('sort_order') as $child)

                            <tr class="child-row">

                                <td>
                                    <div class="category-info child-info">

                                        <span class="child-branch">↳</span>

                                        @if($child->image)
                                            <img
                                                src="{{ asset('storage/' . $child->image) }}"
                                                alt="{{ $child->name }}"
                                                class="category-thumb small"
                                            >
                                        @else
                                            <div class="category-thumb-placeholder small">▦</div>
                                        @endif

                                        <div>
                                            <strong>{{ $child->name }}</strong>
                                            <small>زیر‌دسته {{ $category->name }}</small>
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    <span class="slug-text" dir="ltr">{{ $child->slug }}</span>
                                </td>

                                <td>—</td>

                                <td>{{ $child->sort_order }}</td>

                                <td>
                                    @if($child->is_active)
                                        <span class="status-badge active">فعال</span>
                                    @else
                                        <span class="status-badge inactive">غیرفعال</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <a
                                            href="{{ route('admin.categories.edit', $child) }}"
                                            class="action-btn edit"
                                        >
                                            ویرایش
                                        </a>

                                        <form
                                            action="{{ route('admin.categories.destroy', $child) }}"
                                            method="POST"
                                            onsubmit="return confirm('از حذف این زیر‌دسته مطمئن هستید؟')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="action-btn delete">
                                                حذف
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @endforeach

                    @empty

                        <tr>
                            <td colspan="6" class="empty-state">
                                <div>▦</div>
                                <strong>هنوز دسته‌بندی‌ای ثبت نشده است.</strong>
                                <p>برای شروع، اولین دسته‌بندی فروشگاه را ایجاد کنید.</p>
                                <a href="{{ route('admin.categories.create') }}">
                                    افزودن اولین دسته‌بندی
                                </a>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($categories->hasPages())
            <div class="pagination-wrap">
                {{ $categories->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

@push('styles')
<style>
.categories-page {
    display:flex;
    flex-direction:column;
    gap:20px;
}

.page-top {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
}

.page-top h2 {
    font-size:17px;
    color:#233b62;
    margin:0 0 7px;
}

.page-top p {
    color:#929baa;
    font-size:12px;
    margin:0;
}

.add-category-btn {
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:11px 17px;
    background:#f05a28;
    color:#fff;
    text-decoration:none;
    border-radius:9px;
    font-size:12px;
    font-weight:600;
    white-space:nowrap;
}

.add-category-btn:hover {
    background:#d94a1f;
}

.add-category-btn span {
    font-size:19px;
    line-height:1;
}

.category-stats {
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:15px;
}

.stat-card {
    display:flex;
    align-items:center;
    gap:14px;
    background:#fff;
    border:1px solid #e9edf3;
    border-radius:13px;
    padding:19px;
}

.stat-icon {
    width:43px;
    height:43px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:11px;
    font-size:20px;
}

.stat-icon.navy {background:#eef2f8;color:#233b62;}
.stat-icon.green {background:#eaf8f0;color:#26965a;}
.stat-icon.orange {background:#fff2eb;color:#f05a28;}

.stat-card span {
    display:block;
    color:#929baa;
    font-size:11px;
    margin-bottom:6px;
}

.stat-card strong {
    color:#233b62;
    font-size:20px;
}

.admin-card {
    background:#fff;
    border:1px solid #e9edf3;
    border-radius:13px;
    overflow:hidden;
}

.filter-bar {
    padding:17px 20px;
    border-bottom:1px solid #edf0f4;
}

.filter-form {
    display:flex;
    align-items:center;
    flex-wrap:wrap;
    gap:10px;
}

.search-box {
    flex:1;
    min-width:220px;
}

.search-box input,
.filter-form select {
    height:40px;
    border:1px solid #e1e6ed;
    border-radius:8px;
    padding:0 12px;
    font-family:inherit;
    font-size:12px;
    outline:none;
    background:#fff;
    color:#34445d;
}

.search-box input {
    width:100%;
}

.search-box input:focus,
.filter-form select:focus {
    border-color:#f05a28;
}

.filter-btn {
    height:40px;
    padding:0 17px;
    background:#233b62;
    color:#fff;
    border:0;
    border-radius:8px;
    font-family:inherit;
    font-size:12px;
    cursor:pointer;
}

.clear-filter {
    font-size:12px;
    color:#8993a4;
    text-decoration:none;
}

.categories-table-wrap {
    overflow-x:auto;
}

.categories-table {
    width:100%;
    border-collapse:collapse;
    min-width:850px;
}

.categories-table th {
    background:#fafbfd;
    color:#929baa;
    font-size:11px;
    font-weight:600;
    text-align:right;
    padding:15px 18px;
    white-space:nowrap;
}

.categories-table td {
    padding:13px 18px;
    border-top:1px solid #f0f2f5;
    color:#526077;
    font-size:12px;
    white-space:nowrap;
}

.parent-row {
    background:#fff;
}

.child-row {
    background:#fcfcfd;
}

.category-info {
    display:flex;
    align-items:center;
    gap:11px;
}

.category-info strong {
    display:block;
    font-size:12px;
    color:#34445d;
    margin-bottom:5px;
}

.category-info small {
    display:block;
    color:#a0a8b5;
    font-size:10px;
}

.category-thumb,
.category-thumb-placeholder {
    width:39px;
    height:39px;
    border-radius:9px;
    object-fit:cover;
    background:#f1f3f7;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#9aa5b4;
    font-size:17px;
    flex-shrink:0;
}

.category-thumb.small,
.category-thumb-placeholder.small {
    width:32px;
    height:32px;
}

.child-info {
    padding-right:20px;
}

.child-branch {
    color:#b3bbc7;
    font-size:18px;
}

.slug-text {
    font-family:Arial,sans-serif;
    font-size:11px;
    color:#8590a1;
}

.children-count {
    background:#f0f3f8;
    color:#53647f;
    padding:5px 9px;
    border-radius:20px;
    font-size:10px;
}

.status-badge {
    display:inline-block;
    padding:5px 10px;
    border-radius:20px;
    font-size:10px;
}

.status-badge.active {
    background:#eaf8f0;
    color:#26965a;
}

.status-badge.inactive {
    background:#fff0ee;
    color:#d9534f;
}

.action-buttons {
    display:flex;
    align-items:center;
    gap:7px;
}

.action-buttons form {
    margin:0;
}

.action-btn {
    border:0;
    border-radius:7px;
    padding:7px 10px;
    font-family:inherit;
    font-size:10px;
    cursor:pointer;
    text-decoration:none;
}

.action-btn.edit {
    background:#eef2f8;
    color:#233b62;
}

.action-btn.delete {
    background:#fff0ee;
    color:#d9534f;
}

.empty-state {
    text-align:center !important;
    padding:55px 20px !important;
    white-space:normal !important;
}

.empty-state div {
    font-size:35px;
    color:#c2cad5;
    margin-bottom:12px;
}

.empty-state strong {
    display:block;
    color:#34445d;
    font-size:14px;
}

.empty-state p {
    color:#929baa;
    font-size:12px;
    margin:9px 0 15px;
}

.empty-state a {
    color:#f05a28;
    text-decoration:none;
    font-size:12px;
    font-weight:600;
}

.alert {
    padding:13px 16px;
    border-radius:9px;
    font-size:12px;
}

.alert-success {
    background:#eaf8f0;
    color:#21834d;
}

.alert-error {
    background:#fff0ee;
    color:#c33d37;
}

.pagination-wrap {
    padding:18px;
    border-top:1px solid #edf0f4;
}

@media(max-width:700px) {
    .page-top {
        align-items:flex-start;
        flex-direction:column;
    }

    .category-stats {
        grid-template-columns:1fr;
    }

    .filter-form {
        align-items:stretch;
        flex-direction:column;
    }

    .search-box {
        width:100%;
    }

    .filter-form select,
    .filter-btn {
        width:100%;
    }
}
</style>
@endpush