
@extends('admin.layouts.app')

@section('title', 'تنظیمات')
@section('header', 'تنظیمات فروشگاه')

@section('content')

@php
    $groupIcons = [
        'general' => '🏪',
        'seo' => '🔎',
        'sales' => '🛒',
        'shipping' => '🚚',
        'payment' => '💳',
        'social' => '🌐',
    ];

    $groupDescriptions = [
        'general' => 'اطلاعات اصلی و مشخصات تماس فروشگاه را مدیریت کنید.',
        'seo' => 'عنوان‌ها و توضیحات مربوط به موتورهای جستجو را تنظیم کنید.',
        'sales' => 'قوانین فروش و شرایط ثبت سفارش را مشخص کنید.',
        'shipping' => 'هزینه‌ها و شرایط ارسال سفارش‌ها را مدیریت کنید.',
        'payment' => 'روش‌های پرداخت قابل استفاده برای مشتریان را مشخص کنید.',
        'social' => 'لینک شبکه‌های اجتماعی و راه‌های ارتباطی را وارد کنید.',
    ];
@endphp

<div class="settings-page">

    {{-- پیام موفقیت --}}
    @if(session('success'))
        <div class="settings-alert success-alert">
            <span>✓</span>
            {{ session('success') }}
        </div>
    @endif

    {{-- خطاها --}}
    @if($errors->any())
        <div class="settings-alert error-alert">
            <strong>لطفاً موارد زیر را بررسی کنید:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- معرفی صفحه --}}
    <div class="settings-intro">
        <div>
            <h2>تنظیمات فروشگاه</h2>
            <p>اطلاعات و امکانات فروشگاه پینو را از این قسمت مدیریت کنید.</p>
        </div>

        <div class="settings-intro-icon">⚙️</div>
    </div>

    <div class="settings-layout">

        {{-- منوی تنظیمات --}}
        <aside class="settings-sidebar">
            <div class="settings-sidebar-title">بخش‌های تنظیمات</div>

            @foreach($groups as $key => $label)
                <a href="{{ route('admin.settings.index', ['group' => $key]) }}"
                   class="settings-tab {{ $activeGroup === $key ? 'active' : '' }}">

                    <span class="settings-tab-icon">
                        {{ $groupIcons[$key] ?? '⚙️' }}
                    </span>

                    <span>{{ $label }}</span>

                    @if($activeGroup === $key)
                        <span class="settings-tab-arrow">←</span>
                    @endif
                </a>
            @endforeach
        </aside>

        {{-- محتوای تنظیمات --}}
        <main class="settings-main">

            <div class="settings-main-header">
                <div>
                    <h3>
                        {{ $groupIcons[$activeGroup] ?? '⚙️' }}
                        {{ $groups[$activeGroup] }}
                    </h3>

                    <p>
                        {{ $groupDescriptions[$activeGroup] ?? '' }}
                    </p>
                </div>
            </div>

            @if($settings->isNotEmpty())

                <form action="{{ route('admin.settings.update') }}"
                      method="POST"
                      class="settings-form">

                    @csrf
                    @method('PUT')

                    <input type="hidden" name="group" value="{{ $activeGroup }}">

                    <div class="settings-fields">

                        @foreach($settings as $setting)

                            @php
                                $fieldValue = old(
                                    'settings.' . $setting->key,
                                    $setting->value
                                );
                            @endphp

                            <div class="setting-field {{ $setting->type === 'boolean' ? 'boolean-field' : '' }}">

                                <div class="setting-field-info">
                                    <label for="setting_{{ $setting->key }}">
                                        {{ $setting->label ?? $setting->key }}
                                    </label>

                                    @if($setting->description)
                                        <small>{{ $setting->description }}</small>
                                    @endif
                                </div>

                                <div class="setting-field-control">

                                    @if($setting->type === 'textarea')

                                        <textarea
                                            id="setting_{{ $setting->key }}"
                                            name="settings[{{ $setting->key }}]"
                                            rows="4"
                                            class="setting-input"
                                            placeholder="مقدار موردنظر را وارد کنید..."
                                        >{{ $fieldValue }}</textarea>

                                    @elseif($setting->type === 'boolean')

                                        <input type="hidden"
                                               name="settings[{{ $setting->key }}]"
                                               value="0">

                                        <label class="switch-control">
                                            <input
                                                type="checkbox"
                                                id="setting_{{ $setting->key }}"
                                                name="settings[{{ $setting->key }}]"
                                                value="1"
                                                {{ (string) $fieldValue === '1' ? 'checked' : '' }}
                                            >
                                            <span class="switch-slider"></span>
                                        </label>

                                        <span class="switch-label">
                                            {{ (string) $fieldValue === '1' ? 'فعال' : 'غیرفعال' }}
                                        </span>

                                    @else

                                        <input
                                            type="{{ in_array($setting->type, ['text', 'email', 'number', 'url']) ? $setting->type : 'text' }}"
                                            id="setting_{{ $setting->key }}"
                                            name="settings[{{ $setting->key }}]"
                                            value="{{ $fieldValue }}"
                                            class="setting-input"
                                            placeholder="مقدار را وارد کنید..."
                                            @if($setting->type === 'number') min="0" step="any" @endif
                                            @if($setting->type === 'email') dir="ltr" @endif
                                            @if($setting->type === 'url') dir="ltr" @endif
                                        >

                                    @endif

                                </div>

                            </div>

                        @endforeach

                    </div>

                    <div class="settings-form-footer">
                        <span class="settings-save-hint">
                            تغییرات این بخش پس از ذخیره اعمال می‌شوند.
                        </span>

                        <button type="submit" class="settings-save-btn">
                            <span>✓</span>
                            ذخیره تنظیمات
                        </button>
                    </div>

                </form>

            @else

                <div class="settings-empty">
                    <div>⚙️</div>
                    <h4>تنظیمی در این بخش وجود ندارد</h4>
                    <p>برای این قسمت هنوز گزینه‌ای تعریف نشده است.</p>
                </div>

            @endif

        </main>

    </div>

