
@extends('admin.layouts.app')

@section('title', 'دسته‌بندی‌های وبلاگ')
@section('header', 'دسته‌بندی‌های وبلاگ')

@section('content')

@push('styles')
<style>
.pc-page { direction:rtl; }
.pc-top { display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap; margin-bottom:22px; }
.pc-desc { color:#8290a5; font-size:13px; margin-top:6px; }
.pc-btn {
    display:inline-flex; align-items:center; justify-content:center; gap:7px;
    padding:11px 17px; border-radius:9px; background:#f05a28;
    color:#fff; text-decoration:none; font-size:12px; font-weight:700;
    border:0; cursor:pointer; font-family:inherit;
}
.pc-btn:hover { background:#df4d20; color:#fff; }
.pc-stats { display:grid; grid-template-columns:repeat(3,1fr); gap:15px; margin-bottom:22px; }
.pc-stat {
    background:#fff; border:1px solid #edf0f5; border-radius:13px;
    padding:18px; display:flex; align-items:center; gap:13px;
}
.pc-stat-icon {
    width:43px; height:43px; border-radius:11px;
    display:flex; align-items:center; justify-content:center;
    background:#fff2ec; color:#f05a28; font-size:20px;
}
.pc-stat strong { display:block; color:#233b62; font-size:21px; }
.pc-stat span { color:#8793a6; font-size:12px; }
.pc-card { background:#fff; border:1px solid #edf0f5; border-radius:14px; overflow:hidden; }
.pc-filter { padding:16px; display:flex; flex-wrap:wrap; gap:10px; border-bottom:1px solid #edf0f5; }
.pc-filter input, .pc-filter select {
    height:41px; border:1px solid #e5e9f0; border-radius:8px;
    padding:0 12px; font-family:inherit; font-size:12px;
    color:#233b62; outline:none; background:#fff;
}
.pc-filter input { flex:1; min-width:190px; }
.pc-filter select { min-width:135px; }
.pc-filter button {
    border:0; border-radius:8px; background:#233b62; color:#fff;
    padding:0 18px; font-family:inherit; font-size:12px; cursor:pointer;
}
.pc-reset {
    display:flex; align-items:center; padding:0 13px;
    border:1px solid #e5e9f0; border-radius:8px;
    text-decoration:none; color:#65738a; font-size:12px;
}
.pc-table { width:100%; border-collapse:collapse; }
.pc-table th {
    background:#f8f9fb; color:#8793a6; font-size:11px;
    padding:14px 16px; text-align:right; white-space:nowrap;
}
.pc-table td {
    padding:15px 16px; border-top:1px solid #f0f2f6;
    font-size:12px; color:#52627a; vertical-align:middle;
}
.pc-table tr:hover { background:#fcfcfd; }
.pc-name { color:#233b62; font-weight:700; margin-bottom:5px; }
.pc-slug { color:#97a1b0; direction:ltr; text-align:right; font-size:11px; }
.pc-count {
    display:inline-block; background:#f1f4f8; color:#52627a;
    padding:5px 9px; border-radius:7px;
}
.pc-status { display:inline-block; padding:5px 10px; border-radius:20px; font-size:11px; }
.pc-status.active { background:#e9f8ef; color:#219653; }
.pc-status.inactive { background:#f2f3f5; color:#8993a2; }
.pc-actions { display:flex; align-items:center; gap:7px; }
.pc-action {
    display:inline-flex; align-items:center; justify-content:center;
    padding:7px 10px; border-radius:7px; border:1px solid #e7eaf0;
    color:#53647e; background:#fff; text-decoration:none;
    font-family:inherit; font-size:11px; cursor:pointer;
}
.pc-action:hover { border-color:#f05a28; color:#f05a28; }
.pc-delete { color:#d94a28; }
.pc-empty { text-align:center; padding:50px 15px; color:#8793a6; }
.pc-empty strong { display:block; color:#233b62; margin-bottom:8px; }
.pc-pagination { padding:16px; }
.pc-alert { padding:12px 15px; border-radius:9px; margin-bottom:15px; font-size:13px; }
.pc-alert.success { background:#e9f8ef; color:#219653; }
.pc-alert.error { background:#fff0ed; color:#d94a28; }
@media(max-width:850px) {
    .pc-table { min-width:750px; }
    .pc-table-wrap { overflow-x:auto; }
}
@media(max-width:600px) { .pc-stats { grid-template-columns:1fr; } }
</style>
@endpush

<div class="pc-page">

    <div class="pc-top">
        <div>
            <h2 style="margin:0;color:#233b62;font-size:19px;font-weight:800">
                دسته‌بندی‌های وبلاگ
            </h2>
            <div class="pc-desc">مدیریت و سازمان‌دهی دسته‌بندی مطالب وبلاگ</div>
        </div>

        <a href="{{ route('admin.post-categories.create') }}" class="pc-btn">
            ＋ افزودن دسته‌بندی
        </a>
    </div>

    @if(session('success'))
        <div class="pc-alert success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="pc-alert error">{{ session('error') }}</div>
    @endif

    <div class="pc-stats">
        <div class="pc-stat">
            <div class="pc-stat-icon">▤</div>
            <div>
                <strong>{{ number_format($totalCategories) }}</strong>
                <span>کل دسته‌بندی‌ها</span>
            </div>
        </div>

        <div class="pc-stat">
            <div class="pc-stat-icon">✓</div>
            <div>
                <strong>{{ number_format($activeCategories) }}</strong>
                <span>دسته‌بندی‌های فعال</span>
            </div>
        </div>

        <div class="pc-stat">
            <div class="pc-stat-icon">⊘</div>
            <div>
                <strong>{{ number_format($inactiveCategories) }}</strong>
                <span>دسته‌بندی‌های غیرفعال</span>
            </div>
        </div>
    </div>

    <div class="pc-card">

        <form method="GET" action="{{ route('admin.post-categories.index') }}" class="pc-filter">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="جستجوی نام یا نامک دسته‌بندی">

            <select name="status">
                <option value="">همه وضعیت‌ها</option>
                <option value="active" @selected(request('status') === 'active')>فعال</option>
                <option value="inactive" @selected(request('status') === 'inactive')>غیرفعال</option>
            </select>

            <button type="submit">جستجو</button>

            <a href="{{ route('admin.post-categories.index') }}" class="pc-reset">
                پاک کردن
            </a>
        </form>

        <div class="pc-table-wrap">
            <table class="pc-table">
                <thead>
                    <tr>
                        <th>عنوان دسته‌بندی</th>
                        <th>نامک</th>
                        <th>تعداد نوشته‌ها</th>
                        <th>ترتیب نمایش</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>
                                <div class="pc-name">{{ $category->name }}</div>
                                @if($category->description)
                                    <div style="color:#9aa4b2;font-size:11px">
                                        {{ \Illuminate\Support\Str::limit($category->description, 65) }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                <div class="pc-slug">{{ $category->slug }}</div>
                            </td>

                            <td>
                                <span class="pc-count">{{ number_format($category->posts_count) }} نوشته</span>
                            </td>

                            <td>{{ number_format($category->sort_order) }}</td>

                            <td>
                                <span class="pc-status {{ $category->is_active ? 'active' : 'inactive' }}">
                                    {{ $category->is_active ? 'فعال' : 'غیرفعال' }}
                                </span>
                            </td>

                            <td>
                                <div class="pc-actions">
                                    <a href="{{ route('admin.post-categories.edit', $category) }}"
                                       class="pc-action">ویرایش</a>

                                    <form method="POST"
                                          action="{{ route('admin.post-categories.toggle-status', $category) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="pc-action">
                                            {{ $category->is_active ? 'غیرفعال‌سازی' : 'فعال‌سازی' }}
                                        </button>
                                    </form>

                                    @if($category->posts_count === 0)
                                        <form method="POST"
                                              action="{{ route('admin.post-categories.destroy', $category) }}"
                                              onsubmit="return confirm('از حذف این دسته‌بندی مطمئن هستید؟')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="pc-action pc-delete">حذف</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="pc-empty">
                                    <strong>هنوز دسته‌بندی‌ای ثبت نشده است.</strong>
                                    اولین دسته‌بندی وبلاگ را ایجاد کنید.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($categories->hasPages())
            <div class="pc-pagination">
                {{ $categories->links() }}
            </div>
        @endif

    </div>
</div>

@endsection
