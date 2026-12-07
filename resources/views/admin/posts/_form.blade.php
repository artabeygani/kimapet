
@php
    $isEdit = isset($post);
    $currentContent = old('content', $post->content ?? '');
    $currentImage = old('featured_image', $post->featured_image ?? '');
    $currentImageUrl = $currentImage ? asset('storage/' . $currentImage) : '';
    $currentCategories = old(
        'categories',
        $isEdit ? $post->categories->pluck('id')->toArray() : []
    );
@endphp

<div class="post-editor-layout">

    <div class="post-editor-main">

        <section class="editor-card">
            <div class="editor-card-heading">
                <h3>محتوای مقاله</h3>
                <span>اطلاعات اصلی مقاله و متن کامل</span>
            </div>

            <div class="form-field">
                <label>عنوان مقاله <b>*</b></label>
                <input type="text"
                       name="title"
                       id="postTitle"
                       value="{{ old('title', $post->title ?? '') }}"
                       placeholder="مثلاً راهنمای کامل تغذیه گربه"
                       required>
                @error('title') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-field">
                <label>آدرس مقاله (Slug)</label>
                <div class="slug-input">
                    <span>/blog/</span>
                    <input type="text"
                           name="slug"
                           value="{{ old('slug', $post->slug ?? '') }}"
                           placeholder="cat-food-guide"
                           dir="ltr">
                </div>
                <small>از حروف انگلیسی، عدد و خط تیره استفاده کن. در صورت خالی بودن، سیستم آدرس یکتا می‌سازد.</small>
                @error('slug') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-field">
                <label>خلاصه مقاله</label>
                <textarea name="excerpt"
                          rows="3"
                          maxlength="1000"
                          placeholder="خلاصه‌ای جذاب از مقاله برای نمایش در کارت وبلاگ...">{{ old('excerpt', $post->excerpt ?? '') }}</textarea>
                @error('excerpt') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-field">
                <label>متن اصلی مقاله <b>*</b></label>
                <div class="quill-toolbar" id="postToolbar">
                    <span class="ql-formats">
                        <select class="ql-header">
                            <option selected></option>
                            <option value="2">عنوان ۲</option>
                            <option value="3">عنوان ۳</option>
                            <option value="4">عنوان ۴</option>
                        </select>
                    </span>

                    <span class="ql-formats">
                        <button class="ql-bold"></button>
                        <button class="ql-italic"></button>
                        <button class="ql-underline"></button>
                        <button class="ql-strike"></button>
                    </span>

                    <span class="ql-formats">
                        <button class="ql-list" value="ordered"></button>
                        <button class="ql-list" value="bullet"></button>
                        <button class="ql-blockquote"></button>
                        <button class="ql-code-block"></button>
                    </span>

                    <span class="ql-formats">
                        <button class="ql-link"></button>
                        <button type="button" id="openMediaPicker" title="افزودن تصویر">▧</button>
                        <button class="ql-clean"></button>
                    </span>

                    <span class="ql-formats">
                        <select class="ql-align">
                            <option selected></option>
                            <option value="center"></option>
                            <option value="right"></option>
                            <option value="justify"></option>
                        </select>
                        <select class="ql-direction">
                            <option selected></option>
                            <option value="rtl"></option>
                        </select>
                    </span>
                </div>

                <div id="postQuillEditor"></div>

                <textarea name="content"
                          id="postContent"
                          hidden
                          required>{{ $currentContent }}</textarea>

                <div class="editor-bottom-info">
                    <span>برای درج تصویر از دکمه کتابخانه رسانه‌ها استفاده کن.</span>
                    <span id="wordCount">۰ کلمه</span>
                </div>

                @error('content') <small class="field-error">{{ $message }}</small> @enderror
            </div>

        </section>

        <section class="editor-card">
            <div class="editor-card-heading">
                <h3>تنظیمات سئو</h3>
                <span>بهینه‌سازی مقاله برای موتورهای جستجو</span>
            </div>

            <div class="form-field">
                <label>عنوان سئو (Meta Title)</label>
                <input type="text"
                       name="meta_title"
                       id="metaTitle"
                       maxlength="255"
                       value="{{ old('meta_title', $post->meta_title ?? '') }}"
                       placeholder="عنوانی که در نتایج گوگل نمایش داده می‌شود">
                <small><span id="metaTitleCount">۰</span> کاراکتر</small>
            </div>

            <div class="form-field">
                <label>توضیحات متا (Meta Description)</label>
                <textarea name="meta_description"
                          id="metaDescription"
                          rows="3"
                          maxlength="320"
                          placeholder="توضیح مختصر و جذاب درباره محتوای مقاله...">{{ old('meta_description', $post->meta_description ?? '') }}</textarea>
                <small><span id="metaDescriptionCount">۰</span> کاراکتر</small>
            </div>

            <div class="form-field">
                <label>کلمه کلیدی اصلی</label>
                <input type="text"
                       name="focus_keyword"
                       value="{{ old('focus_keyword', $post->focus_keyword ?? '') }}"
                       placeholder="مثلاً غذای گربه">
            </div>

            <div class="seo-preview">
                <span>پیش‌نمایش تقریبی نتیجه جستجو</span>
                <strong id="seoPreviewTitle">عنوان مقاله شما</strong>
                <small id="seoPreviewUrl">pino-pet.com/blog/article</small>
                <p id="seoPreviewDescription">توضیحات مقاله شما در این قسمت نمایش داده می‌شود.</p>
            </div>
        </section>

    </div>

    <aside class="post-editor-sidebar">

        <section class="editor-card">
            <div class="editor-card-heading">
                <h3>انتشار مقاله</h3>
            </div>

            <div class="form-field">
                <label>وضعیت</label>
                <select name="status" id="postStatus">
                    <option value="draft" @selected(old('status', $post->status ?? 'draft') === 'draft')>پیش‌نویس</option>
                    <option value="published" @selected(old('status', $post->status ?? '') === 'published')>منتشر شده</option>
                    <option value="scheduled" @selected(old('status', $post->status ?? '') === 'scheduled')>زمان‌بندی انتشار</option>
                </select>
            </div>

            <div class="form-field" id="scheduleField">
                <label>تاریخ و ساعت انتشار</label>
                <input type="datetime-local"
                       name="published_at"
                       id="publishedAt"
                       value="{{ old('published_at', isset($post->published_at) && $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : '') }}">
                <small>برای زمان‌بندی، تاریخی در آینده انتخاب کن.</small>
                @error('published_at') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-field">
                <label>نام نویسنده</label>
                <input type="text"
                       name="author_name"
                       value="{{ old('author_name', $post->author_name ?? '') }}"
                       placeholder="مثلاً تیم محتوای پینوپت">
            </div>

            <label class="post-checkbox">
                <input type="checkbox"
                       name="is_featured"
                       value="1"
                       @checked(old('is_featured', $post->is_featured ?? false))>
                <span>نمایش به‌عنوان مقاله ویژه</span>
            </label>

        </section>

        <section class="editor-card">
            <div class="editor-card-heading">
                <h3>دسته‌بندی‌ها</h3>
                <span>می‌توانی چند دسته انتخاب کنی.</span>
            </div>

            <div class="category-checkbox-list">
                @foreach($categories as $category)
                    <label class="post-checkbox">
                        <input type="checkbox"
                               name="categories[]"
                               value="{{ $category->id }}"
                               @checked(in_array($category->id, $currentCategories))>
                        <span>{{ $category->name }}</span>
                    </label>
                @endforeach
            </div>

            @error('categories') <small class="field-error">{{ $message }}</small> @enderror
        </section>

        <section class="editor-card">
            <div class="editor-card-heading">
                <h3>تصویر شاخص</h3>
                <span>تصویر اصلی مقاله</span>
            </div>

            <input type="hidden"
                   name="featured_image"
                   id="featuredImagePath"
                   value="{{ $currentImage }}">

            <input type="hidden"
                   name="image_alt"
                   id="featuredImageAlt"
                   value="{{ old('image_alt', $post->image_alt ?? '') }}">

            <div class="featured-image-preview" id="featuredImagePreview">
                @if($currentImageUrl)
                    <img src="{{ $currentImageUrl }}" alt="تصویر شاخص">
                @else
                    <div>
                        <span>▧</span>
                        <small>هنوز تصویری انتخاب نشده</small>
                    </div>
                @endif
            </div>

            <button type="button" class="choose-image-btn" id="chooseFeaturedImage">
                انتخاب از کتابخانه رسانه‌ها
            </button>

            <button type="button" class="remove-image-btn" id="removeFeaturedImage">
                حذف تصویر شاخص
            </button>

            <div class="form-field image-alt-field">
                <label>متن جایگزین تصویر (Alt)</label>
                <input type="text"
                       id="featuredAltInput"
                       value="{{ old('image_alt', $post->image_alt ?? '') }}"
                       placeholder="توضیح دقیق تصویر">
            </div>
        </section>

        <button type="submit" class="post-save-btn">
            {{ $isEdit ? 'ذخیره تغییرات مقاله' : 'ثبت مقاله' }}
        </button>

    </aside>

