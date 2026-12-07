@extends('admin.layouts.app')

@section('title', 'افزودن محصول')
@section('header', 'افزودن محصول')

@section('content')

<div class="products-page">

    <div class="page-top">
        <div>
            <h2>افزودن محصول جدید</h2>
            <p>اطلاعات محصول، تنوع رنگی، قیمت و تصاویر را ثبت کنید.</p>
        </div>

        <a href="{{ route('admin.products.index') }}" class="back-products-btn">
            بازگشت به محصولات
        </a>
    </div>

    @if($errors->any())
        <div class="product-validation-alert">
            <strong>لطفاً موارد زیر را بررسی کنید:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        id="product-form"
        action="{{ route('admin.products.store') }}"
        method="POST"
        enctype="multipart/form-data"
        novalidate
    >
        @csrf
        @include('admin.products._form')
    </form>

</div>

@endsection

@push('styles')
<style>
.products-page{display:flex;flex-direction:column;gap:20px}
.page-top{display:flex;align-items:center;justify-content:space-between;gap:15px}
.page-top h2{margin:0 0 7px;color:#233b62;font-size:17px}
.page-top p{margin:0;color:#929baa;font-size:12px}
.back-products-btn{display:inline-flex;align-items:center;justify-content:center;min-height:40px;padding:0 14px;border:1px solid #e4e8ef;border-radius:8px;background:#fff;color:#53647f;text-decoration:none;font-size:11px;font-weight:600;white-space:nowrap}
.back-products-btn:hover{background:#f7f8fa}
.product-validation-alert{padding:13px 16px;border:1px solid #f2c6c2;border-radius:9px;background:#fff4f3;color:#a33b35;font-size:11px;line-height:1.9}
.product-validation-alert ul{margin:7px 0 0;padding-right:18px}
#product-form{width:100%;margin:0}
@media(max-width:600px){.page-top{align-items:flex-start;flex-direction:column}.back-products-btn{width:100%}}
</style>
@endpush
