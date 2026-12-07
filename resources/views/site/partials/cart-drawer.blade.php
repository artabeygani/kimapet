
<aside
    class="cart cart-modal"
    id="cart"
    role="dialog"
    aria-modal="true"
    aria-label="سبد خرید"
    aria-hidden="true"
    tabindex="-1"
    inert
>
    <div class="cart-modal-header">
        <div class="cart-modal-title">
            <span class="cart-modal-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M3 3h2l2.2 11.2a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 1.9-1.4L22 8H6"/>
                    <circle cx="10" cy="20" r="1"/>
                    <circle cx="18" cy="20" r="1"/>
                </svg>
            </span>

            <div>
                <h3>سبد خرید شما</h3>
                <span>محصولات انتخاب‌شده</span>
            </div>
        </div>

        <button
            type="button"
            id="cx"
            class="cart-modal-close"
            aria-label="بستن سبد خرید"
        >
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="m6 6 12 12M18 6 6 18"/>
            </svg>
        </button>
    </div>

    <div class="cart-modal-shipping">
        <div class="free" id="free" hidden></div>
    </div>

    <div class="ci cart-modal-items" id="ci">
        <div class="cart-loading">
            در حال دریافت سبد خرید...
        </div>
    </div>

    <div class="cf cart-modal-footer" id="cf" hidden>
        <div class="cart-modal-total-row">
            <span>جمع کل پس از تخفیف</span>
            <strong id="tot">۰ تومان</strong>
        </div>

        <div
            class="cart-modal-saving-row tot saving"
            id="savingRow"
        >
            <span>مجموع صرفه‌جویی</span>
            <strong id="savingTotal">۰ تومان</strong>
        </div>

        <a
            class="go2 cart-modal-checkout"
            href="{{ url('/checkout') }}"
        >
            <span>ادامه و ثبت سفارش</span>

            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="m15 18-6-6 6-6"/>
            </svg>
        </a>

        <button
            type="button"
            class="cc cart-modal-continue"
            id="cc"
        >
            ادامه خرید
        </button>
    </div>
</aside>
