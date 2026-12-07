
@extends('site.layouts.app')

@section('title', 'تسویه حساب | Kima Pet')

@section('content')
@php
    $productTotal = (int) $data['total'];
    $productSavings = (int) ($data['savings'] ?? 0);
    $originalSubtotal = $productTotal + $productSavings;
@endphp

<main class="wrap">
    <section class="checkout-page">

        <div class="checkout-steps">
            <div class="checkout-step active">۱. آدرس و ارسال</div>
            <div class="checkout-step">۲. پرداخت</div>
            <div class="checkout-step">۳. تأیید سفارش</div>
        </div>

        <form id="checkoutForm" class="checkout-layout">

            <div class="checkout-col">

                {{-- آدرس تحویل --}}
                <div class="checkout-card">
                    <h3>
                        <span>📍 آدرس تحویل</span>
                        <button type="button" class="add-new" id="checkoutAddrAddNew">
                            + آدرس جدید
                        </button>
                    </h3>

                    <div class="addr-options" id="checkoutAddrOptions">
                        @forelse($addresses as $addr)
                            <label class="addr-option {{ $addr->is_default ? 'selected' : '' }}">
                                <input
                                    type="radio"
                                    name="address_id"
                                    value="{{ $addr->id }}"
                                    {{ $addr->is_default ? 'checked' : '' }}
                                >

                                <div class="addr-header">
                                    <b>{{ $addr->title ?: 'آدرس' }}</b>

                                    @if($addr->is_default)
                                        <span class="addr-badge">پیش‌فرض</span>
                                    @endif
                                </div>

                                <div class="addr-text">
                                    {{ $addr->recipient_name }}
                                    ·
                                    {{ $addr->recipient_mobile }}
                                    <br>
                                    {{ $addr->province }}، {{ $addr->city }}، {{ $addr->address }}

                                    @if($addr->postal_code)
                                        <br>
                                        کد پستی: {{ $addr->postal_code }}
                                    @endif
                                </div>
                            </label>
                        @empty
                            <div class="checkout-no-address" id="checkoutNoAddress">
                                هنوز آدرسی ثبت نکرده‌اید.
                                برای ادامه، یک آدرس جدید اضافه کنید.
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- روش ارسال --}}
                <div class="checkout-card">
                    <h3><span>🚚 روش ارسال</span></h3>

                    <div class="shipping-options">
                        @foreach($shipMethods as $i => $m)
                            <label class="shipping-option {{ $i === 0 ? 'selected' : '' }}">
                                <input
                                    type="radio"
                                    name="shipping_key"
                                    value="{{ $m['key'] }}"
                                    {{ $i === 0 ? 'checked' : '' }}
                                >

                                <div>
                                    <div class="name">{{ $m['name'] }}</div>
                                    <div class="note">{{ $m['note'] }}</div>
                                </div>

                                <div
                                    class="cost {{ (int) $m['cost'] === 0 ? 'free' : '' }}"
                                    data-ship-cost="{{ (int) $m['cost'] }}"
                                >
                                    {{ (int) $m['cost'] === 0
                                        ? 'رایگان'
                                        : number_format($m['cost']) . ' ' . $currency }}
                                </div>
                            </label>
                        @endforeach
                    </div>

                    @if($freeRemaining > 0)
                        <p style="margin-top:10px;font-size:11px;color:var(--orange);font-weight:700">
                            💡 با {{ number_format($freeRemaining) }} {{ $currency }}
                            خرید بیشتر، ارسال رایگان می‌شود.
                        </p>
                    @endif
                </div>

                {{-- روش پرداخت --}}
                <div class="checkout-card">
                    <h3><span>💳 روش پرداخت</span></h3>

                    <div class="payment-options">
                        @foreach($payments as $key => $label)
                            <label class="payment-option {{ $loop->first ? 'selected' : '' }}">
                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="{{ $key }}"
                                    {{ $loop->first ? 'checked' : '' }}
                                >

                                <div class="icon">
                                    {{ $key === 'online' ? '🌐' : '💵' }}
                                </div>

                                <div class="label">{{ $label }}</div>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- یادداشت سفارش --}}
                <div class="checkout-card">
                    <h3><span>📝 یادداشت سفارش</span></h3>

                    <textarea
                        name="customer_note"
                        rows="3"
                        maxlength="500"
                        placeholder="اگر نکته‌ای برای ما دارید بنویسید..."
                        style="width:100%;padding:10px 13px;border:1px solid var(--line);border-radius:10px;font:inherit;resize:vertical;background:#fff;color:var(--ink)"
                    ></textarea>
                </div>

            </div>

            {{-- خلاصه سفارش --}}
            <aside class="order-summary">
                <h3>📦 خلاصه سفارش</h3>

                <div class="row">
                    <span>مبلغ اولیه محصولات</span>
                    <b>{{ number_format($originalSubtotal) }} {{ $currency }}</b>
                </div>

                @if($productSavings > 0)
                    <div class="row" style="color:#16815d">
                        <span>تخفیف محصولات</span>
                        <b>− {{ number_format($productSavings) }} {{ $currency }}</b>
                    </div>
                @endif

                <div class="row">
                    <span>جمع محصولات</span>
                    <b id="sumProducts">
                        {{ number_format($productTotal) }} {{ $currency }}
                    </b>
                </div>

                {{-- کد تخفیف --}}
                <div class="checkout-coupon">
                    <label for="couponCode">کد تخفیف دارید؟</label>

                    <div class="checkout-coupon-input">
                        <input
                            type="text"
                            id="couponCode"
                            placeholder="کد تخفیف را وارد کنید"
                            maxlength="50"
                            autocomplete="off"
                        >

                        <button type="button" id="applyCouponBtn">
                            اعمال کد
                        </button>
                    </div>

                    <div id="couponMessage" role="status"></div>

                    <div id="appliedCouponBox" style="display:none">
                        <div>
                            <span>کد تخفیف اعمال‌شده:</span>
                            <strong id="appliedCouponCode"></strong>
                        </div>

                        <button type="button" id="removeCouponBtn">
                            حذف کد
                        </button>
                    </div>
                </div>

                <div class="row" id="couponDiscountRow" style="display:none;color:#16815d">
                    <span>تخفیف کد تخفیف</span>
                    <b id="sumCouponDiscount">۰</b>
                </div>

                <div class="row">
                    <span>هزینه ارسال</span>
                    <b id="sumShipping">—</b>
                </div>

                <div class="row total">
                    <span>مبلغ قابل پرداخت</span>
                    <b id="sumTotal">—</b>
                </div>

                <div
                    class="f-err center"
                    id="checkoutErr"
                    role="alert"
                    style="margin-top:10px;font-size:12px"
                ></div>

                <button type="submit" class="submit-btn" id="payBtn">
                    ثبت سفارش و پرداخت
                </button>

                <p style="margin-top:10px;font-size:11px;color:var(--mut);text-align:center;line-height:1.9">
                    با ثبت سفارش، قوانین و مقررات را می‌پذیرید.
                </p>
            </aside>

        </form>
    </section>
