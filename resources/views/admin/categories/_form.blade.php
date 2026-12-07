@php
    $isEdit = $category->exists;
@endphp

<div class="category-form-grid">

    <div class="category-main-fields">

        <div class="admin-card">
            <div class="admin-card-header">
                <h3>اطلاعات اصلی</h3>
                <p>مشخصات اصلی دسته‌بندی را وارد کنید.</p>
            </div>

            <div class="admin-card-body">

                <div class="form-group">
                    <label for="name">نام دسته‌بندی <span class="required">*</span></label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $category->name) }}"
                        placeholder="مثلاً غذای گربه"
                        required
                    >
                    @error('name') <small class="field-error">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="slug">نامک انگلیسی <span class="required">*</span></label>
                    <input
                        type="text"
                        id="slug"
                        name="slug"
                        dir="ltr"
                        value="{{ old('slug', $category->slug) }}"
                        placeholder="cat-food"
                        required
                    >
                    <small class="field-hint">برای آدرس صفحه دسته‌بندی در سایت استفاده می‌شود.</small>
                    @error('slug') <small class="field-error">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="parent_id">دسته‌بندی والد</label>
                    <select name="parent_id" id="parent_id">
                        <option value="">دسته اصلی (بدون والد)</option>

                        @foreach($parents as $parent)
                            <option
                                value="{{ $parent->id }}"
                                @selected((string) old('parent_id', $category->parent_id) === (string) $parent->id)
                            >
                                {{ $parent->name }}
                            </option>
                        @endforeach
                    </select>
                    <small class="field-hint">اگر این دسته زیرمجموعه دسته دیگری است، والد آن را انتخاب کنید.</small>
                    @error('parent_id') <small class="field-error">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="description">توضیحات دسته‌بندی</label>
                    <textarea
                        name="description"
                        id="description"
                        rows="5"
                        placeholder="توضیحی درباره محصولات این دسته‌بندی بنویسید..."
                    >{{ old('description', $category->description) }}</textarea>
                    @error('description') <small class="field-error">{{ $message }}</small> @enderror
                </div>

            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header">
                <h3>تنظیمات سئو</h3>
                <p>اطلاعاتی که برای موتورهای جستجو نمایش داده می‌شود.</p>
            </div>

            <div class="admin-card-body">

                <div class="form-group">
                    <label for="seo_title">عنوان سئو</label>
                    <input
                        type="text"
                        name="seo_title"
                        id="seo_title"
                        value="{{ old('seo_title', $category->seo_title) }}"
                        placeholder="خرید غذای گربه با بهترین قیمت"
                    >
                    @error('seo_title') <small class="field-error">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="seo_description">توضیحات متا</label>
                    <textarea
                        name="seo_description"
                        id="seo_description"
                        rows="3"
                        placeholder="توضیحات کوتاه و جذاب برای صفحه دسته‌بندی..."
                    >{{ old('seo_description', $category->seo_description) }}</textarea>
                    @error('seo_description') <small class="field-error">{{ $message }}</small> @enderror
                </div>

            </div>
        </div>

    </div>

    <div class="category-side-fields">

        <div class="admin-card">
            <div class="admin-card-header">
                <h3>تصویر دسته‌بندی</h3>
            </div>

            <div class="admin-card-body">

                <div class="image-upload-box">
                    @if($category->image)
                        <img
                            src="{{ asset('storage/' . $category->image) }}"
                            id="category-image-preview"
                            alt="تصویر دسته‌بندی"
                        >
                    @else
                        <div class="image-placeholder" id="category-image-placeholder">
                            <span>＋</span>
                            <p>تصویری انتخاب نشده است</p>
                        </div>

                        <img
                            src=""
                            id="category-image-preview"
                            alt="پیش‌نمایش تصویر"
                            style="display:none;"
                        >
                    @endif
                </div>

                <label for="image" class="upload-button">
                    انتخاب تصویر
                </label>

                <input
                    type="file"
                    name="image"
                    id="image"
                    accept="image/jpeg,image/png,image/webp"
                    hidden
                >

                <small class="field-hint">فرمت JPG، PNG یا WebP؛ حداکثر ۲ مگابایت.</small>

                @error('image') <small class="field-error">{{ $message }}</small> @enderror

            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header">
                <h3>تنظیمات نمایش</h3>
            </div>

            <div class="admin-card-body">

                <div class="form-group">
                    <label for="sort_order">ترتیب نمایش</label>
                    <input
                        type="number"
                        name="sort_order"
                        id="sort_order"
                        min="0"
                        value="{{ old('sort_order', $category->sort_order ?? 0) }}"
                    >
                </div>

                <div class="status-switch-row">
                    <div>
                        <strong>وضعیت دسته‌بندی</strong>
                        <small>نمایش دسته‌بندی در فروشگاه</small>
                    </div>

                    <label class="switch">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', $category->exists ? $category->is_active : true))
                        >
                        <span class="switch-slider"></span>
                    </label>
                </div>

            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">
                {{ $isEdit ? 'ذخیره تغییرات' : 'ایجاد دسته‌بندی' }}
            </button>

            <a href="{{ route('admin.categories.index') }}" class="btn-secondary">
                انصراف
            </a>
        </div>

    </div>

