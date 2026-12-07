<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Discount;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DiscountController extends Controller
{
    public function index(Request $request)
    {
        $query = Discount::query();

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $discounts = $query->latest()->paginate(15)->withQueryString();

        $totalDiscounts = Discount::count();
        $activeDiscounts = Discount::where('is_active', true)->count();
        $inactiveDiscounts = Discount::where('is_active', false)->count();

        return view('admin.discounts.index', compact(
            'discounts',
            'totalDiscounts',
            'activeDiscounts',
            'inactiveDiscounts'
        ));
    }

    public function create()
    {
        return view('admin.discounts.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateDiscount($request);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->boolean('is_active');

        Discount::create($validated);

        return redirect()
            ->route('admin.discounts.index')
            ->with('success', 'کد تخفیف با موفقیت ایجاد شد.');
    }

    public function edit(Discount $discount)
    {
        return view('admin.discounts.edit', compact('discount'));
    }

    public function update(Request $request, Discount $discount)
    {
        $validated = $this->validateDiscount($request, $discount);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->boolean('is_active');

        $discount->update($validated);

        return redirect()
            ->route('admin.discounts.index')
            ->with('success', 'کد تخفیف با موفقیت ویرایش شد.');
    }

    public function destroy(Discount $discount)
    {
        $discount->delete();

        return back()->with('success', 'کد تخفیف حذف شد.');
    }

    public function toggleStatus(Discount $discount)
    {
        $discount->update([
            'is_active' => !$discount->is_active,
        ]);

        return back()->with('success', 'وضعیت کد تخفیف تغییر کرد.');
    }

    private function validateDiscount(Request $request, ?Discount $discount = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],

            'code' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Za-z0-9_-]+$/',
                Rule::unique('discounts', 'code')->ignore($discount?->id),
            ],

            'type' => ['required', Rule::in(['percentage', 'fixed'])],

            'value' => [
                'required',
                'numeric',
                'gt:0',
                $request->input('type') === 'percentage' ? 'lte:100' : 'max:999999999999',
            ],

            'min_order_amount' => ['nullable', 'numeric', 'min:0'],
            'max_discount_amount' => ['nullable', 'numeric', 'gt:0'],

            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'usage_limit_per_customer' => ['nullable', 'integer', 'min:1'],

            'starts_at' => ['nullable', 'date'],
            'expires_at' => [
                'nullable',
                'date',
                'after_or_equal:starts_at',
            ],

            'description' => ['nullable', 'string', 'max:2000'],
        ], [
            'title.required' => 'عنوان تخفیف را وارد کنید.',
            'code.required' => 'کد تخفیف را وارد کنید.',
            'code.unique' => 'این کد تخفیف قبلاً ثبت شده است.',
            'code.regex' => 'کد تخفیف فقط می‌تواند شامل حروف انگلیسی، عدد، خط تیره و زیرخط باشد.',
            'type.required' => 'نوع تخفیف را انتخاب کنید.',
            'value.required' => 'مقدار تخفیف را وارد کنید.',
            'value.gt' => 'مقدار تخفیف باید بیشتر از صفر باشد.',
            'value.lte' => 'درصد تخفیف نمی‌تواند بیشتر از ۱۰۰ باشد.',
            'expires_at.after_or_equal' => 'تاریخ پایان نباید قبل از تاریخ شروع باشد.',
        ]);
    }
}
