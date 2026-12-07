
@extends('admin.layouts.app')

@section('title', 'مدیریت رسانه‌ها')
@section('header', 'کتابخانه رسانه‌ها')

@section('content')

<div class="media-page">

    {{-- Header --}}
    <div class="media-header">
        <div>
            <h2>کتابخانه رسانه‌ها</h2>
            <p>مدیریت تصاویر و فایل‌های مورد استفاده در فروشگاه</p>
        </div>

        <a href="#media-upload" class="media-upload-btn">
            <span>＋</span>
            آپلود رسانه جدید
        </a>
    </div>

    {{-- Statistics --}}
    <div class="media-stats">

        <div class="media-stat-card">
            <div class="stat-icon stat-icon-blue">▧</div>
            <div>
                <span>کل فایل‌ها</span>
                <strong>{{ number_format($totalCount) }}</strong>
            </div>
        </div>

        <div class="media-stat-card">
            <div class="stat-icon stat-icon-orange">▣</div>
            <div>
                <span>تصاویر</span>
                <strong>{{ number_format($imageCount) }}</strong>
            </div>
        </div>

        <div class="media-stat-card">
            <div class="stat-icon stat-icon-green">◫</div>
            <div>
                <span>حجم کل رسانه‌ها</span>
                <strong>
                    @if($totalSize >= 1048576)
                        {{ number_format($totalSize / 1048576, 2) }} MB
                    @elseif($totalSize >= 1024)
                        {{ number_format($totalSize / 1024, 2) }} KB
                    @else
                        {{ number_format($totalSize) }} Bytes
                    @endif
                </strong>
            </div>
        </div>

    </div>

    {{-- Upload Box --}}
    <div class="media-upload-card" id="media-upload">

        <div class="media-section-heading">
            <div>
                <h3>آپلود فایل‌های جدید</h3>
                <p>می‌توانید چند تصویر را هم‌زمان انتخاب کنید.</p>
            </div>
        </div>

        <form action="{{ route('admin.media.store') }}"
              method="POST"
              enctype="multipart/form-data"
              id="mediaUploadForm">

            @csrf

            <label class="media-dropzone" id="mediaDropzone">

                <input type="file"
                       name="files[]"
                       id="mediaFiles"
                       accept="image/jpeg,image/png,image/webp,image/gif"
                       multiple
                       hidden>

                <div class="dropzone-icon">⇧</div>

                <strong>تصاویر را اینجا رها کنید</strong>

                <span>یا برای انتخاب فایل کلیک کنید</span>

                <small>JPG، PNG، WEBP و GIF · حداکثر ۵ مگابایت برای هر تصویر · حداکثر ۲۰ فایل</small>

            </label>

            <div id="selectedFiles" class="selected-files"></div>

            <div class="upload-footer">
                <span id="fileCount">هنوز فایلی انتخاب نشده است</span>

                <button type="submit" class="media-submit-btn" id="uploadButton" disabled>
                    آپلود تصاویر
                </button>
            </div>

        </form>
    </div>

    {{-- Messages --}}
    @if(session('success'))
        <div class="media-alert success-alert">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="media-alert error-alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Library --}}
    <div class="media-library">

        <div class="library-heading">
            <div>
                <h3>تمام رسانه‌ها</h3>
                <span>{{ number_format($media->total()) }} فایل ثبت شده</span>
            </div>
        </div>

        {{-- Filters --}}
        <form action="{{ route('admin.media.index') }}"
              method="GET"
              class="media-filters">

            <div class="media-search">
                <span>⌕</span>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="جستجوی نام تصویر، فایل یا Alt...">
            </div>

            <select name="type">
                <option value="">همه فایل‌ها</option>
                <option value="image" @selected(request('type') === 'image')>
                    تصاویر
                </option>
                <option value="other" @selected(request('type') === 'other')>
                    سایر فایل‌ها
                </option>
            </select>

            <button type="submit">جستجو</button>

            @if(request()->hasAny(['search', 'type']))
                <a href="{{ route('admin.media.index') }}" class="clear-filter">
                    پاک کردن فیلتر
                </a>
            @endif

        </form>

        {{-- Media Grid --}}
        @if($media->count())

            <div class="media-grid">

                @foreach($media as $item)

                    <div class="media-item">

                        <div class="media-preview">

                            <img src="{{ $item->url }}"
                                 alt="{{ $item->alt_text ?: $item->name }}"
                                 loading="lazy">

                            <div class="media-overlay">
                                <button type="button"
                                        class="preview-button"
                                        onclick="openMediaPreview('{{ $item->url }}', '{{ addslashes($item->name) }}')">
                                    مشاهده تصویر
                                </button>
                            </div>

                        </div>

                        <div class="media-item-content">

                            <div class="media-item-title">
                                <strong title="{{ $item->name }}">
                                    {{ $item->name }}
                                </strong>
                                <span>{{ strtoupper($item->extension) }}</span>
                            </div>

                            <div class="media-meta">
                                <span>{{ $item->size_for_humans }}</span>
                                <span>{{ $item->created_at->format('Y/m/d') }}</span>
                            </div>

                            <div class="media-actions">

                                <button type="button"
                                        class="media-action edit-action"
                                        onclick="toggleMediaEdit({{ $item->id }})">
                                    ✎ ویرایش
                                </button>

                                <button type="button"
                                        class="media-action copy-action"
                                        onclick="copyMediaUrl('{{ $item->url }}')">
                                    ⧉ کپی لینک
                                </button>

                            </div>

                            {{-- Edit Form --}}
                            <div class="media-edit-box"
                                 id="mediaEdit{{ $item->id }}"
                                 hidden>

                                <form action="{{ route('admin.media.update', $item) }}"
                                      method="POST">

                                    @csrf
                                    @method('PUT')

                                    <label>نام تصویر</label>
                                    <input type="text"
                                           name="name"
                                           value="{{ $item->name }}"
                                           required>

                                    <label>متن جایگزین (Alt)</label>
                                    <input type="text"
                                           name="alt_text"
                                           value="{{ $item->alt_text }}"
                                           placeholder="توضیح تصویر برای موتورهای جستجو">

                                    <label>عنوان تصویر</label>
                                    <input type="text"
                                           name="title"
                                           value="{{ $item->title }}">

                                    <label>توضیحات تصویر</label>
                                    <textarea name="caption"
                                              rows="2">{{ $item->caption }}</textarea>

                                    <button type="submit" class="save-media-btn">
                                        ذخیره تغییرات
                                    </button>

                                </form>
                            </div>

                            <div class="media-delete">
                                <form action="{{ route('admin.media.destroy', $item) }}"
                                      method="POST"
                                      onsubmit="return confirm('آیا از حذف این تصویر مطمئن هستید؟')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit">
                                        حذف تصویر
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>

                @endforeach

            </div>

            <div class="media-pagination">
                {{ $media->links() }}
            </div>

        @else

            <div class="media-empty">
                <div>▧</div>
                <h3>هنوز تصویری ثبت نشده است</h3>
                <p>با آپلود اولین تصاویر، کتابخانه رسانه‌های شما ساخته می‌شود.</p>
            </div>

        @endif

    </div>