</main>

{{-- مودال افزودن آدرس --}}
<div
    class="modal addr-modal"
    id="checkoutAddrModal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="checkoutAddrModalTitle"
    aria-hidden="true"
    tabindex="-1"
    inert
>
    <button type="button" class="m-x" data-checkout-addr-close aria-label="بستن">
        <svg class="i" viewBox="0 0 24 24">
            <path d="m6 6 12 12M18 6 6 18"/>
        </svg>
    </button>

    <div class="m-body">
        <form id="checkoutAddrForm" novalidate>

            <h3 id="checkoutAddrModalTitle" style="text-align:right;margin-bottom:18px">
                📍 افزودن آدرس جدید
            </h3>

            <div class="grid2">
                <div class="fld">
                    <label for="checkoutAddrTitle">عنوان (اختیاری)</label>
                    <div class="field-box rtl">
                        <input id="checkoutAddrTitle" type="text" maxlength="50" placeholder="خانه، محل کار">
                    </div>
                </div>

                <div class="fld">
                    <label for="checkoutAddrMobile">موبایل گیرنده</label>
                    <div class="field-box">
                        <input id="checkoutAddrMobile" type="tel" inputmode="numeric" maxlength="11" placeholder="09xxxxxxxxx">
                    </div>
                </div>
            </div>

            <div class="fld" style="margin-top:10px">
                <label for="checkoutAddrName">نام گیرنده</label>
                <div class="field-box rtl">
                    <input id="checkoutAddrName" type="text" maxlength="100">
                </div>
            </div>

            <div class="grid2" style="margin-top:10px">
                <div class="fld">
                    <label for="checkoutAddrProvince">استان</label>
                    <div class="field-box rtl">
                        <input id="checkoutAddrProvince" type="text" maxlength="50" placeholder="تهران">
                    </div>
                </div>

                <div class="fld">
                    <label for="checkoutAddrCity">شهر</label>
                    <div class="field-box rtl">
                        <input id="checkoutAddrCity" type="text" maxlength="50" placeholder="تهران">
                    </div>
                </div>
            </div>

            <div class="fld" style="margin-top:10px">
                <label for="checkoutAddrPostal">کد پستی (اختیاری)</label>
                <div class="field-box">
                    <input id="checkoutAddrPostal" type="text" inputmode="numeric" maxlength="10" placeholder="1234567890">
                </div>
            </div>

            <div class="fld" style="margin-top:10px">
                <label for="checkoutAddrAddress">آدرس کامل</label>
                <div class="field-box textarea-box rtl">
                    <textarea id="checkoutAddrAddress" rows="3" maxlength="500"></textarea>
                </div>
            </div>

            <label class="addr-default-toggle" style="margin-top:12px">
                <input type="checkbox" id="checkoutAddrDefault">
                <span>این آدرس پیش‌فرض باشد</span>
            </label>

            <div class="f-err center" id="checkoutAddrError" role="alert" style="margin-top:8px;font-size:12px"></div>

            <button type="submit" class="m-btn" id="checkoutAddrSave" style="margin-top:12px">
                ذخیره آدرس
            </button>

        </form>
    </div>