</div>

{{-- Media Picker Modal --}}
<div class="media-picker-modal" id="mediaPickerModal">
    <div class="media-picker-panel">

        <div class="media-picker-header">
            <div>
                <h3>کتابخانه رسانه‌ها</h3>
                <p>یک تصویر انتخاب کن یا تصویر جدید آپلود کن.</p>
            </div>
            <button type="button" id="closeMediaPicker">×</button>
        </div>

        <div class="media-picker-tools">
            <input type="search" id="mediaPickerSearch" placeholder="جستجوی تصاویر...">

            <label class="picker-upload-btn">
                + آپلود تصویر
                <input type="file" id="editorImageUpload" accept="image/jpeg,image/png,image/webp,image/gif" hidden>
            </label>
        </div>

        <div class="media-picker-grid" id="mediaPickerGrid">
            <div class="picker-loading">در حال دریافت تصاویر...</div>
        </div>

        <div class="media-picker-footer">
            <button type="button" id="mediaPickerPrev">صفحه قبل</button>
            <span id="mediaPickerPage">صفحه ۱</span>
            <button type="button" id="mediaPickerNext">صفحه بعد</button>
        </div>

    </div>
</div>

<style>
.post-editor-layout{direction:rtl;display:grid;grid-template-columns:minmax(0,1fr) 320px;gap:18px;color:#233b62}
.post-editor-main,.post-editor-sidebar{display:flex;flex-direction:column;gap:18px;min-width:0}
.editor-card{background:#fff;border:1px solid #edf0f5;border-radius:13px;padding:20px;min-width:0}
.editor-card-heading{margin-bottom:20px}
.editor-card-heading h3{font-size:15px;margin:0 0 6px;font-weight:800}
.editor-card-heading span{font-size:11px;color:#919bac}
.form-field{margin-bottom:17px}
.form-field:last-child{margin-bottom:0}
.form-field label{display:block;font-size:12px;font-weight:700;margin-bottom:8px}
.form-field label b{color:#f05a28}
.form-field input,.form-field select,.form-field textarea{width:100%;box-sizing:border-box;border:1px solid #e4e9f0;border-radius:8px;padding:11px 12px;font-family:inherit;font-size:12px;color:#34445e;background:#fff;outline:none}
.form-field input:focus,.form-field select:focus,.form-field textarea:focus{border-color:#f05a28}
.form-field textarea{resize:vertical;line-height:1.9}
.form-field>small{display:block;font-size:10px;color:#929cac;margin-top:6px}
.field-error{color:#dc5555!important}
.slug-input{display:flex;border:1px solid #e4e9f0;border-radius:8px;overflow:hidden;direction:ltr}
.slug-input span{background:#f6f7fa;padding:11px 12px;font-size:12px;color:#8994a5;border-right:1px solid #e4e9f0}
.slug-input input{border:0;border-radius:0}
.quill-toolbar{border:1px solid #e1e7ef;border-radius:9px 9px 0 0;background:#f8f9fc}
#postQuillEditor{min-height:420px;border:1px solid #e1e7ef;border-top:0;border-radius:0 0 9px 9px;background:#fff;font-size:14px}
#postQuillEditor .ql-editor{min-height:420px;line-height:2.1;text-align:right;direction:rtl}
#postQuillEditor .ql-editor h2{font-size:23px;margin:24px 0 12px}
#postQuillEditor .ql-editor h3{font-size:19px;margin:20px 0 10px}
#postQuillEditor .ql-editor p{margin-bottom:13px}
#postQuillEditor .ql-editor img{max-width:100%;height:auto;border-radius:9px}
#postQuillEditor .ql-editor blockquote{border-right:4px solid #f05a28;border-left:0;padding:10px 15px;background:#fff7f3;color:#59677d}
#postToolbar button#openMediaPicker{width:30px;height:24px;font-size:17px;color:#52617a;border:0;cursor:pointer}
.editor-bottom-info{display:flex;justify-content:space-between;gap:10px;margin-top:8px;font-size:10px;color:#929cac}
.post-checkbox{display:flex;align-items:center;gap:9px;margin:11px 0;font-size:12px;cursor:pointer}
.post-checkbox input{accent-color:#f05a28;width:15px;height:15px}
.category-checkbox-list{max-height:280px;overflow:auto}
.seo-preview{margin-top:18px;padding:15px;border:1px solid #e8edf3;border-radius:9px;background:#fafbfd}
.seo-preview>span{display:block;font-size:10px;color:#929cac;margin-bottom:12px}
.seo-preview strong{display:block;font-size:15px;color:#1a0dab;font-weight:500;margin-bottom:5px}
.seo-preview small{display:block;color:#188038;font-size:11px;direction:ltr;text-align:right}
.seo-preview p{font-size:11px;line-height:1.8;color:#606975;margin:7px 0 0}
.featured-image-preview{height:175px;border:1px dashed #dce2eb;border-radius:9px;background:#f8f9fc;display:flex;align-items:center;justify-content:center;overflow:hidden;margin-bottom:10px}
.featured-image-preview img{width:100%;height:100%;object-fit:contain}
.featured-image-preview div{text-align:center;color:#a0a9b7}
.featured-image-preview div span{display:block;font-size:38px}
.featured-image-preview div small{font-size:11px}
.choose-image-btn,.remove-image-btn{width:100%;padding:10px;border-radius:8px;font-family:inherit;font-size:11px;cursor:pointer;margin-bottom:7px}
.choose-image-btn{border:0;background:#233b62;color:white}
.remove-image-btn{border:1px solid #f0dede;background:#fff;color:#d45a5a}
.image-alt-field{margin-top:12px}
.post-save-btn{border:0;background:#f05a28;color:#fff;border-radius:9px;padding:14px;font-family:inherit;font-weight:800;font-size:13px;cursor:pointer}
.post-save-btn:hover{background:#d94a1f}
.media-picker-modal{display:none;position:fixed;inset:0;background:rgba(13,25,44,.65);z-index:10000;align-items:center;justify-content:center;padding:20px}
.media-picker-modal.active{display:flex}
.media-picker-panel{background:#fff;width:min(900px,100%);max-height:90vh;border-radius:14px;display:flex;flex-direction:column;overflow:hidden}
.media-picker-header{display:flex;justify-content:space-between;align-items:center;padding:17px 20px;border-bottom:1px solid #edf0f5}
.media-picker-header h3{margin:0 0 5px;font-size:15px}
.media-picker-header p{margin:0;font-size:11px;color:#929cac}
.media-picker-header>button{border:0;background:#f1f3f7;width:33px;height:33px;border-radius:8px;font-size:22px;cursor:pointer}
.media-picker-tools{display:flex;gap:10px;padding:14px 20px;border-bottom:1px solid #edf0f5}
.media-picker-tools input[type=search]{flex:1;min-width:0;border:1px solid #e3e8ef;border-radius:8px;padding:10px;font-family:inherit;font-size:12px}
.picker-upload-btn{background:#f05a28;color:white;border-radius:8px;padding:10px 14px;font-size:11px;cursor:pointer}
.media-picker-grid{padding:18px;overflow:auto;display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:12px;min-height:180px}
.picker-image{border:1px solid #e8edf3;border-radius:9px;padding:7px;background:#fff;cursor:pointer;text-align:right;min-width:0}
.picker-image:hover{border-color:#f05a28}
.picker-image img{width:100%;height:105px;object-fit:contain;background:#f6f7fa;border-radius:6px}
.picker-image span{display:block;font-size:10px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;margin-top:7px}
.picker-loading,.picker-empty{grid-column:1/-1;text-align:center;padding:45px 10px;color:#929cac;font-size:12px}
.media-picker-footer{display:flex;align-items:center;justify-content:center;gap:18px;padding:13px;border-top:1px solid #edf0f5}
.media-picker-footer button{border:1px solid #e5eaf1;background:white;border-radius:7px;padding:7px 12px;font-family:inherit;font-size:11px;cursor:pointer}
.media-picker-footer button:disabled{opacity:.4;cursor:not-allowed}
@media(max-width:1000px){.post-editor-layout{grid-template-columns:1fr}.post-editor-sidebar{display:grid;grid-template-columns:repeat(2,minmax(0,1fr))}.post-save-btn{grid-column:1/-1}}
@media(max-width:600px){.post-editor-sidebar{display:flex}.media-picker-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.media-picker-tools{flex-direction:column}}
</style>

<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const contentField = document.getElementById('postContent');
    const editorElement = document.getElementById('postQuillEditor');

    const quill = new Quill(editorElement, {
        theme: 'snow',
        modules: {
            toolbar: '#postToolbar'
        },
        placeholder: 'نوشتن مقاله را از اینجا شروع کن...',
        formats: [
            'header', 'bold', 'italic', 'underline', 'strike',
            'list', 'blockquote', 'code-block', 'link',
            'image', 'align', 'direction'
        ]
    });

    if (contentField.value.trim()) {
        quill.clipboard.dangerouslyPasteHTML(contentField.value);
    }

    function syncContent() {
        contentField.value = quill.root.innerHTML;
        updateWordCount();
    }

    function updateWordCount() {
        const text = quill.getText().trim();
        const count = text ? text.split(/\s+/).length : 0;
        document.getElementById('wordCount').textContent =
            count.toLocaleString('fa-IR') + ' کلمه';
    }

    quill.on('text-change', syncContent);

   

    document.getElementById('postForm').addEventListener('submit', function (event) {
        syncContent();

        if (!quill.getText().trim()) {
            event.preventDefault();
            alert('متن مقاله را وارد کنید.');
            quill.focus();
        }
    });

    // Media picker
    const modal = document.getElementById('mediaPickerModal');
    const grid = document.getElementById('mediaPickerGrid');
    const searchInput = document.getElementById('mediaPickerSearch');

    let pickerPage = 1;
    let pickerLastPage = 1;
    let pickerTarget = 'editor';

    function openPicker(target) {
        pickerTarget = target;
        modal.classList.add('active');
        searchInput.value = '';
        pickerPage = 1;
        loadMedia();
    }

    function closePicker() {
        modal.classList.remove('active');
    }

    document.getElementById('openMediaPicker').addEventListener('click', function () {
        openPicker('editor');
    });

    document.getElementById('chooseFeaturedImage').addEventListener('click', function () {
        openPicker('featured');
    });

    document.getElementById('closeMediaPicker').addEventListener('click', closePicker);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) closePicker();
    });

    async function loadMedia() {
        grid.innerHTML = '<div class="picker-loading">در حال دریافت تصاویر...</div>';

        const url = new URL(@json(route('admin.media.picker')), window.location.origin);
        url.searchParams.set('page', pickerPage);

        if (searchInput.value.trim()) {
            url.searchParams.set('search', searchInput.value.trim());
        }

        try {
            const response = await fetch(url, {
                headers: { 'Accept': 'application/json' }
            });

            if (!response.ok) throw new Error('خطا در دریافت تصاویر');

            const result = await response.json();

            pickerLastPage = result.last_page;
            grid.innerHTML = '';

            if (!result.data.length) {
                grid.innerHTML = '<div class="picker-empty">تصویری پیدا نشد.</div>';
            }

            result.data.forEach(function (item) {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'picker-image';

                const img = document.createElement('img');
                img.src = item.url;
                img.alt = item.alt || item.name;

                const title = document.createElement('span');
                title.textContent = item.name;

                button.append(img, title);

                button.addEventListener('click', function () {
                    selectMedia(item);
                });

                grid.appendChild(button);
            });

            document.getElementById('mediaPickerPage').textContent =
                'صفحه ' + pickerPage + ' از ' + pickerLastPage;

            document.getElementById('mediaPickerPrev').disabled = pickerPage <= 1;
            document.getElementById('mediaPickerNext').disabled = pickerPage >= pickerLastPage;

        } catch (error) {
            grid.innerHTML = '<div class="picker-empty">دریافت تصاویر ناموفق بود. دوباره تلاش کن.</div>';
        }
    }

    function selectMedia(item) {

        if (pickerTarget === 'featured') {
            document.getElementById('featuredImagePath').value = item.path;
            document.getElementById('featuredImageAlt').value = item.alt || '';

            const preview = document.getElementById('featuredImagePreview');
            preview.innerHTML = '';

            const img = document.createElement('img');
            img.src = item.url;
            img.alt = item.alt || item.name;

            preview.appendChild(img);
            document.getElementById('featuredAltInput').value = item.alt || '';

        } else {
            const range = quill.getSelection(true);
            quill.insertEmbed(range.index, 'image', item.url, 'user');
            quill.setSelection(range.index + 1, 0);
        }

        closePicker();
    }

    document.getElementById('editorImageUpload').addEventListener('change', async function () {

        const file = this.files[0];
        if (!file) return;

        if (file.size > 5 * 1024 * 1024) {
            alert('حجم تصویر نباید بیشتر از ۵ مگابایت باشد.');
            this.value = '';
            return;
        }

        const formData = new FormData();
        formData.append('file', file);

        try {
            const response = await fetch(@json(route('admin.media.editor-upload')), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': @json(csrf_token()),
                    'Accept': 'application/json'
                },
                body: formData
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'آپلود تصویر ناموفق بود.');
            }

            if (pickerTarget === 'featured') {
                selectMedia(result.data);
            } else {
                selectMedia(result.data);
            }

        } catch (error) {
            alert(error.message || 'خطا در آپلود تصویر');
        }

        this.value = '';
    });

    document.getElementById('mediaPickerPrev').addEventListener('click', function () {
        if (pickerPage > 1) {
            pickerPage--;
            loadMedia();
        }
    });

    document.getElementById('mediaPickerNext').addEventListener('click', function () {
        if (pickerPage < pickerLastPage) {
            pickerPage++;
            loadMedia();
        }
    });

    let searchTimer;

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            pickerPage = 1;
            loadMedia();
        }, 350);
    });

    // Featured image
    document.getElementById('removeFeaturedImage').addEventListener('click', function () {
        document.getElementById('featuredImagePath').value = '';
        document.getElementById('featuredImageAlt').value = '';
        document.getElementById('featuredAltInput').value = '';

        document.getElementById('featuredImagePreview').innerHTML =
            '<div><span>▧</span><small>هنوز تصویری انتخاب نشده</small></div>';
    });

    document.getElementById('featuredAltInput').addEventListener('input', function () {
        document.getElementById('featuredImageAlt').value = this.value;
    });

    // SEO preview
    const titleInput = document.getElementById('postTitle');
    const metaTitle = document.getElementById('metaTitle');
    const metaDescription = document.getElementById('metaDescription');

    function updateSeoPreview() {
        document.getElementById('seoPreviewTitle').textContent =
            metaTitle.value || titleInput.value || 'عنوان مقاله شما';

        document.getElementById('seoPreviewDescription').textContent =
            metaDescription.value || 'توضیحات مقاله شما در این قسمت نمایش داده می‌شود.';

        document.getElementById('metaTitleCount').textContent =
            metaTitle.value.length.toLocaleString('fa-IR');

        document.getElementById('metaDescriptionCount').textContent =
            metaDescription.value.length.toLocaleString('fa-IR');
    }

    titleInput.addEventListener('input', updateSeoPreview);
    metaTitle.addEventListener('input', updateSeoPreview);
    metaDescription.addEventListener('input', updateSeoPreview);

    updateSeoPreview();
    syncContent();

    // Schedule field
    const statusSelect = document.getElementById('postStatus');
    const scheduleField = document.getElementById('scheduleField');
    const publishedAt = document.getElementById('publishedAt');

    function updateScheduleField() {
        const scheduled = statusSelect.value === 'scheduled';
        scheduleField.style.display = scheduled ? 'block' : 'none';
        publishedAt.required = scheduled;
    }

    statusSelect.addEventListener('change', updateScheduleField);
    updateScheduleField();

});
</script>
