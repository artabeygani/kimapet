<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [

            // اطلاعات فروشگاه
            [
                'key' => 'store_name',
                'value' => 'پت‌شاپ پینو',
                'type' => 'text',
                'group' => 'general',
                'label' => 'نام فروشگاه',
                'description' => 'نام اصلی فروشگاه',
                'sort_order' => 1,
            ],
            [
                'key' => 'site_title',
                'value' => 'پت‌شاپ پینو | خرید لوازم حیوانات خانگی',
                'type' => 'text',
                'group' => 'general',
                'label' => 'عنوان سایت',
                'description' => 'عنوانی که در مرورگر نمایش داده می‌شود',
                'sort_order' => 2,
            ],
            [
                'key' => 'store_description',
                'value' => 'فروشگاه تخصصی محصولات و لوازم حیوانات خانگی',
                'type' => 'textarea',
                'group' => 'general',
                'label' => 'توضیحات فروشگاه',
                'description' => 'معرفی کوتاه فروشگاه',
                'sort_order' => 3,
            ],
            [
                'key' => 'phone',
                'value' => '',
                'type' => 'text',
                'group' => 'general',
                'label' => 'شماره تماس',
                'description' => 'شماره تماس اصلی فروشگاه',
                'sort_order' => 4,
            ],
            [
                'key' => 'support_phone',
                'value' => '',
                'type' => 'text',
                'group' => 'general',
                'label' => 'شماره پشتیبانی',
                'description' => 'شماره تماس پشتیبانی مشتریان',
                'sort_order' => 5,
            ],
            [
                'key' => 'email',
                'value' => '',
                'type' => 'email',
                'group' => 'general',
                'label' => 'ایمیل فروشگاه',
                'description' => 'ایمیل رسمی فروشگاه',
                'sort_order' => 6,
            ],
            [
                'key' => 'address',
                'value' => '',
                'type' => 'textarea',
                'group' => 'general',
                'label' => 'آدرس فروشگاه',
                'description' => 'آدرس و اطلاعات مکانی فروشگاه',
                'sort_order' => 7,
            ],
            [
                'key' => 'logo',
                'value' => '',
                'type' => 'text',
                'group' => 'general',
                'label' => 'مسیر لوگو',
                'description' => 'مسیر فایل لوگوی فروشگاه',
                'sort_order' => 8,
            ],
            [
                'key' => 'favicon',
                'value' => '',
                'type' => 'text',
                'group' => 'general',
                'label' => 'مسیر فاوآیکون',
                'description' => 'مسیر آیکون مرورگر',
                'sort_order' => 9,
            ],

            // تنظیمات سئو
            [
                'key' => 'meta_title',
                'value' => 'پت‌شاپ پینو | خرید آنلاین محصولات حیوانات خانگی',
                'type' => 'text',
                'group' => 'seo',
                'label' => 'عنوان سئو',
                'description' => 'عنوان اصلی سایت برای موتورهای جستجو',
                'sort_order' => 1,
            ],
            [
                'key' => 'meta_description',
                'value' => '',
                'type' => 'textarea',
                'group' => 'seo',
                'label' => 'توضیحات متا',
                'description' => 'توضیحات اصلی سایت در نتایج جستجو',
                'sort_order' => 2,
            ],
            [
                'key' => 'og_image',
                'value' => '',
                'type' => 'text',
                'group' => 'seo',
                'label' => 'تصویر اشتراک‌گذاری',
                'description' => 'مسیر تصویر پیش‌نمایش شبکه‌های اجتماعی',
                'sort_order' => 3,
            ],

            // تنظیمات فروش
            [
                'key' => 'currency',
                'value' => 'تومان',
                'type' => 'text',
                'group' => 'sales',
                'label' => 'واحد پول',
                'description' => 'واحد نمایش قیمت محصولات',
                'sort_order' => 1,
            ],
            [
                'key' => 'min_order_amount',
                'value' => '0',
                'type' => 'number',
                'group' => 'sales',
                'label' => 'حداقل مبلغ سفارش',
                'description' => 'حداقل مبلغ مجاز برای ثبت سفارش',
                'sort_order' => 2,
            ],
            [
                'key' => 'store_status',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'sales',
                'label' => 'فعال بودن فروشگاه',
                'description' => 'با غیرفعال کردن، امکان خرید متوقف می‌شود',
                'sort_order' => 3,
            ],
            [
                'key' => 'allow_guest_checkout',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'sales',
                'label' => 'اجازه خرید بدون ورود',
                'description' => 'مشتری بتواند بدون ساخت حساب خرید کند',
                'sort_order' => 4,
            ],

            // ارسال و تحویل
            [
                'key' => 'shipping_cost',
                'value' => '0',
                'type' => 'number',
                'group' => 'shipping',
                'label' => 'هزینه ارسال پیش‌فرض',
                'description' => 'هزینه ارسال در حالت عادی',
                'sort_order' => 1,
            ],
            [
                'key' => 'free_shipping_threshold',
                'value' => '0',
                'type' => 'number',
                'group' => 'shipping',
                'label' => 'حداقل خرید برای ارسال رایگان',
                'description' => 'صفر به معنی غیرفعال بودن ارسال رایگان است',
                'sort_order' => 2,
            ],
            [
                'key' => 'estimated_delivery',
                'value' => '۲ تا ۴ روز کاری',
                'type' => 'text',
                'group' => 'shipping',
                'label' => 'زمان تقریبی تحویل',
                'description' => 'زمان معمول تحویل سفارش',
                'sort_order' => 3,
            ],
            [
                'key' => 'shipping_description',
                'value' => '',
                'type' => 'textarea',
                'group' => 'shipping',
                'label' => 'توضیحات ارسال',
                'description' => 'توضیحات تکمیلی روش‌های ارسال',
                'sort_order' => 4,
            ],

            // روش‌های پرداخت
            [
                'key' => 'payment_online_enabled',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'payment',
                'label' => 'پرداخت آنلاین',
                'description' => 'فعال بودن پرداخت از طریق درگاه بانکی',
                'sort_order' => 1,
            ],
            [
                'key' => 'payment_cod_enabled',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'payment',
                'label' => 'پرداخت در محل',
                'description' => 'امکان پرداخت هنگام تحویل سفارش',
                'sort_order' => 2,
            ],
            [
                'key' => 'payment_card_enabled',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'payment',
                'label' => 'کارت به کارت',
                'description' => 'امکان پرداخت کارت به کارت',
                'sort_order' => 3,
            ],
            [
                'key' => 'card_number',
                'value' => '',
                'type' => 'text',
                'group' => 'payment',
                'label' => 'شماره کارت',
                'description' => 'شماره کارت مقصد برای کارت به کارت',
                'sort_order' => 4,
            ],
            [
                'key' => 'card_holder',
                'value' => '',
                'type' => 'text',
                'group' => 'payment',
                'label' => 'نام صاحب کارت',
                'description' => 'نام صاحب حساب مقصد',
                'sort_order' => 5,
            ],

            // شبکه‌های اجتماعی
            [
                'key' => 'instagram_url',
                'value' => '',
                'type' => 'url',
                'group' => 'social',
                'label' => 'آدرس اینستاگرام',
                'description' => 'لینک صفحه اینستاگرام',
                'sort_order' => 1,
            ],
            [
                'key' => 'telegram_url',
                'value' => '',
                'type' => 'url',
                'group' => 'social',
                'label' => 'آدرس تلگرام',
                'description' => 'لینک کانال یا صفحه تلگرام',
                'sort_order' => 2,
            ],
            [
                'key' => 'whatsapp_number',
                'value' => '',
                'type' => 'text',
                'group' => 'social',
                'label' => 'شماره واتساپ',
                'description' => 'شماره واتساپ پشتیبانی',
                'sort_order' => 3,
            ],
        ];

        foreach ($settings as $setting) {
            Setting::firstOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