</div>

@push('styles')
<style>
.category-form-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 320px;
    gap: 20px;
    align-items: start;
}

.category-main-fields,
.category-side-fields {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.admin-card {
    background: #fff;
    border: 1px solid #e9edf3;
    border-radius: 14px;
    overflow: hidden;
}

.admin-card-header {
    padding: 20px 22px;
    border-bottom: 1px solid #edf0f4;
}

.admin-card-header h3 {
    margin: 0 0 6px;
    font-size: 15px;
    color: #233b62;
}

.admin-card-header p {
    margin: 0;
    color: #8993a4;
    font-size: 12px;
}

.admin-card-body {
    padding: 22px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group:last-child {
    margin-bottom: 0;
}

.form-group label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #34445d;
    margin-bottom: 9px;
}

.required {
    color: #f05a28;
}

.form-group input,
.form-group select,
.form-group textarea {
    display: block;
    width: 100%;
    border: 1px solid #e0e5ec;
    background: #fff;
    border-radius: 9px;
    padding: 11px 13px;
    font-family: inherit;
    font-size: 13px;
    color: #26364f;
    outline: none;
    transition: .2s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #f05a28;
    box-shadow: 0 0 0 3px rgba(240,90,40,.08);
}

.form-group textarea {
    resize: vertical;
    line-height: 1.9;
}

.field-hint {
    display: block;
    color: #9aa3b1;
    font-size: 11px;
    margin-top: 7px;
    line-height: 1.8;
}

.field-error {
    display: block;
    color: #dc3545;
    font-size: 11px;
    margin-top: 7px;
}

.image-upload-box {
    width: 100%;
    aspect-ratio: 1.5;
    border: 1px dashed #d6dce5;
    background: #f8f9fb;
    border-radius: 10px;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 14px;
}

.image-upload-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.image-placeholder {
    text-align: center;
    color: #9ba5b4;
}

.image-placeholder span {
    font-size: 35px;
}

.image-placeholder p {
    font-size: 11px;
}

.upload-button {
    display: block;
    text-align: center;
    border: 1px solid #e0e5ec;
    border-radius: 9px;
    padding: 11px;
    font-size: 12px;
    cursor: pointer;
    color: #233b62;
    font-weight: 600;
}

.upload-button:hover {
    background: #fff5f0;
    border-color: #f05a28;
}

.status-switch-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.status-switch-row strong {
    display: block;
    color: #34445d;
    font-size: 12px;
}

.status-switch-row small {
    display: block;
    color: #9aa3b1;
    font-size: 10px;
    margin-top: 5px;
}

.switch {
    position: relative;
    display: inline-block;
    width: 43px;
    height: 24px;
    flex-shrink: 0;
}

.switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.switch-slider {
    position: absolute;
    inset: 0;
    cursor: pointer;
    background: #d8dee7;
    border-radius: 30px;
    transition: .2s;
}

.switch-slider:before {
    content: "";
    position: absolute;
    width: 18px;
    height: 18px;
    right: 3px;
    top: 3px;
    background: #fff;
    border-radius: 50%;
    transition: .2s;
}

.switch input:checked + .switch-slider {
    background: #f05a28;
}

.switch input:checked + .switch-slider:before {
    transform: translateX(-19px);
}

.form-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.btn-primary,
.btn-secondary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    padding: 12px;
    border-radius: 9px;
    border: none;
    text-decoration: none;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.btn-primary {
    background: #f05a28;
    color: #fff;
}

.btn-primary:hover {
    background: #d94a1f;
}

.btn-secondary {
    background: #f1f3f6;
    color: #5c687a;
}

@media(max-width: 900px) {
    .category-form-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.getElementById('image')?.addEventListener('change', function(event) {
    const file = event.target.files[0];

    if (!file) return;

    const preview = document.getElementById('category-image-preview');
    const placeholder = document.getElementById('category-image-placeholder');

    preview.src = URL.createObjectURL(file);
    preview.style.display = 'block';

    if (placeholder) {
        placeholder.style.display = 'none';
    }
});
</script>
@endpush