</div>

{{-- Image Preview Modal --}}
<div class="media-modal" id="mediaPreviewModal">
    <div class="media-modal-content">

        <button type="button"
                class="modal-close"
                onclick="closeMediaPreview()">×</button>

        <img src="" id="mediaPreviewImage" alt="">

        <div id="mediaPreviewTitle"></div>

    </div>
</div>

<style>

.media-page {
    direction: rtl;
    color: #233b62;
}

.media-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 25px;
}

.media-header h2 {
    font-size: 21px;
    margin: 0 0 7px;
    font-weight: 800;
}

.media-header p,
.media-section-heading p {
    color: #8993a5;
    font-size: 13px;
    margin: 0;
}

.media-upload-btn,
.media-submit-btn {
    background: #f05a28;
    color: white;
    border: 0;
    border-radius: 10px;
    padding: 12px 19px;
    text-decoration: none;
    font-family: inherit;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
}

.media-upload-btn:hover,
.media-submit-btn:hover {
    background: #d94a1f;
    color: white;
}

.media-upload-btn span {
    font-size: 20px;
    margin-left: 5px;
}

.media-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    margin-bottom: 22px;
}

.media-stat-card {
    background: #fff;
    border: 1px solid #edf0f5;
    border-radius: 13px;
    padding: 19px;
    display: flex;
    align-items: center;
    gap: 14px;
}

