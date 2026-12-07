<!DOCTYPE html>
<html lang="fa" dir="rtl">

@include('site.partials.head')

<body>

@include('site.partials.svg-symbols')
@include('site.partials.header')

@yield('content')

@include('site.partials.footer')

{{-- Overlays --}}
<div class="ov" id="ov"></div>
@include('site.partials.cart-drawer')

<div class="sov" id="sov"></div>
@include('site.partials.search-panel')

<div class="mov" id="mov"></div>
@include('site.partials.login-modal')
@include('site.partials.account-modal')

@include('site.partials.toast')

@include('site.partials.scripts')

</body>
</html>