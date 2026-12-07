@extends('admin.layouts.app')

@section('title', 'ویرایش دسته‌بندی')
@section('header', 'ویرایش دسته‌بندی')

@section('content')

<div class="page-intro">
    <div>
        <h2>ویرایش دسته‌بندی</h2>
        <p>اطلاعات دسته‌بندی «{{ $category->name }}» را تغییر دهید.</p>
    </div>

    <a href="{{ route('admin.categories.index') }}" class="back-link">
        بازگشت به دسته‌بندی‌ها
    </a>
</div>

<form
    action="{{ route('admin.categories.update', $category) }}"
    method="POST"
    enctype="multipart/form-data"
>
    @csrf
    @method('PUT')

    @include('admin.categories._form')
</form>

@endsection

@push('styles')
<style>
.page-intro {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
    margin-bottom:22px;
}
.page-intro h2 {font-size:17px;color:#233b62;margin:0 0 7px;}
.page-intro p {font-size:12px;color:#929baa;margin:0;}
.back-link {
    color:#233b62;
    text-decoration:none;
    font-size:12px;
    font-weight:600;
    background:#fff;
    border:1px solid #e5e9ef;
    border-radius:9px;
    padding:10px 14px;
}
@media(max-width:600px) {
    .page-intro {align-items:flex-start;flex-direction:column;}
}
</style>
@endpush