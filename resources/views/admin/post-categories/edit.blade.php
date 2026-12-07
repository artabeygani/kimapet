
@extends('admin.layouts.app')

@section('title', 'ویرایش دسته‌بندی')
@section('header', 'ویرایش دسته‌بندی')

@section('content')

@push('styles')
<style>
.pc-form-page { direction:rtl; max-width:950px; }
.pc-form-card { background:#fff; border:1px solid #edf0f5; border-radius:14px; padding:24px; }
.pc-form-heading { color:#233b62; font-size:15px; font-weight:800; padding-bottom:16px; margin-bottom:22px; border-bottom:1px solid #edf0f5; }
.pc-form-grid { display:grid; grid-template-columns:1fr 1fr; gap:19px; }
.pc-field { display:flex; flex-direction:column; gap:8px; }
.pc-full { grid-column:1/-1; }
.pc-field label { color:#43536d; font-size:12px; font-weight:700; }
.pc-field label span { color:#f05a28; }
.pc-field input:not([type=checkbox]), .pc-field textarea {
    width:100%; border:1px solid #e5e9f0; border-radius:9px;
    padding:11px 12px; font-family:inherit; font-size:12px;
    outline:none; color:#233b62; background:#fff;
}
.pc-field input:focus, .pc-field textarea:focus { border-color:#f05a28; }
.pc-field textarea { resize:vertical; }
.pc-field small { color:#9aa4b2; font-size:10px; }
.pc-field .pc-error { color:#d94a28; }
.pc-check { display:flex; align-items:center; gap:9px; cursor:pointer; }
.pc-check input { width:17px; height:17px; accent-color:#f05a28; }
.pc-form-actions { display:flex; justify-content:flex-end; gap:10px; margin-top:25px; padding-top:20px; border-top:1px solid #edf0f5; }
.pc-save { background:#f05a28; color:#fff; border:0; border-radius:9px; padding:11px 22px; font-family:inherit; font-size:12px; font-weight:700; cursor:pointer; }
.pc-back { display:inline-flex; align-items:center; text-decoration:none; color:#65738a; border:1px solid #e5e9f0; border-radius:9px; padding:10px 18px; font-size:12px; }
@media(max-width:650px) { .pc-form-grid { grid-template-columns:1fr; } .pc-full { grid-column:auto; } .pc-form-card { padding:16px; } }
</style>
@endpush

<div class="pc-form-page">
    <div class="pc-form-card">
        <div class="pc-form-heading">
            ویرایش دسته‌بندی: {{ $postCategory->name }}
        </div>

        <form method="POST" action="{{ route('admin.post-categories.update', $postCategory) }}">
            @csrf
            @method('PUT')

            @include('admin.post-categories._form', ['postCategory' => $postCategory])

            <div class="pc-form-actions">
                <a href="{{ route('admin.post-categories.index') }}" class="pc-back">بازگشت</a>
                <button type="submit" class="pc-save">ذخیره تغییرات</button>
            </div>
        </form>
    </div>
</div>

@endsection