</div>

<style>
.checkout-coupon {
    margin:18px 0;
    padding:14px;
    background:#f7f9fc;
    border:1px solid #e8edf4;
    border-radius:13px;
}
.checkout-coupon > label {
    display:block;
    margin-bottom:10px;
    font-size:12px;
    font-weight:800;
    color:#233b62;
}
.checkout-coupon-input {
    display:flex;
    gap:7px;
}
.checkout-coupon-input input {
    min-width:0;
    flex:1;
    height:42px;
    padding:0 11px;
    border:1px solid #dfe5ed;
    border-radius:9px;
    outline:none;
    font:inherit;
    font-size:12px;
    direction:ltr;
    text-align:right;
}
.checkout-coupon-input input:focus {
    border-color:#233b62;
}
.checkout-coupon-input button,
#removeCouponBtn {
    border:0;
    border-radius:9px;
    padding:0 13px;
    background:#233b62;
    color:#fff;
    font:inherit;
    font-size:11px;
    font-weight:800;
    cursor:pointer;
    white-space:nowrap;
}
.checkout-coupon-input button:disabled,
#removeCouponBtn:disabled {
    opacity:.55;
    cursor:not-allowed;
}
#couponMessage {
    margin-top:9px;
    font-size:11px;
    line-height:1.8;
}
#couponMessage.success { color:#16815d; }
#couponMessage.error { color:#c33; }
#appliedCouponBox {
    margin-top:10px;
    padding-top:10px;
    border-top:1px dashed #dce3ed;
    align-items:center;
    justify-content:space-between;
    gap:8px;
    font-size:11px;
}
#appliedCouponBox strong {
    direction:ltr;
    display:inline-block;
    color:#16815d;
    margin-right:5px;
}
#removeCouponBtn {
    height:30px;
    background:#fff0ee;
    color:#c33;
}
</style>

