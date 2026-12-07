
@extends('admin.layouts.app')

@section('title', 'مدیریت محصولات')
@section('header', 'مدیریت محصولات')

@section('content')

<div class="products-page">

    <div class="page-top">
        <div>
            <h2>محصولات فروشگاه</h2>
            <p>محصولات، قیمت‌ها و موجودی پت‌شاپ را مدیریت کنید.</p>
        </div>

        <a href="{{ route('admin.products.create') }}" class="add-product-btn">
            <span>＋</span>
            افزودن محصول
        </a>
    </div>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    <div class="product-stats">

        <div class="stat-card">
            <div class="stat-icon navy">□</div>
            <div>
                <span>کل محصولات</span>
                <strong>{{ number_format($totalProducts) }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">✓</div>
            <div>
                <span>محصولات فعال</span>
                <strong>{{ number_format($activeProducts) }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">◷</div>
            <div>
                <span>پیش‌نویس‌ها</span>
                <strong>{{ number_format($draftProducts) }}</strong>
            </div>
        </div>

    </div>

    <div class="products-card">

        <div class="filter-area">
            <form action="{{ route('admin.products.index') }}" method="GET" class="filter-form">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="جستجوی نام محصول یا SKU..."
                    class="search-input"
                >

                <select name="category_id">
                    <option value="">همه دسته‌بندی‌ها</option>

                    @foreach($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            @selected((string) request('category_id') === (string) $category->id)
                        >
                            {{ $category->parent_id ? '— ' : '' }}{{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <select name="type">
                    <option value="">همه انواع</option>
                    <option value="simple" @selected(request('type') === 'simple')>ساده</option>
                    <option value="variable" @selected(request('type') === 'variable')>متغیر</option>
                </select>

                <select name="status">
                    <option value="">همه وضعیت‌ها</option>
                    <option value="active" @selected(request('status') === 'active')>فعال</option>
                    <option value="draft" @selected(request('status') === 'draft')>پیش‌نویس</option>
                    <option value="archived" @selected(request('status') === 'archived')>بایگانی‌شده</option>
                </select>

                <button type="submit" class="filter-btn">جستجو</button>

                @if(request()->hasAny(['search', 'category_id', 'type', 'status']))
                    <a href="{{ route('admin.products.index') }}" class="clear-filter">
                        پاک کردن
                    </a>
                @endif

            </form>
        </div>

        <div class="products-table-wrap">

            <table class="products-table">

                <thead>
                    <tr>
                        <th>محصول</th>
                        <th>دسته‌بندی‌ها</th>
                        <th>نوع</th>
                        <th>قیمت</th>
                        <th>موجودی</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($products as $product)

                        @php
                            $variant = $product->defaultVariant;
                            $productCategories = $product->categories ?? collect();

                            // سازگاری با محصولاتی که هنوز دسته‌بندی‌شان
                            // فقط در ستون قدیمی category_id ذخیره شده است.
                            if ($productCategories->isEmpty() && $product->category) {
                                $productCategories = collect([$product->category]);
                            }
                        @endphp

                        <tr>
                            <td>
                                <div class="product-info">

                                    @if($product->primaryImage)
                                        <img
                                            src="{{ asset('storage/' . $product->primaryImage->image) }}"
                                            alt="{{ $product->name }}"
                                        >
                                    @else
                                        <div class="product-placeholder">□</div>
                                    @endif

                                    <div>
                                        <strong>{{ $product->name }}</strong>
                                        <small dir="ltr">{{ $product->slug }}</small>

                                        @if($product->is_featured)
                                            <span class="featured-label">ویژه</span>
                                        @endif
                                    </div>

                                </div>
                            </td>

                            <td>
                                <div class="category-tags">
                                    @forelse($productCategories as $category)
                                        <span class="category-tag">
                                            {{ $category->name }}
                                        </span>
                                    @empty
                                        <span class="no-category">بدون دسته‌بندی</span>
                                    @endforelse
                                </div>
                            </td>

                            <td>
                                <span class="type-label">
                                    {{ $product->type === 'variable' ? 'متغیر' : 'ساده' }}
                                </span>
                            </td>

                            <td>
                                @if($variant)
                                    <strong class="price-value">
                                        {{ number_format($variant->final_price) }}
                                    </strong>
                                    <small class="currency">تومان</small>
                                @else
                                    —
                                @endif
                            </td>

                            <td>
                                @if($variant)
                                    {{ number_format($variant->stock) }}
                                @else
                                    —
                                @endif
                            </td>

                            <td>
                                @if($product->status === 'active')
                                    <span class="status active">فعال</span>
                                @elseif($product->status === 'draft')
                                    <span class="status draft">پیش‌نویس</span>
                                @else
                                    <span class="status archived">بایگانی</span>
                                @endif
                            </td>

                            <td>
                                <div class="actions">

                                    <a
                                        href="{{ route('admin.products.edit', $product) }}"
                                        class="edit-action"
                                    >
                                        ویرایش
                                    </a>

                                    <form
                                        action="{{ route('admin.products.destroy', $product) }}"
                                        method="POST"
                                        onsubmit="return confirm('از حذف این محصول مطمئن هستید؟')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="delete-action">
                                            حذف
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="empty-state">
                                <div>□</div>
                                <strong>هنوز محصولی ثبت نشده است.</strong>
                                <p>برای شروع، اولین محصول پت‌شاپ را اضافه کنید.</p>
                                <a href="{{ route('admin.products.create') }}">
                                    افزودن اولین محصول
                                </a>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($products->hasPages())
            <div class="pagination-wrap">
                {{ $products->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

@push('styles')
<style>
.products-page {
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
    font-size:12px;
    color:#929baa;
    margin:0;
}

.add-product-btn {
    display:inline-flex;
    align-items:center;
    gap:8px;
    background:#f05a28;
    color:#fff;
    text-decoration:none;
    padding:11px 16px;
    border-radius:9px;
    font-size:12px;
    font-weight:600;
    white-space:nowrap;
}

.add-product-btn:hover {
    background:#d94a1f;
}

.add-product-btn span {
    font-size:19px;
}

.product-stats {
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:15px;
}

.stat-card {
    display:flex;
    align-items:center;
    gap:14px;
    padding:18px;
    background:#fff;
    border:1px solid #e9edf3;
    border-radius:12px;
}

.stat-icon {
    width:42px;
    height:42px;
    border-radius:10px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
}

.stat-icon.navy {
    background:#eef2f8;
    color:#233b62;
}

.stat-icon.green {
    background:#eaf8f0;
    color:#26965a;
}

.stat-icon.orange {
    background:#fff2eb;
    color:#f05a28;
}

.stat-card span {
    display:block;
    color:#929baa;
    font-size:11px;
    margin-bottom:6px;
}

.stat-card strong {
    font-size:20px;
    color:#233b62;
}

.products-card {
    background:#fff;
    border:1px solid #e9edf3;
    border-radius:13px;
    overflow:hidden;
}

.filter-area {
    padding:17px 19px;
    border-bottom:1px solid #edf0f4;
}

.filter-form {
    display:flex;
    gap:9px;
    flex-wrap:wrap;
}

.filter-form input,
.filter-form select {
    height:40px;
    border:1px solid #e1e6ed;
    border-radius:8px;
    padding:0 11px;
    font-family:inherit;
    font-size:11px;
    color:#526077;
    background:#fff;
    outline:none;
}

.filter-form input:focus,
.filter-form select:focus {
    border-color:#233b62;
}

.search-input {
    flex:1;
    min-width:200px;
}

.filter-form select {
    min-width:130px;
}

.filter-btn {
    height:40px;
    padding:0 17px;
    background:#233b62;
    color:#fff;
    border:0;
    border-radius:8px;
    font-family:inherit;
    font-size:11px;
    cursor:pointer;
}

.clear-filter {
    align-self:center;
    color:#929baa;
    font-size:11px;
    text-decoration:none;
}

.products-table-wrap {
    overflow-x:auto;
    -webkit-overflow-scrolling:touch;
}

.products-table {
    width:100%;
    border-collapse:collapse;
    min-width:950px;
}

.products-table th {
    background:#fafbfd;
    color:#929baa;
    font-size:11px;
    font-weight:600;
    text-align:right;
    padding:15px 17px;
    white-space:nowrap;
}

.products-table td {
    padding:13px 17px;
    border-top:1px solid #f0f2f5;
    color:#526077;
    font-size:11px;
    white-space:nowrap;
    vertical-align:middle;
}

.product-info {
    display:flex;
    align-items:center;
    gap:10px;
    min-width:230px;
}

.product-info img,
.product-placeholder {
    width:43px;
    height:43px;
    border-radius:9px;
    object-fit:cover;
    background:#f1f3f7;
    flex-shrink:0;
}

.product-placeholder {
    display:flex;
    align-items:center;
    justify-content:center;
    color:#a0a9b6;
    font-size:20px;
}

.product-info strong {
    display:block;
    color:#34445d;
    font-size:11px;
    margin-bottom:5px;
    max-width:220px;
    overflow:hidden;
    text-overflow:ellipsis;
}

.product-info small {
    display:block;
    color:#9aa3b1;
    font-size:9px;
    font-family:Arial,sans-serif;
}

.featured-label {
    display:inline-block;
    background:#fff2eb;
    color:#e65a2b;
    padding:3px 6px;
    border-radius:5px;
    font-size:9px;
    margin-top:5px;
}

/* دسته‌بندی‌های چندگانه */
.category-tags {
    display:flex;
    align-items:center;
    flex-wrap:wrap;
    gap:5px;
    min-width:130px;
    max-width:260px;
    white-space:normal;
}

.category-tag {
    display:inline-flex;
    align-items:center;
    background:#eef2f8;
    color:#344b70;
    border:1px solid #e2e8f1;
    padding:5px 8px;
    border-radius:6px;
    font-size:10px;
    line-height:1.5;
}

.no-category {
    color:#a0a9b6;
    font-size:10px;
}

.type-label {
    background:#f0f3f8;
    color:#53647f;
    padding:5px 9px;
    border-radius:20px;
    font-size:10px;
}

.price-value {
    color:#233b62;
    font-size:12px;
}

.currency {
    font-size:9px;
    color:#929baa;
}

.status {
    display:inline-block;
    padding:5px 9px;
    border-radius:20px;
    font-size:10px;
}

.status.active {
    background:#eaf8f0;
    color:#26965a;
}

.status.draft {
    background:#fff5e8;
    color:#bb7b22;
}

.status.archived {
    background:#f0f1f4;
    color:#7c8797;
}

.actions {
    display:flex;
    align-items:center;
    gap:7px;
}

.actions form {
    margin:0;
}

.edit-action,
.delete-action {
    border:0;
    border-radius:7px;
    padding:7px 10px;
    font-family:inherit;
    font-size:10px;
    text-decoration:none;
    cursor:pointer;
}

.edit-action {
    background:#eef2f8;
    color:#233b62;
}

.delete-action {
    background:#fff0ee;
    color:#d9534f;
}

.empty-state {
    text-align:center!important;
    padding:55px 15px!important;
    white-space:normal!important;
}

.empty-state div {
    font-size:35px;
    color:#c2cad5;
    margin-bottom:10px;
}

.empty-state strong {
    display:block;
    color:#34445d;
    font-size:14px;
}

.empty-state p {
    font-size:11px;
    color:#929baa;
    margin:8px 0 15px;
}

.empty-state a {
    color:#f05a28;
    text-decoration:none;
    font-size:11px;
    font-weight:600;
}

.pagination-wrap {
    padding:17px;
    border-top:1px solid #edf0f4;
}

.alert {
    padding:12px 15px;
    border-radius:9px;
    font-size:12px;
}

.alert.success {
    background:#eaf8f0;
    color:#21834d;
}

.alert.error {
    background:#fff0ee;
    color:#c33d37;
}

@media(max-width:700px) {
    .page-top {
        align-items:flex-start;
        flex-direction:column;
    }

    .product-stats {
        grid-template-columns:1fr;
    }

    .filter-form {
        flex-direction:column;
    }

    .filter-form input,
    .filter-form select,
    .filter-btn {
        width:100%;
    }

    .search-input {
        min-width:0;
    }

    .products-table {
        min-width:900px;
    }
}
</style>
@endpush