.stat-icon {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    display: grid;
    place-items: center;
    font-size: 23px;
}

.stat-icon-blue {
    background: #edf3ff;
    color: #4775c7;
}

.stat-icon-orange {
    background: #fff1eb;
    color: #f05a28;
}

.stat-icon-green {
    background: #e9f8f0;
    color: #229d67;
}

.media-stat-card span {
    display: block;
    font-size: 12px;
    color: #8b95a6;
    margin-bottom: 5px;
}

.media-stat-card strong {
    font-size: 19px;
    font-weight: 800;
}

.media-upload-card,
.media-library {
    background: #fff;
    border: 1px solid #edf0f5;
    border-radius: 14px;
    padding: 22px;
    margin-bottom: 22px;
}

.media-section-heading,
.library-heading {
    margin-bottom: 18px;
}

.media-section-heading h3,
.library-heading h3 {
    margin: 0 0 6px;
    font-size: 16px;
    font-weight: 800;
}

.media-dropzone {
    border: 2px dashed #d9e0ec;
    border-radius: 13px;
    background: #fafbfe;
    min-height: 190px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: .2s;
    padding: 20px;
    text-align: center;
}

.media-dropzone:hover,
.media-dropzone.drag-active {
    border-color: #f05a28;
    background: #fff8f5;
}

.dropzone-icon {
    width: 52px;
    height: 52px;
    border-radius: 15px;
    background: #fff0e9;
    color: #f05a28;
    font-size: 30px;
    display: grid;
    place-items: center;
    margin-bottom: 12px;
}

.media-dropzone strong {
    font-size: 15px;
    margin-bottom: 7px;
}

.media-dropzone span {
    font-size: 13px;
    color: #718096;
}

.media-dropzone small {
    margin-top: 12px;
    color: #a0a9b7;
    font-size: 11px;
}

.selected-files {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 15px;
}

.selected-file {
    background: #f5f7fb;
    border: 1px solid #e8edf5;
    padding: 8px 12px;
    border-radius: 8px;
    font-size: 12px;
    color: #52617a;
}

.upload-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 18px;
    gap: 10px;
}

.upload-footer span {
    color: #8a94a5;
    font-size: 12px;
}

.media-submit-btn:disabled {
    opacity: .45;
    cursor: not-allowed;
}

.media-alert {
    padding: 14px 17px;
    border-radius: 10px;
    margin-bottom: 18px;
    font-size: 13px;
}

.success-alert {
    background: #eaf8f0;
    color: #198754;
}

.error-alert {
    background: #fff0f0;
    color: #d33;
}

.library-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.library-heading span {
    color: #98a1af;
    font-size: 12px;
}

.media-filters {
    display: flex;
    gap: 10px;
    margin-bottom: 22px;
    flex-wrap: wrap;
}

.media-search {
    flex: 1;
    min-width: 200px;
    display: flex;
    align-items: center;
    gap: 8px;
    border: 1px solid #e5eaf1;
    border-radius: 9px;
    padding: 0 12px;
}

.media-search span {
    font-size: 21px;
    color: #98a3b5;
}

.media-search input {
    border: 0;
    outline: none;
    width: 100%;
    height: 42px;
    font-family: inherit;
    font-size: 12px;
    background: transparent;
}

.media-filters select {
    border: 1px solid #e5eaf1;
    border-radius: 9px;
    padding: 0 12px;
    font-family: inherit;
    min-width: 140px;
    background: white;
    color: #52617a;
}

