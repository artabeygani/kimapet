
@extends('admin.layouts.app')

@section('title', 'ایجاد مقاله')
@section('header', 'افزودن مقاله جدید')

@section('content')

<div class="post-create-page" dir="rtl">

    <div class="post-page-heading">
        <div>
            <h2>ایجاد مقاله جدید</h2>
            <p>مقاله جدید وبلاگ پینوپت را بنویس و تنظیمات انتشار آن را مشخص کن.</p>
        </div>

        <a href="{{ route('admin.posts.index') }}">بازگشت به مقالات ←</a>
    </div>

    @if($errors->any())
        <div class="post-form-errors">
            <strong>لطفاً موارد زیر را بررسی کن:</strong>
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.posts.store') }}"
          method="POST"
          id="postForm">

        @csrf

        @include('admin.posts._form')

    </form>

</div>

<style>
.post-create-page{direction:rtl}
.post-page-heading{display:flex;align-items:center;justify-content:space-between;gap:15px;margin-bottom:20px}
.post-page-heading h2{font-size:20px;margin:0 0 7px;color:#233b62}
.post-page-heading p{font-size:12px;color:#8994a5;margin:0}
.post-page-heading>a{font-size:12px;color:#f05a28;text-decoration:none}
.post-form-errors{background:#fff0f0;color:#b93838;border:1px solid #f5dada;border-radius:9px;padding:13px 16px;margin-bottom:18px;font-size:12px;line-height:2}
@media(max-width:600px){.post-page-heading{align-items:flex-start;flex-direction:column}}
</style>

@endsection
