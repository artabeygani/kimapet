
@php
    $currentCustomer = auth('customer')->user();

    $userPayload = $currentCustomer ? [
        'phone'  => $currentCustomer->mobile,
        'name'   => $currentCustomer->name,
        'email'  => $currentCustomer->email,
        'joined' => optional($currentCustomer->created_at)->getTimestampMs(),
    ] : null;
@endphp

<script>
window.__KIMA__ = {
    csrf: @json(csrf_token()),

    user: @json($userPayload),

    routes: {
        home:             @json(route('site.home')),
        products:         @json(route('site.products.index')),

        otpSend:          @json(route('auth.otp.send')),
        otpVerify:        @json(route('auth.otp.verify')),
        logout:           @json(route('auth.logout')),
        profile:          @json(route('auth.profile')),

        addressesIndex:   @json(route('auth.addresses.index')),
        addressesStore:   @json(route('auth.addresses.store')),
        addressesUpdate:  @json(route('auth.addresses.update', ['address' => '__ID__'])),
        addressesDelete:  @json(route('auth.addresses.destroy', ['address' => '__ID__'])),
        addressesDefault: @json(route('auth.addresses.default', ['address' => '__ID__'])),

        cartIndex:        @json(route('site.cart.index')),
        cartAdd:          @json(route('site.cart.add')),
        cartUpdate:       @json(route('site.cart.update')),
        cartRemove:       @json(route('site.cart.remove')),

        checkout:         @json(route('site.checkout.index')),
        checkoutStore:    @json(route('site.checkout.store')),
    }
};
</script>

<script
    src="{{ asset('site/js/app.js') }}?v={{ filemtime(public_path('site/js/app.js')) }}"
    defer
></script>
@stack('scripts')