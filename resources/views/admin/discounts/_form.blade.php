
@php
    $isEdit = isset($discount);
@endphp

<div class="form-grid">

    <div class="form-group full">
        <label>عنوان تخفیف <span>*</span></label>
        <input type="text" name="title"
               value="{{ old('title', $discount->title ?? '') }}"
               placeholder="مثلاً تخفیف ویژه مشتریان جدید"
               required>
        @error('title') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="form-group">
        <label>کد تخفیف <span>*</span></label>
        <input type="text" name="code"
               value="{{ old('code', $discount->code ?? '') }}"
               placeholder="PINO20"
               dir="ltr" style="text-transform:uppercase"
               required>
        @error('code') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="form-group">
        <label>نوع تخفیف <span>*</span></label>
        <select name="type" id="discountType" required>
            <option value="percentage" @selected(old('type', $discount->type ?? 'percentage') === 'percentage')>
                درصدی
            </option>
            <option value="fixed" @selected(old('type', $discount->type ?? '') === 'fixed')>
                مبلغ ثابت
            </option>
        </select>
        @error('type') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="form-group">
        <label id="valueLabel">درصد تخفیف <span>*</span></label>
        <input type="number" name="value" step="0.01" min="0.01"
               value="{{ old('value', $discount->value ?? '') }}"
               placeholder="مثلاً 20" required>
        @error('value') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="form-group">
        <label>حداقل مبلغ سفارش (تومان)</label>
        <input type="number" name="min_order_amount" min="0"
               value="{{ old('min_order_amount', $discount->min_order_amount ?? 0) }}"
               placeholder="مثلاً 500000">
        @error('min_order_amount') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="form-group">
        <label>سقف مبلغ تخفیف (تومان)</label>
        <input type="number" name="max_discount_amount" min="0"
               value="{{ old('max_discount_amount', $discount->max_discount_amount ?? '') }}"
               placeholder="اختیاری">
        @error('max_discount_amount') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="form-group">
        <label>حداکثر تعداد استفاده</label>
        <input type="number" name="usage_limit" min="1"
               value="{{ old('usage_limit', $discount->usage_limit ?? '') }}"
               placeholder="نامحدود">
        @error('usage_limit') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="form-group">
        <label>محدودیت استفاده برای هر مشتری</label>
        <input type="number" name="usage_limit_per_customer" min="1"
               value="{{ old('usage_limit_per_customer', $discount->usage_limit_per_customer ?? '') }}"
               placeholder="مثلاً 1">
        @error('usage_limit_per_customer') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="form-group">
        <label>تاریخ شروع اعتبار</label>
        <input type="datetime-local" name="starts_at"
               value="{{ old('starts_at', isset($discount) && $discount->starts_at ? $discount->starts_at->format('Y-m-d\TH:i') : '') }}">
        @error('starts_at') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="form-group">
        <label>تاریخ پایان اعتبار</label>
        <input type="datetime-local" name="expires_at"
               value="{{ old('expires_at', isset($discount) && $discount->expires_at ? $discount->expires_at->format('Y-m-d\TH:i') : '') }}">
        @error('expires_at') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="form-group full">
        <label>توضیحات</label>
        <textarea name="description" rows="4"
                  placeholder="توضیحات داخلی یا شرایط استفاده از کد تخفیف...">{{ old('description', $discount->description ?? '') }}</textarea>
        @error('description') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="form-group full">
        <label class="checkbox-label">
            <input type="checkbox" name="is_active" value="1"
                   @checked(old('is_active', $discount->is_active ?? true))>
            کد تخفیف فعال باشد
        </label>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const type = document.getElementById('discountType');
    const label = document.getElementById('valueLabel');

    function updateValueLabel() {
        label.innerHTML = type.value === 'percentage'
            ? 'درصد تخفیف <span>*</span>'
            : 'مبلغ تخفیف (تومان) <span>*</span>';
    }

    type.addEventListener('change', updateValueLabel);
    updateValueLabel();
});
</script>