</div>

@endsection

@push('styles')
<style>
.settings-page {
    direction: rtl;
    color: #233b62;
    font-family: inherit;
}

.settings-alert {
    padding: 14px 18px;
    border-radius: 12px;
    margin-bottom: 18px;
    font-size: 13px;
    line-height: 1.9;
}

.success-alert {
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
}

.error-alert {
    background: #fff1f2;
    color: #be123c;
    border: 1px solid #fecdd3;
}

.error-alert ul {
    margin: 6px 0 0;
    padding-right: 20px;
}

.settings-intro {
    background: linear-gradient(110deg, #233b62, #314f7d);
    border-radius: 17px;
    padding: 25px 28px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #fff;
    margin-bottom: 22px;
    overflow: hidden;
}

.settings-intro h2 {
    font-size: 19px;
    font-weight: 800;
    margin: 0 0 9px;
}

.settings-intro p {
    font-size: 12px;
    color: #dce5f3;
    margin: 0;
}

.settings-intro-icon {
    width: 58px;
    height: 58px;
    background: rgba(255,255,255,.12);
    border: 1px solid rgba(255,255,255,.18);
    border-radius: 17px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 27px;
}

.settings-layout {
    display: grid;
    grid-template-columns: 245px minmax(0, 1fr);
    gap: 20px;
    align-items: start;
}

.settings-sidebar,
.settings-main {
    background: #fff;
    border: 1px solid #edf0f5;
    border-radius: 15px;
    box-shadow: 0 3px 15px rgba(35,59,98,.035);
}

.settings-sidebar {
    padding: 13px;
}

.settings-sidebar-title {
    font-size: 12px;
    font-weight: 800;
    color: #8792a5;
    padding: 10px 11px 15px;
}

.settings-tab {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 12px;
    border-radius: 10px;
    color: #56657b;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 5px;
    transition: .2s;
}

.settings-tab:hover {
    background: #f7f8fb;
    color: #233b62;
}

.settings-tab.active {
    background: #fff2ec;
    color: #e95125;
    font-weight: 800;
}

.settings-tab-icon {
    font-size: 17px;
    width: 23px;
    text-align: center;
}

.settings-tab-arrow {
    margin-right: auto;
    font-size: 16px;
}

.settings-main {
    overflow: hidden;
}

.settings-main-header {
    padding: 23px 25px;
    border-bottom: 1px solid #edf0f5;
}

.settings-main-header h3 {
    font-size: 16px;
    font-weight: 800;
    margin: 0 0 8px;
    color: #233b62;
}

.settings-main-header p {
    color: #8993a3;
    font-size: 12px;
    margin: 0;
}

.settings-fields {
    padding: 8px 25px;
}

.setting-field {
    display: grid;
    grid-template-columns: minmax(180px, 1fr) minmax(220px, 1.5fr);
    gap: 25px;
    align-items: center;
    padding: 20px 0;
    border-bottom: 1px solid #f0f2f6;
}

.setting-field:last-child {
    border-bottom: none;
}

.setting-field-info label {
    display: block;
    font-size: 13px;
    font-weight: 800;
    color: #344763;
    margin-bottom: 7px;
}

.setting-field-info small {
    display: block;
    color: #929bad;
    font-size: 11px;
    line-height: 1.9;
}

.setting-input {
    width: 100%;
    min-height: 43px;
    padding: 10px 13px;
    border: 1px solid #e2e7ef;
    border-radius: 9px;
    outline: none;
    background: #fff;
    color: #233b62;
    font-family: inherit;
    font-size: 12px;
    transition: .2s;
    box-sizing: border-box;
}

.setting-input:focus {
    border-color: #f05a28;
    box-shadow: 0 0 0 3px rgba(240,90,40,.09);
}

textarea.setting-input {
    resize: vertical;
    min-height: 95px;
    line-height: 1.9;
}

.setting-field-control {
    display: flex;
    align-items: center;
    gap: 12px;
}

.switch-control {
    position: relative;
    display: inline-block;
    width: 45px;
    height: 25px;
    flex-shrink: 0;
}

.switch-control input {
    opacity: 0;
    width: 0;
    height: 0;
}

.switch-slider {
    position: absolute;
    inset: 0;
    cursor: pointer;
    background: #d8dee8;
    border-radius: 30px;
    transition: .25s;
}

.switch-slider:before {
    content: "";
    position: absolute;
    width: 19px;
    height: 19px;
    right: 3px;
    top: 3px;
    background: white;
    border-radius: 50%;
    transition: .25s;
    box-shadow: 0 1px 4px rgba(0,0,0,.15);
}

.switch-control input:checked + .switch-slider {
    background: #f05a28;
}

.switch-control input:checked + .switch-slider:before {
    transform: translateX(-20px);
}

.switch-label {
    color: #778399;
    font-size: 11px;
}

.settings-form-footer {
    padding: 18px 25px;
    background: #fafbfc;
    border-top: 1px solid #edf0f5;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.settings-save-hint {
    color: #929bad;
    font-size: 11px;
}

.settings-save-btn {
    border: none;
    background: #f05a28;
    color: #fff;
    padding: 12px 22px;
    border-radius: 9px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s;
}

.settings-save-btn:hover {
    background: #d94a1f;
    transform: translateY(-1px);
}

.settings-save-btn span {
    margin-left: 6px;
}

.settings-empty {
    text-align: center;
    padding: 65px 20px;
}

.settings-empty div {
    font-size: 38px;
    margin-bottom: 15px;
}

.settings-empty h4 {
    font-size: 14px;
    color: #344763;
}

.settings-empty p {
    color: #929bad;
    font-size: 12px;
}

@media(max-width: 900px) {
    .settings-layout {
        grid-template-columns: 1fr;
    }

    .settings-sidebar {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
    }

    .settings-sidebar-title {
        width: 100%;
        padding-bottom: 8px;
    }

    .settings-tab {
        flex: 1 1 145px;
        margin: 0;
    }
}

@media(max-width: 600px) {
    .settings-intro {
        padding: 20px;
    }

    .settings-intro h2 {
        font-size: 16px;
    }

    .settings-layout {
        gap: 13px;
    }

    .setting-field {
        grid-template-columns: 1fr;
        gap: 12px;
        padding: 17px 0;
    }

    .settings-fields {
        padding: 5px 16px;
    }

    .settings-main-header {
        padding: 18px 16px;
    }

    .settings-form-footer {
        padding: 15px 16px;
        flex-direction: column;
        align-items: stretch;
    }

    .settings-save-btn {
        width: 100%;
    }

    .settings-save-hint {
        text-align: center;
    }
}
</style>
@endpush
