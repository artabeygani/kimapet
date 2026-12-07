
@extends('admin.layouts.app')

@section('title', 'ثبت سفارش جدید')
@section('page-title', 'ثبت سفارش جدید')

@section('content')

<style>
    .order-create {
        direction: rtl;
        max-width: 1100px;
        margin: auto;
    }

    .oc-card {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 18px;
    }

    .oc-heading {
        color: #233b62;
        font-size: 15px;
        font-weight: 700;
        margin: 0 0 18px;
        padding-bottom: 13px;
        border-bottom: 1px solid #edf0f4;
    }

    .oc-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .oc-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .oc-field.full {
        grid-column: 1 / -1;
    }

    .oc-field label {
        font-size: 12px;
        font-weight: 600;
        color: #34445c;
    }

    .oc-field input,
    .oc-field select,
    .oc-field textarea {
        width: 100%;
        box-sizing: border-box;
        border: 1px solid #dfe5ed;
        border-radius: 9px;
        padding: 11px 12px;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        background: #fff;
    }

    .oc-field input:focus,
    .oc-field select:focus,
    .oc-field textarea:focus {
        border-color: #233b62;
        box-shadow: 0 0 0 3px rgba(35,59,98,.07);
    }

    .oc-field textarea {
        min-height: 85px;
        resize: vertical;
    }

    .oc-items {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .oc-item {
        display: grid;
        grid-template-columns: 2fr 1.4fr .7fr 1fr auto;
        align-items: end;
        gap: 10px;
        padding: 14px;
        background: #f8fafc;
        border: 1px solid #edf0f4;
        border-radius: 11px;
    }

    .oc-item .oc-field label {
        font-size: 11px;
    }

    .oc-remove {
        width: 40px;
        height: 40px;
        border: 0;
        border-radius: 9px;
        background: #fff0ee;
        color: #d94a3a;
        font-size: 20px;
        cursor: pointer;
    }

    .oc-add {
        border: 1px dashed #b8c5d6;
        background: #f8fafc;
        color: #233b62;
        padding: 12px;
        border-radius: 9px;
        font-family: inherit;
        font-weight: 600;
        cursor: pointer;
        margin-top: 12px;
        width: 100%;
    }

    .oc-summary {
        background: #f7f9fc;
        border-radius: 11px;
        padding: 17px;
    }

    .oc-summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 9px 0;
        font-size: 13px;
        color: #64748b;
    }

    .oc-summary-row.total {
        border-top: 1px solid #dfe5ed;
        margin-top: 8px;
        padding-top: 16px;
        color: #233b62;
        font-weight: 800;
        font-size: 17px;
    }

    .oc-summary input {
        width: 125px;
        padding: 8px;
        border: 1px solid #dfe5ed;
        border-radius: 8px;
        font-family: inherit;
        direction: ltr;
        text-align: left;
    }

    .oc-actions {
        display: flex;
        justify-content: flex-start;
        gap: 10px;
        margin-top: 20px;
    }

    .oc-submit,
    .oc-cancel {
        padding: 12px 22px;
        border-radius: 9px;
        border: 0;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .oc-submit {
        background: #233b62;
        color: #fff;
    }

    .oc-cancel {
        background: #f1f4f8;
        color: #34445c;
    }

    .oc-error {
        color: #dc3545;
        font-size: 11px;
    }

    @media(max-width:800px) {
        .oc-item {
            grid-template-columns: 1fr 1fr;
        }

        .oc-item .oc-remove {
            width: 100%;
        }
    }

    @media(max-width:600px) {
        .oc-card { padding: 14px; }
        .oc-grid { grid-template-columns: 1fr; }
        .oc-field.full { grid-column: auto; }
        .oc-item { grid-template-columns: 1fr; }
        .oc-actions { flex-direction: column; }
        .oc-actions button,
        .oc-actions a { text-align: center; }
    }
</style>

<div class="order-create">

    <div style="margin-bottom:18px;">
        <a href="{{ route('admin.orders.index') }}"
           style="font-size:13px;color:#64748b;text-decoration:none;">
            ← بازگشت به سفارش‌ها
        </a>
    </div>

    @if($errors->any())
        <div style="background:#fff0ee;color:#c0392b;padding:14px;border-radius:9px;margin-bottom:18px;font-size:13px;">
            <strong>لطفاً موارد زیر را بررسی کنید:</strong>
            <ul style="margin:8px 0 0;padding-right:20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.orders.store') }}" method="POST" id="orderForm">
        @csrf

        <div class="oc-card">
            <h3 class="oc-heading">اطلاعات مشتری</h3>

            <div class="oc-grid">

                <div class="oc-field">
                    <label>نام و نام خانوادگی مشتری *</label>
                    <input type="text"
                           name="customer_name"
                           value="{{ old('customer_name') }}"
                           placeholder="نام مشتری"
                           required>
                </div>

                <div class="oc-field">
                    <label>شماره موبایل مشتری *</label>
                    <input type="text"
                           name="customer_mobile"
                           value="{{ old('customer_mobile') }}"
                           placeholder="09xxxxxxxxx"
                           dir="ltr"
                           required>
                </div>

                <div class="oc-field">
                    <label>ایمیل</label>
                    <input type="email"
                           name="customer_email"
                           value="{{ old('customer_email') }}"
                           placeholder="example@email.com"
                           dir="ltr">
                </div>

            </div>
        </div>

        <div class="oc-card">
            <h3 class="oc-heading">اطلاعات گیرنده و ارسال</h3>

            <div class="oc-grid">

                <div class="oc-field">
                    <label>نام گیرنده</label>
                    <input type="text"
                           name="recipient_name"
                           value="{{ old('recipient_name') }}"
                           placeholder="در صورت تفاوت با مشتری">
                </div>

                <div class="oc-field">
                    <label>موبایل گیرنده</label>
                    <input type="text"
                           name="recipient_mobile"
                           value="{{ old('recipient_mobile') }}"
                           placeholder="شماره تماس گیرنده"
                           dir="ltr">
                </div>

                <div class="oc-field">
                    <label>استان</label>
                    <input type="text" name="province"
                           value="{{ old('province') }}"
                           placeholder="استان">
                </div>

                <div class="oc-field">
                    <label>شهر</label>
                    <input type="text" name="city"
                           value="{{ old('city') }}"
                           placeholder="شهر">
                </div>

                <div class="oc-field full">
                    <label>آدرس کامل</label>
                    <textarea name="shipping_address"
                              placeholder="آدرس کامل محل تحویل سفارش...">{{ old('shipping_address') }}</textarea>
                </div>

                <div class="oc-field">
                    <label>کد پستی</label>
                    <input type="text" name="postal_code"
                           value="{{ old('postal_code') }}"
                           placeholder="کد پستی"
                           dir="ltr">
                </div>

            </div>
        </div>

        <div class="oc-card">
            <h3 class="oc-heading">محصولات سفارش</h3>

            <div class="oc-items" id="orderItems">

                <div class="oc-item">
                    <div class="oc-field">
                        <label>محصول</label>
                        <select class="product-select">
                            <option value="">انتخاب محصول</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="oc-field">
                        <label>تنوع محصول</label>
                        <select name="items[0][variant_id]" class="variant-select" required>
                            <option value="">ابتدا محصول را انتخاب کنید</option>
                        </select>
                    </div>

                    <div class="oc-field">
                        <label>تعداد</label>
                        <input type="number"
                               name="items[0][quantity]"
                               class="quantity-input"
                               value="1"
                               min="1"
                               required>
                    </div>

                    <div class="oc-field">
                        <label>قیمت واحد</label>
                        <input type="text" class="unit-price" value="—" readonly>
                    </div>

                    <button type="button" class="oc-remove" title="حذف محصول">×</button>
                </div>

            </div>

            <button type="button" class="oc-add" id="addOrderItem">
                + افزودن محصول دیگر
            </button>
        </div>

        <div class="oc-card">
            <h3 class="oc-heading">مبالغ سفارش</h3>

            <div class="oc-summary">

                <div class="oc-summary-row">
                    <span>جمع محصولات</span>
                    <strong id="subtotalText">۰ تومان</strong>
                </div>

                <div class="oc-summary-row">
                    <span>تخفیف (تومان)</span>
                    <input type="number"
                           name="discount_amount"
                           id="discountInput"
                           min="0"
                           step="1"
                           value="{{ old('discount_amount', 0) }}">
                </div>

                <div class="oc-summary-row">
                    <span>هزینه ارسال (تومان)</span>
                    <input type="number"
                           name="shipping_amount"
                           id="shippingInput"
                           min="0"
                           step="1"
                           value="{{ old('shipping_amount', 0) }}">
                </div>

                <div class="oc-summary-row total">
                    <span>مبلغ نهایی</span>
                    <strong id="totalText">۰ تومان</strong>
                </div>

            </div>
        </div>

        <div class="oc-card">
            <h3 class="oc-heading">اطلاعات پرداخت</h3>

            <div class="oc-grid">

                <div class="oc-field">
                    <label>وضعیت پرداخت *</label>
                    <select name="payment_status" id="paymentStatus" required>
                        <option value="unpaid" @selected(old('payment_status', 'unpaid') === 'unpaid')>
                            پرداخت نشده
                        </option>
                        <option value="paid" @selected(old('payment_status') === 'paid')>
                            پرداخت شده
                        </option>
                    </select>
                </div>

                <div class="oc-field">
                    <label>روش پرداخت</label>
                    <select name="payment_method" id="paymentMethod">
                        <option value="">انتخاب روش پرداخت</option>
                        <option value="online">پرداخت آنلاین</option>
                        <option value="cash">نقدی</option>
                        <option value="card_to_card">کارت به کارت</option>
                        <option value="bank_transfer">واریز بانکی</option>
                        <option value="cod">پرداخت در محل</option>
                    </select>
                </div>

                <div class="oc-field full">
                    <label>یادداشت مشتری</label>
                    <textarea name="customer_note">{{ old('customer_note') }}</textarea>
                </div>

                <div class="oc-field full">
                    <label>یادداشت مدیر</label>
                    <textarea name="admin_note">{{ old('admin_note') }}</textarea>
                </div>

            </div>
        </div>

        <div class="oc-actions">
            <button type="submit" class="oc-submit">
                ثبت سفارش
            </button>

            <a href="{{ route('admin.orders.index') }}" class="oc-cancel">
                انصراف
            </a>
        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const products = {{ Illuminate\Support\Js::from(
    $products->map(function ($product) {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'variants' => $product->variants->map(function ($variant) {
                $price = (
                    $variant->sale_price !== null &&
                    $variant->sale_price > 0 &&
                    $variant->sale_price < $variant->price
                ) ? $variant->sale_price : $variant->price;

                return [
                    'id' => $variant->id,
                    'name' => $variant->name,
                    'sku' => $variant->sku,
                    'price' => (float) $price,
                    'stock' => (int) $variant->stock,
                    'purchase_limit' => $variant->purchase_limit,
                ];
            })->values(),
        ];
    })->values()
) }};

    const itemsContainer = document.getElementById('orderItems');
    const subtotalText = document.getElementById('subtotalText');
    const totalText = document.getElementById('totalText');
    const discountInput = document.getElementById('discountInput');
    const shippingInput = document.getElementById('shippingInput');

    let rowIndex = 1;

    const formatMoney = number =>
        new Intl.NumberFormat('fa-IR').format(number) + ' تومان';

    function setupRow(row) {
        const productSelect = row.querySelector('.product-select');
        const variantSelect = row.querySelector('.variant-select');
        const quantityInput = row.querySelector('.quantity-input');
        const priceInput = row.querySelector('.unit-price');
        const removeButton = row.querySelector('.oc-remove');

        productSelect.addEventListener('change', function () {
            variantSelect.innerHTML = '<option value="">انتخاب تنوع</option>';
            priceInput.value = '—';

            const product = products.find(p => String(p.id) === this.value);

            if (product) {
                product.variants.forEach(variant => {
                    const option = document.createElement('option');
                    option.value = variant.id;

                    option.textContent =
                        variant.name +
                        ' | موجودی: ' + variant.stock +
                        ' | ' + formatMoney(variant.price);

                    option.dataset.price = variant.price;
                    option.dataset.stock = variant.stock;
                    option.dataset.limit = variant.purchase_limit || '';

                    variantSelect.appendChild(option);
                });
            }

            calculate();
        });

        variantSelect.addEventListener('change', function () {
            const option = this.selectedOptions[0];

            if (option && option.dataset.price !== undefined && option.value) {
                priceInput.value = formatMoney(Number(option.dataset.price));
            } else {
                priceInput.value = '—';
            }

            calculate();
        });

        quantityInput.addEventListener('input', calculate);

        removeButton.addEventListener('click', function () {
            if (itemsContainer.children.length > 1) {
                row.remove();
                reindexRows();
                calculate();
            }
        });
    }

    function reindexRows() {
        [...itemsContainer.children].forEach((row, index) => {
            row.querySelector('.variant-select').name =
                `items[${index}][variant_id]`;

            row.querySelector('.quantity-input').name =
                `items[${index}][quantity]`;
        });
    }

    function calculate() {
        let subtotal = 0;

        [...itemsContainer.children].forEach(row => {
            const variantSelect = row.querySelector('.variant-select');
            const quantityInput = row.querySelector('.quantity-input');

            const option = variantSelect.selectedOptions[0];
            const quantity = Math.max(0, Number(quantityInput.value) || 0);

            if (option && option.value) {
                const price = Number(option.dataset.price || 0);
                subtotal += price * quantity;
            }
        });

        const discount = Math.max(0, Number(discountInput.value) || 0);
        const shipping = Math.max(0, Number(shippingInput.value) || 0);

        const total = Math.max(0, subtotal - discount) + shipping;

        subtotalText.textContent = formatMoney(subtotal);
        totalText.textContent = formatMoney(total);
    }

    document.getElementById('addOrderItem').addEventListener('click', function () {
        const firstRow = itemsContainer.querySelector('.oc-item');
        const newRow = firstRow.cloneNode(true);

        newRow.querySelector('.product-select').value = '';
        newRow.querySelector('.variant-select').innerHTML =
            '<option value="">ابتدا محصول را انتخاب کنید</option>';
        newRow.querySelector('.quantity-input').value = 1;
        newRow.querySelector('.unit-price').value = '—';

        newRow.querySelector('.variant-select').name =
            `items[${rowIndex}][variant_id]`;

        newRow.querySelector('.quantity-input').name =
            `items[${rowIndex}][quantity]`;

        rowIndex++;

        itemsContainer.appendChild(newRow);
        setupRow(newRow);
        calculate();
    });

    discountInput.addEventListener('input', calculate);
    shippingInput.addEventListener('input', calculate);

    document.getElementById('paymentStatus').addEventListener('change', function () {
        const method = document.getElementById('paymentMethod');

        if (this.value === 'paid') {
            method.required = true;
        } else {
            method.required = false;
        }
    });

    setupRow(itemsContainer.querySelector('.oc-item'));

    document.getElementById('orderForm').addEventListener('submit', function (event) {
        let valid = true;

        [...itemsContainer.children].forEach(row => {
            const variantSelect = row.querySelector('.variant-select');
            const quantityInput = row.querySelector('.quantity-input');
            const option = variantSelect.selectedOptions[0];

            if (!variantSelect.value || !option) {
                valid = false;
                return;
            }

            const quantity = Number(quantityInput.value);
            const stock = Number(option.dataset.stock);
            const limit = Number(option.dataset.limit);

            if (quantity < 1 || quantity > stock || (limit > 0 && quantity > limit)) {
                valid = false;
            }
        });

        const subtotal = [...itemsContainer.children].reduce((sum, row) => {
            const option = row.querySelector('.variant-select').selectedOptions[0];
            const quantity = Number(row.querySelector('.quantity-input').value) || 0;

            return sum + (
                option && option.value
                    ? Number(option.dataset.price || 0) * quantity
                    : 0
            );
        }, 0);

        if (Number(discountInput.value) > subtotal) {
            valid = false;
            alert('مبلغ تخفیف نمی‌تواند بیشتر از مبلغ محصولات باشد.');
        } else if (!valid) {
            alert('لطفاً محصولات، تعداد و موجودی آن‌ها را بررسی کنید.');
        }

        if (!valid) {
            event.preventDefault();
        }
    });

    calculate();
});
</script>

@endsection
