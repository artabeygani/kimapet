
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#F7F5F5">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Kima Pet | فروشگاه تخصصی حیوانات خانگی')</title>

    <meta name="description" content="@yield('description', 'خرید غذای حیوانات خانگی، اسباب‌بازی، قلاده و محصولات مراقبتی سگ و گربه از Kima Pet.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('site/css/app.css') }}">

    {{-- استایل‌های اختصاصی هر صفحه --}}
    @stack('styles')
</head>
