
<style>
    .supplier-form {
        direction: rtl;
    }

    .supplier-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .supplier-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .supplier-field.full {
        grid-column: 1 / -1;
    }

    .supplier-field label {
        color: #34445c;
        font-size: 13px;
        font-weight: 600;
    }

    .supplier-field label span {
        color: #ef4444;
    }

    .supplier-field input,
    .supplier-field textarea {
        width: 100%;
        box-sizing: border-box;
        border: 1px solid #dfe5ed;
        border-radius: 9px;
        padding: 11px 13px;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        background: #fff;
    }

    .supplier-field input:focus,
    .supplier-field textarea:focus {
        border-color: #233b62;
        box-shadow: 0 0 0 3px rgba(35, 59, 98, .07);
    }

    .supplier-field textarea {
        min-height: 100px;
        resize: vertical;
    }

    .supplier-field .field-error {
        color: #dc3545;
        font-size: 11px;
    }

    .supplier-form-section {
        font-size: 14px;
        font-weight: 700;
        color: #233b62;
        padding-bottom: 12px;
        margin: 24px 0 18px;
        border-bottom: 1px solid #edf0f4;
    }

    .supplier-active-row {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 15px;
        background: #f7f9fc;
        border-radius: 10px;
        font-size: 13px;
        color: #34445c;
    }

    .supplier-form-actions {
        display: flex;
        justify-content: flex-start;
        gap: 10px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #edf0f4;
    }

    .supplier-form-btn {
        border: 0;
        border-radius: 9px;
        padding: 11px 22px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }

    .supplier-form-submit {
        background: #233b62;
        color: #fff;
    }

    .supplier-form-cancel {
        background: #f1f4f8;
        color: #34445c;
    }

    @media(max-width:650px) {
        .supplier-form-grid {
            grid-template-columns: 1fr;
        }

        .supplier-field.full {
            grid-column: auto;
        }

        .supplier-form-actions {
            flex-direction: column;
        }

        .supplier-form-btn {
            text-align: center;
        }
    }
</style>

<div class="supplier-form">

    @if($errors->any())
        <div style="background:#fff0ee;color:#c0392b;padding:13px 16px;border-radius:9px;margin-bottom:20px;font-size:13px;">
            لطفاً خطاهای فرم را بررسی کنید.
        </div>
    @endif

    <div class="supplier-form-section" style="margin-top:0;">
        اطلاعات اصلی
    </div>

    <div class="supplier-form-grid">

        <div class="supplier-field">
            <label>نام تأمین‌کننده <span>*</span></label>

            <input
                type="text"
                name="name"
                value="{{ old('name', $supplier->name) }}"
                placeholder="مثلاً پخش مرکزی پت"
                required
            >

            @error('name')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="supplier-field">
            <label>نام شرکت یا مجموعه</label>

            <input
                type="text"
                name="company_name"
                value="{{ old('company_name', $supplier->company_name) }}"
                placeholder="نام شرکت یا فروشگاه"
            >

            @error('company_name')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="supplier-field">
            <label>نام مسئول ارتباط</label>

            <input
                type="text"
                name="contact_person"
                value="{{ old('contact_person', $supplier->contact_person) }}"
                placeholder="نام شخص رابط"
            >

            @error('contact_person')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="supplier-field">
            <label>شماره موبایل</label>

            <input
                type="text"
                name="mobile"
                value="{{ old('mobile', $supplier->mobile) }}"
                placeholder="09xxxxxxxxx"
                dir="ltr"
            >

            @error('mobile')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="supplier-field">
            <label>تلفن ثابت</label>

            <input
                type="text"
                name="phone"
                value="{{ old('phone', $supplier->phone) }}"
                placeholder="021xxxxxxxx"
                dir="ltr"
            >

            @error('phone')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="supplier-field">
            <label>ایمیل</label>

            <input
                type="email"
                name="email"
                value="{{ old('email', $supplier->email) }}"
                placeholder="example@email.com"
                dir="ltr"
            >

            @error('email')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="supplier-field">
            <label>کد اقتصادی</label>

            <input
                type="text"
                name="economic_code"
                value="{{ old('economic_code', $supplier->economic_code) }}"
                placeholder="کد اقتصادی"
                dir="ltr"
            >

            @error('economic_code')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

    </div>

    <div class="supplier-form-section">
        اطلاعات تکمیلی
    </div>

    <div class="supplier-form-grid">

        <div class="supplier-field full">
            <label>آدرس</label>

            <textarea
                name="address"
                placeholder="آدرس کامل تأمین‌کننده..."
            >{{ old('address', $supplier->address) }}</textarea>

            @error('address')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="supplier-field full">
            <label>توضیحات و یادداشت‌ها</label>

            <textarea
                name="notes"
                placeholder="توضیحات مربوط به همکاری، شرایط پرداخت و..."
            >{{ old('notes', $supplier->notes) }}</textarea>

            @error('notes')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="supplier-field full">
            <label>وضعیت تأمین‌کننده</label>

            <div class="supplier-active-row">
                <input type="hidden" name="is_active" value="0">

                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    id="supplier_is_active"
                    @checked((bool) old('is_active', $supplier->exists ? $supplier->is_active : true))
                >

                <label for="supplier_is_active" style="margin:0;">
                    تأمین‌کننده فعال است و در فرایندهای بعدی قابل استفاده خواهد بود.
                </label>
            </div>
        </div>

    </div>

    <div class="supplier-form-actions">

        <button type="submit" class="supplier-form-btn supplier-form-submit">
            {{ $supplier->exists ? 'ذخیره تغییرات' : 'ثبت تأمین‌کننده' }}
        </button>

        <a href="{{ route('admin.suppliers.index') }}"
           class="supplier-form-btn supplier-form-cancel">
            انصراف
        </a>

    </div>

</div>