<script>
(function () {
    'use strict';

    const form = document.getElementById('checkoutForm');
    if (!form) return;

    const $ = id => document.getElementById(id);

    const errEl = $('checkoutErr');
    const payBtn = $('payBtn');

    const addrModal = $('checkoutAddrModal');
    const addrForm = $('checkoutAddrForm');
    const addrError = $('checkoutAddrError');
    const addrSave = $('checkoutAddrSave');
    const addrOptions = $('checkoutAddrOptions');

    const overlay = $('mov');
    const API = window.__KIMA__ || {};

    const subtotal = {{ $productTotal }};
    const currency = @json($currency);

    const ADDRESS_STORE_URL = @json(route('auth.addresses.store'));
    const CHECKOUT_STORE_URL = @json(route('site.checkout.store'));
    const COUPON_APPLY_URL = @json(route('site.checkout.coupon.apply'));
    const COUPON_REMOVE_URL = @json(route('site.checkout.coupon.remove'));

    const csrfToken =
        API.csrf ||
        document.querySelector('meta[name="csrf-token"]')?.content ||
        '';

    let appliedCoupon = null;
    let couponDiscount = 0;

    const toEn = value => String(value ?? '')
        .replace(/[۰-۹]/g, digit => '۰۱۲۳۴۵۶۷۸۹'.indexOf(digit))
        .replace(/[٠-٩]/g, digit => '٠١٢٣٤٥٦٧٨٩'.indexOf(digit))
        .replace(/[۰-۹]/g, digit => String('۰۱۲۳۴۵۶۷۸۹'.indexOf(digit)))
        .replace(/[٠-٩]/g, digit => String('٠١٢٣٤٥٦٧٨٩'.indexOf(digit)));

    const formatNumber = value =>
        Number(value || 0).toLocaleString('fa-IR');

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        })[char]);
    }

    function requestHeaders() {
        return {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken
        };
    }

    async function readResponse(response) {
        return await response.json().catch(() => ({}));
    }

    function showError(element, message) {
        element.textContent = message || 'خطایی رخ داده است.';
    }

    function showCouponMessage(message, type) {
        const el = $('couponMessage');
        el.textContent = message || '';
        el.className = type || '';
    }

    // -----------------------------------------
    // محاسبه مبلغ نهایی
    // -----------------------------------------

    function currentShipCost() {
        const checked = form.querySelector('[name="shipping_key"]:checked');
        if (!checked) return 0;

        const costElement = checked.closest('.shipping-option')
            ?.querySelector('[data-ship-cost]');

        return Number(costElement?.dataset.shipCost || 0);
    }

    function refreshTotals() {
        const shipping = currentShipCost();
        const finalTotal = Math.max(0, subtotal - couponDiscount) + shipping;

        $('sumShipping').textContent = shipping === 0
            ? 'رایگان'
            : formatNumber(shipping) + ' ' + currency;

        $('sumTotal').textContent =
            formatNumber(finalTotal) + ' ' + currency;

        $('sumProducts').textContent =
            formatNumber(subtotal) + ' ' + currency;

        $('couponDiscountRow').style.display =
            couponDiscount > 0 ? 'flex' : 'none';

        $('sumCouponDiscount').textContent =
            '− ' + formatNumber(couponDiscount) + ' ' + currency;
    }

    // -----------------------------------------
    // انتخاب آدرس، ارسال و پرداخت
    // -----------------------------------------

    form.addEventListener('change', function (event) {
        const radio = event.target;

        if (!radio.matches(
            '[name="address_id"], [name="shipping_key"], [name="payment_method"]'
        )) return;

        const parentSelector = {
            address_id: '.addr-option',
            shipping_key: '.shipping-option',
            payment_method: '.payment-option'
        }[radio.name];

        form.querySelectorAll(parentSelector).forEach(item => {
            item.classList.remove('selected');
        });

        radio.closest(parentSelector)?.classList.add('selected');

        if (radio.name === 'shipping_key') refreshTotals();
    });

    refreshTotals();

    // -----------------------------------------
    // اعمال کد تخفیف
    // -----------------------------------------

    $('applyCouponBtn').addEventListener('click', async function () {
        const code = $('couponCode').value.trim().toUpperCase();

        if (!code) {
            showCouponMessage('ابتدا کد تخفیف را وارد کنید.', 'error');
            return;
        }

        const button = this;
        button.disabled = true;
        button.textContent = 'در حال بررسی...';

        try {
            const response = await fetch(COUPON_APPLY_URL, {
                method: 'POST',
                credentials: 'same-origin',
                headers: requestHeaders(),
                body: JSON.stringify({ code })
            });

            const result = await readResponse(response);

            if (!response.ok || !result.ok) {
                appliedCoupon = null;
                couponDiscount = 0;
                $('appliedCouponBox').style.display = 'none';
                showCouponMessage(result.message || 'کد تخفیف معتبر نیست.', 'error');
                refreshTotals();
                return;
            }

            appliedCoupon = result.coupon;
            couponDiscount = Number(result.discount_amount || 0);

            $('appliedCouponCode').textContent = appliedCoupon.code;
            $('appliedCouponBox').style.display = 'flex';
            $('couponCode').value = appliedCoupon.code;

            showCouponMessage(
                result.message || 'کد تخفیف اعمال شد.',
                'success'
            );

            refreshTotals();

        } catch (error) {
            console.error(error);
            showCouponMessage('ارتباط با سرور برقرار نشد.', 'error');
        } finally {
            button.disabled = false;
            button.textContent = 'اعمال کد';
        }
    });

    $('couponCode').addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            $('applyCouponBtn').click();
        }
    });

    // -----------------------------------------
    // حذف کد تخفیف
    // -----------------------------------------

    $('removeCouponBtn').addEventListener('click', async function () {
        this.disabled = true;

        try {
            const response = await fetch(COUPON_REMOVE_URL, {
                method: 'POST',
                credentials: 'same-origin',
                headers: requestHeaders(),
                body: JSON.stringify({})
            });

            const result = await readResponse(response);

            if (!response.ok || !result.ok) {
                showCouponMessage(result.message || 'حذف کد تخفیف انجام نشد.', 'error');
                return;
            }

            appliedCoupon = null;
            couponDiscount = 0;

            $('couponCode').value = '';
            $('appliedCouponBox').style.display = 'none';

            showCouponMessage('کد تخفیف حذف شد.', 'success');
            refreshTotals();

        } catch (error) {
            console.error(error);
            showCouponMessage('ارتباط با سرور برقرار نشد.', 'error');
        } finally {
            this.disabled = false;
        }
    });

    // -----------------------------------------
    // مودال آدرس
    // -----------------------------------------

    function openAddressModal() {
        addrForm.reset();
        addrError.textContent = '';

        addrSave.disabled = false;
        addrSave.textContent = 'ذخیره آدرس';

        addrModal.classList.add('open');
        addrModal.removeAttribute('inert');
        addrModal.setAttribute('aria-hidden', 'false');

        overlay?.classList.add('on');
        document.body.classList.add('lock');

        addrModal.focus({ preventScroll: true });
    }

    function closeAddressModal() {
        addrModal.classList.remove('open');
        addrModal.setAttribute('inert', '');
        addrModal.setAttribute('aria-hidden', 'true');

        const anotherModalOpen = document.querySelector(
            '.modal.open:not(#checkoutAddrModal)'
        );

        if (!anotherModalOpen) {
            overlay?.classList.remove('on');
            document.body.classList.remove('lock');
        }
    }

    $('checkoutAddrAddNew')?.addEventListener('click', openAddressModal);

    addrModal.querySelectorAll('[data-checkout-addr-close]').forEach(button => {
        button.addEventListener('click', closeAddressModal);
    });

    overlay?.addEventListener('click', function () {
        if (addrModal.classList.contains('open')) closeAddressModal();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && addrModal.classList.contains('open')) {
            closeAddressModal();
        }
    });

    // -----------------------------------------
    // نرمال‌سازی موبایل و کد پستی
    // -----------------------------------------

    const mobileInput = $('checkoutAddrMobile');
    const postalInput = $('checkoutAddrPostal');

    mobileInput.addEventListener('input', function () {
        this.value = toEn(this.value).replace(/\D/g, '').slice(0, 11);
    });

    postalInput.addEventListener('input', function () {
        this.value = toEn(this.value).replace(/\D/g, '').slice(0, 10);
    });

    // -----------------------------------------
    // نمایش آدرس تازه ذخیره‌شده
    // -----------------------------------------

    function renderNewAddress(address) {
        if (!address || !address.id) {
            throw new Error('اطلاعات آدرس برگشتی معتبر نیست.');
        }

        $('checkoutNoAddress')?.remove();

        const isDefault =
            address.is_default === true ||
            Number(address.is_default) === 1;

        if (isDefault) {
            addrOptions.querySelectorAll('.addr-option').forEach(option => {
                option.querySelector('.addr-badge')?.remove();
            });
        }

        addrOptions.querySelectorAll('.addr-option').forEach(option => {
            option.classList.remove('selected');

            const radio = option.querySelector('[name="address_id"]');
            if (radio) radio.checked = false;
        });

        const label = document.createElement('label');
        label.className = 'addr-option selected';

        label.innerHTML = `
            <input type="radio" name="address_id" value="${Number(address.id)}" checked>

            <div class="addr-header">
                <b>${escapeHtml(address.title || 'آدرس')}</b>
                ${isDefault ? '<span class="addr-badge">پیش‌فرض</span>' : ''}
            </div>

            <div class="addr-text">
                ${escapeHtml(address.recipient_name)}
                · ${escapeHtml(address.recipient_mobile)}
                <br>
                ${escapeHtml(address.province)}، ${escapeHtml(address.city)}، ${escapeHtml(address.address)}
                ${address.postal_code ? '<br>کد پستی: ' + escapeHtml(address.postal_code) : ''}
            </div>
        `;

        addrOptions.appendChild(label);
        label.querySelector('[name="address_id"]').checked = true;
    }

    // -----------------------------------------
    // ذخیره آدرس
    // -----------------------------------------

    addrForm.addEventListener('submit', async function (event) {
        event.preventDefault();
        addrError.textContent = '';

        const payload = {
            title: $('checkoutAddrTitle').value.trim() || null,
            recipient_name: $('checkoutAddrName').value.trim(),
            recipient_mobile: toEn(mobileInput.value).trim(),
            province: $('checkoutAddrProvince').value.trim(),
            city: $('checkoutAddrCity').value.trim(),
            postal_code: toEn(postalInput.value).trim() || null,
            address: $('checkoutAddrAddress').value.trim(),
            is_default: $('checkoutAddrDefault').checked
        };

        if (!payload.recipient_name) return showError(addrError, 'نام گیرنده الزامی است.');
        if (!/^09\d{9}$/.test(payload.recipient_mobile)) return showError(addrError, 'شماره موبایل معتبر نیست.');
        if (!payload.province) return showError(addrError, 'استان الزامی است.');
        if (!payload.city) return showError(addrError, 'شهر الزامی است.');
        if (!payload.address) return showError(addrError, 'آدرس کامل الزامی است.');

        if (payload.postal_code && !/^\d{10}$/.test(payload.postal_code)) {
            return showError(addrError, 'کد پستی باید ۱۰ رقم باشد.');
        }

        addrSave.disabled = true;
        addrSave.textContent = 'در حال ذخیره...';

        try {
            const response = await fetch(ADDRESS_STORE_URL, {
                method: 'POST',
                credentials: 'same-origin',
                headers: requestHeaders(),
                body: JSON.stringify(payload)
            });

            const result = await readResponse(response);

            if (!response.ok || !result.ok || !result.address) {
                const validationMessage = result.errors
                    ? Object.values(result.errors).flat()[0]
                    : null;

                showError(
                    addrError,
                    validationMessage || result.message || 'ذخیره آدرس ناموفق بود.'
                );
                return;
            }

            renderNewAddress(result.address);
            closeAddressModal();

            if (typeof window.__KIMA_SHOW_TOAST === 'function') {
                window.__KIMA_SHOW_TOAST('آدرس با موفقیت ثبت شد.');
            }

        } catch (error) {
            console.error(error);
            showError(addrError, error.message || 'خطای شبکه. دوباره تلاش کنید.');
        } finally {
            addrSave.disabled = false;
            addrSave.textContent = 'ذخیره آدرس';
        }
    });

    // -----------------------------------------
    // ثبت سفارش
    // -----------------------------------------

    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        errEl.textContent = '';

        const formData = new FormData(form);

        const addressId = formData.get('address_id');

        const payload = {
            address_id: addressId ? Number(addressId) : null,
            shipping_key: formData.get('shipping_key'),
            payment_method: formData.get('payment_method'),
            customer_note: String(formData.get('customer_note') || '').trim() || null,
            coupon_code: appliedCoupon ? appliedCoupon.code : null
        };

        if (!payload.address_id) return showError(errEl, 'لطفاً ابتدا یک آدرس ثبت و انتخاب کنید.');
        if (!payload.shipping_key) return showError(errEl, 'لطفاً روش ارسال را انتخاب کنید.');
        if (!payload.payment_method) return showError(errEl, 'لطفاً روش پرداخت را انتخاب کنید.');

        payBtn.disabled = true;
        payBtn.textContent = 'در حال ثبت سفارش...';

        try {
            const response = await fetch(CHECKOUT_STORE_URL, {
                method: 'POST',
                credentials: 'same-origin',
                headers: requestHeaders(),
                body: JSON.stringify(payload)
            });

            const result = await readResponse(response);

            if (!response.ok || !result.ok) {
                const validationMessage = result.errors
                    ? Object.values(result.errors).flat()[0]
                    : null;

                showError(
                    errEl,
                    validationMessage || result.message || 'ثبت سفارش ناموفق بود.'
                );
                return;
            }

            if (result.redirect) {
                window.location.assign(result.redirect);
                return;
            }

            showError(errEl, 'سفارش ثبت شد، اما آدرس ادامه پرداخت دریافت نشد.');

        } catch (error) {
            console.error(error);
            showError(errEl, 'خطای شبکه. لطفاً دوباره تلاش کنید.');
        } finally {
            payBtn.disabled = false;
            payBtn.textContent = 'ثبت سفارش و پرداخت';
        }
    });

})();
</script>
@endsection