.media-filters button {
    background: #233b62;
    color: white;
    border: 0;
    padding: 0 18px;
    border-radius: 9px;
    font-family: inherit;
    cursor: pointer;
}

.clear-filter {
    display: flex;
    align-items: center;
    color: #f05a28;
    font-size: 12px;
    text-decoration: none;
}

.media-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 17px;
}

.media-item {
    border: 1px solid #edf0f5;
    border-radius: 12px;
    overflow: hidden;
    min-width: 0;
    transition: .2s;
}

.media-item:hover {
    border-color: #d9dfeb;
    box-shadow: 0 5px 20px rgba(35,59,98,.06);
}

.media-preview {
    height: 175px;
    background: #f5f7fa;
    position: relative;
    overflow: hidden;
}

.media-preview img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 8px;
}

.media-overlay {
    position: absolute;
    inset: 0;
    background: rgba(25,39,62,.48);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: .2s;
}

.media-item:hover .media-overlay {
    opacity: 1;
}

.preview-button {
    border: 0;
    background: white;
    color: #233b62;
    padding: 9px 14px;
    border-radius: 8px;
    font-family: inherit;
    font-size: 12px;
    cursor: pointer;
}

.media-item-content {
    padding: 13px;
}

.media-item-title {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.media-item-title strong {
    font-size: 12px;
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
}

.media-item-title span {
    color: #f05a28;
    background: #fff2ed;
    padding: 4px 6px;
    border-radius: 5px;
    font-size: 9px;
    flex-shrink: 0;
}

.media-meta {
    display: flex;
    justify-content: space-between;
    color: #9aa4b3;
    font-size: 10px;
    margin-top: 9px;
}

.media-actions {
    display: flex;
    gap: 7px;
    margin-top: 13px;
}

.media-action {
    flex: 1;
    border: 1px solid #e8edf4;
    background: #fff;
    border-radius: 7px;
    padding: 7px 4px;
    font-family: inherit;
    font-size: 10px;
    cursor: pointer;
}

.edit-action {
    color: #233b62;
}

.copy-action {
    color: #229d67;
}

.media-edit-box {
    margin-top: 13px;
    padding-top: 13px;
    border-top: 1px solid #edf0f5;
}

.media-edit-box label {
    display: block;
    font-size: 11px;
    margin: 10px 0 5px;
    color: #63718a;
}

.media-edit-box input,
.media-edit-box textarea {
    width: 100%;
    border: 1px solid #e5eaf1;
    border-radius: 7px;
    padding: 9px;
    font-family: inherit;
    font-size: 11px;
    outline: none;
    box-sizing: border-box;
}

.media-edit-box input:focus,
.media-edit-box textarea:focus {
    border-color: #f05a28;
}

.save-media-btn {
    width: 100%;
    border: 0;
    background: #233b62;
    color: white;
    border-radius: 7px;
    padding: 9px;
    font-family: inherit;
    margin-top: 12px;
    cursor: pointer;
    font-size: 11px;
}

.media-delete {
    text-align: left;
    margin-top: 9px;
}

.media-delete button {
    background: transparent;
    border: 0;
    color: #dc5555;
    font-family: inherit;
    font-size: 11px;
    cursor: pointer;
}

.media-pagination {
    margin-top: 25px;
}

.media-empty {
    text-align: center;
    padding: 65px 15px;
}

.media-empty div {
    font-size: 48px;
    color: #cbd3df;
}

.media-empty h3 {
    font-size: 16px;
    margin: 12px 0 7px;
}

.media-empty p {
    color: #98a1af;
    font-size: 12px;
}

.media-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(12,22,40,.85);
    align-items: center;
    justify-content: center;
    padding: 25px;
}

.media-modal.active {
    display: flex;
}

.media-modal-content {
    position: relative;
    max-width: 850px;
    max-height: 90vh;
    text-align: center;
}

.media-modal-content img {
    max-width: 100%;
    max-height: 78vh;
    object-fit: contain;
    border-radius: 10px;
}

