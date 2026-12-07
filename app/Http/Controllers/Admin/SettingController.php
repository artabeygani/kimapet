<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
    /**
     * نمایش صفحه تنظیمات
     */
    public function index(Request $request)
    {
        $groups = [
            'general' => 'اطلاعات فروشگاه',
            'seo' => 'تنظیمات سئو',
            'sales' => 'تنظیمات فروش',
            'shipping' => 'ارسال و تحویل',
            'payment' => 'روش‌های پرداخت',
            'social' => 'شبکه‌های اجتماعی',
        ];

        $activeGroup = $request->get('group', 'general');

        if (!array_key_exists($activeGroup, $groups)) {
            $activeGroup = 'general';
        }

        $settings = Setting::where('group', $activeGroup)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.settings.index', compact(
            'groups',
            'activeGroup',
            'settings'
        ));
    }

    /**
     * ذخیره تنظیمات
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'group' => [
                'required',
                'in:general,seo,sales,shipping,payment,social',
            ],
            'settings' => ['nullable', 'array'],
            'settings.*' => ['nullable', 'string', 'max:10000'],
        ], [
            'group.required' => 'گروه تنظیمات مشخص نشده است.',
            'settings.*.max' => 'مقدار واردشده بیش از حد مجاز است.',
        ]);

        $group = $validated['group'];
        $values = $validated['settings'] ?? [];

        DB::transaction(function () use ($group, $values) {
            foreach ($values as $key => $value) {
                Setting::where('key', $key)
                    ->where('group', $group)
                    ->update([
                        'value' => $value,
                        'updated_at' => now(),
                    ]);
            }
        });

        return redirect()
            ->route('admin.settings.index', ['group' => $group])
            ->with('success', 'تنظیمات با موفقیت ذخیره شد.');
    }
}
