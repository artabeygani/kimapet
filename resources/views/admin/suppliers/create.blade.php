
@extends('admin.layouts.app')

@section('title', 'افزودن تأمین‌کننده')
@section('page-title', 'افزودن تأمین‌کننده')

@section('content')

<div style="max-width:950px;margin:auto;direction:rtl;">

    <div style="margin-bottom:18px;">
        <a href="{{ route('admin.suppliers.index') }}"
           style="color:#64748b;text-decoration:none;font-size:13px;">
            ← بازگشت به تأمین‌کنندگان
        </a>
    </div>

    <div style="background:#fff;border:1px solid #e8edf3;border-radius:14px;padding:24px;">

        <div style="margin-bottom:22px;">
            <h3 style="margin:0 0 7px;color:#233b62;font-size:18px;">
                اطلاعات تأمین‌کننده جدید
            </h3>

            <p style="margin:0;color:#94a3b8;font-size:12px;">
                اطلاعات تماس و مشخصات تأمین‌کننده را وارد کنید.
            </p>
        </div>

        <form action="{{ route('admin.suppliers.store') }}" method="POST">
            @csrf

            @include('admin.suppliers._form')

        </form>

    </div>
</div>

@endsection