#mediaPreviewTitle {
    color: white;
    font-size: 13px;
    margin-top: 10px;
}

.modal-close {
    position: absolute;
    left: -12px;
    top: -16px;
    width: 35px;
    height: 35px;
    background: white;
    border: 0;
    border-radius: 50%;
    font-size: 24px;
    cursor: pointer;
}

@media(max-width: 1100px) {
    .media-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media(max-width: 750px) {
    .media-stats {
        grid-template-columns: 1fr;
    }

    .media-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .media-header {
        align-items: flex-start;
        flex-direction: column;
    }
}

@media(max-width: 480px) {
    .media-grid {
        grid-template-columns: 1fr;
    }

    .media-filters {
        flex-direction: column;
    }

    .media-filters select,
    .media-filters button {
        height: 42px;
    }
}

</style>

<script>

const mediaInput = document.getElementById('mediaFiles');
const dropzone = document.getElementById('mediaDropzone');
const selectedFiles = document.getElementById('selectedFiles');
const fileCount = document.getElementById('fileCount');
const uploadButton = document.getElementById('uploadButton');

let selectedMediaFiles = [];

function updateSelectedFiles(files) {

    selectedMediaFiles = Array.from(files);

    selectedFiles.innerHTML = '';

    if (selectedMediaFiles.length > 20) {
        alert('حداکثر ۲۰ تصویر می‌توانید انتخاب کنید.');
        selectedMediaFiles = [];
        mediaInput.value = '';
    }

    selectedMediaFiles.forEach(file => {

        const item = document.createElement('div');

        item.className = 'selected-file';
        item.textContent = file.name;

        selectedFiles.appendChild(item);
    });

    fileCount.textContent = selectedMediaFiles.length
        ? selectedMediaFiles.length + ' فایل انتخاب شده'
        : 'هنوز فایلی انتخاب نشده است';

    uploadButton.disabled = selectedMediaFiles.length === 0;
}

mediaInput.addEventListener('change', function() {
    updateSelectedFiles(this.files);
});

dropzone.addEventListener('dragover', function(e) {
    e.preventDefault();
    dropzone.classList.add('drag-active');
});

dropzone.addEventListener('dragleave', function() {
    dropzone.classList.remove('drag-active');
});

dropzone.addEventListener('drop', function(e) {
    e.preventDefault();
    dropzone.classList.remove('drag-active');

    const files = Array.from(e.dataTransfer.files);

    if (files.length > 20) {
        alert('حداکثر ۲۰ تصویر می‌توانید انتخاب کنید.');
        return;
    }

    const transfer = new DataTransfer();

    files.forEach(file => transfer.items.add(file));

    mediaInput.files = transfer.files;

    updateSelectedFiles(transfer.files);
});

document.getElementById('mediaUploadForm').addEventListener('submit', function() {
    uploadButton.disabled = true;
    uploadButton.textContent = 'در حال آپلود...';
});

function toggleMediaEdit(id) {

    const box = document.getElementById('mediaEdit' + id);

    box.hidden = !box.hidden;
}

function copyMediaUrl(url) {

    if (navigator.clipboard && window.isSecureContext) {

        navigator.clipboard.writeText(url).then(function() {
            alert('لینک تصویر کپی شد.');
        });

    } else {

        const input = document.createElement('textarea');
        input.value = url;

        document.body.appendChild(input);

        input.select();
        document.execCommand('copy');

        input.remove();

        alert('لینک تصویر کپی شد.');
    }
}

function openMediaPreview(url, title) {

    document.getElementById('mediaPreviewImage').src = url;
    document.getElementById('mediaPreviewTitle').textContent = title;

    document.getElementById('mediaPreviewModal').classList.add('active');
}

function closeMediaPreview() {

    document.getElementById('mediaPreviewModal').classList.remove('active');
}

document.getElementById('mediaPreviewModal').addEventListener('click', function(e) {

    if (e.target === this) {
        closeMediaPreview();
    }

});

</script>

@endsection
