
@extends('admin.layouts.app')

@section('title', 'ویرایش کد تخفیف')
@section('header', 'ویرایش کد تخفیف')

@section('content')

@push('styles')
<style>
.discount-form-page { direction:rtl; max-width:950px; }
.form-card {
    background:#fff; border:1px solid #edf0f5;
    border-radius:14px; padding:24px;
}
.form-heading {
    color:#233b62; font-size:15px; font-weight:800;
    margin-bottom:22px; padding-bottom:15px;
    border-bottom:1px solid #edf0f5;
}
.form-grid {
    display:grid; grid-template-columns:1fr 1fr;
    gap:19px;
}
.form-group { display:flex; flex-direction:column; gap:8px; }
.form-group.full { grid-column:1/-1; }
.form-group label { color:#43536d; font-size:12px; font-weight:700; }
.form-group label span { color:#f05a28; }
.form-group input:not([type=checkbox]),
.form-group select, .form-group textarea {
    width:100%; border:1px solid #e5e9f0; border-radius:9px;
    padding:11px 12px; font-family:inherit; font-size:12px;
    outline:none; background:#fff; color:#233b62;
}
.form-group input:focus, .form-group select:focus,
.form-group textarea:focus { border-color:#f05a28; }
.form-group textarea { resize:vertical; }
.checkbox-label {
    display:flex; align-items:center; gap:9px; cursor:pointer;
}
.checkbox-label input { accent-color:#f05a28; width:17px; height:17px; }
.error { color:#d94a28; font-size:11px; }
.form-actions {
    display:flex; justify-content:flex-end; gap:10px;
    margin-top:25px; padding-top:20px; border-top:1px solid #edf0f5;
}
.btn-save {
    background:#f05a28; color:#fff; border:0; border-radius:9px;
    padding:11px 22px; font-family:inherit; font-size:12px;
    font-weight:700; cursor:pointer;
}
.btn-back {
    display:inline-flex; align-items:center; text-decoration:none;
    color:#65738a; border:1px solid #e5e9f0;
    border-radius:9px; padding:10px 18px; font-size:12px;
}
@media(max-width:650px) {
    .form-grid { grid-template-columns:1fr; }
    .form-group.full { grid-column:auto; }
    .form-card { padding:16px; }
}
</style>
@endpush

<div class="discount-form-page">

    <div class="form-card">
        <div class="form-heading">
            ویرایش کد تخفیف: {{ $discount->code }}
        </div>

        <form method="POST" action="{{ route('admin.discounts.update', $discount) }}">
            @csrf
            @method('PUT')

            @include('admin.discounts._form', ['discount' => $discount])

            <div class="form-actions">
                <a href="{{ route('admin.discounts.index') }}" class="btn-back">
                    بازگشت
                </a>
                <button type="submit" class="btn-save">
                    ذخیره تغییرات
                </button>
            </div>
        </form>
    </div>

</div>

@endsection
