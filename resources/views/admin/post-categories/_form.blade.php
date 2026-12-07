
<div class="pc-form-grid">

    <div class="pc-field">
        <label>نام دسته‌بندی <span>*</span></label>
        <input type="text" name="name"
               value="{{ old('name', $postCategory->name ?? '') }}"
               placeholder="مثلاً تغذیه حیوانات" required>
        @error('name') <small class="pc-error">{{ $message }}</small> @enderror
    </div>

    <div class="pc-field">
        <label>نامک انگلیسی (Slug)</label>
        <input type="text" name="slug" dir="ltr"
               value="{{ old('slug', $postCategory->slug ?? '') }}"
               placeholder="pet-nutrition">
        <small>اگر خالی باشد، از عنوان دسته‌بندی ساخته می‌شود.</small>
        @error('slug') <small class="pc-error">{{ $message }}</small> @enderror
    </div>

    <div class="pc-field pc-full">
        <label>توضیحات دسته‌بندی</label>
        <textarea name="description" rows="4"
                  placeholder="توضیح کوتاهی درباره این دسته‌بندی...">{{ old('description', $postCategory->description ?? '') }}</textarea>
        @error('description') <small class="pc-error">{{ $message }}</small> @enderror
    </div>

    <div class="pc-field">
        <label>مسیر تصویر دسته‌بندی</label>
        <input type="text" name="image" dir="ltr"
               value="{{ old('image', $postCategory->image ?? '') }}"
               placeholder="مثلاً uploads/categories/pet.jpg">
        @error('image') <small class="pc-error">{{ $message }}</small> @enderror
    </div>

    <div class="pc-field">
        <label>ترتیب نمایش</label>
        <input type="number" name="sort_order" min="0"
               value="{{ old('sort_order', $postCategory->sort_order ?? 0) }}">
        @error('sort_order') <small class="pc-error">{{ $message }}</small> @enderror
    </div>

    <div class="pc-field">
        <label>عنوان سئو (Meta Title)</label>
        <input type="text" name="meta_title"
               value="{{ old('meta_title', $postCategory->meta_title ?? '') }}"
               placeholder="عنوان مناسب برای موتورهای جستجو">
        @error('meta_title') <small class="pc-error">{{ $message }}</small> @enderror
    </div>

    <div class="pc-field">
        <label>توضیحات سئو (Meta Description)</label>
        <textarea name="meta_description" rows="3"
                  placeholder="توضیحات کوتاه برای نتایج گوگل...">{{ old('meta_description', $postCategory->meta_description ?? '') }}</textarea>
        @error('meta_description') <small class="pc-error">{{ $message }}</small> @enderror
    </div>

    <div class="pc-field pc-full">
        <label class="pc-check">
            <input type="checkbox" name="is_active" value="1"
                   @checked(old('is_active', $postCategory->is_active ?? true))>
            این دسته‌بندی فعال باشد
        </label>
    </div>

</div>
