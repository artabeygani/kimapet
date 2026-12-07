<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query()->withCount('orders');

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $customers = $query->latest()->paginate(15)->withQueryString();

        $totalCustomers = Customer::count();
        $activeCustomers = Customer::where('status', 'active')->count();
        $inactiveCustomers = Customer::where('status', 'inactive')->count();

        return view('admin.customers.index', compact(
            'customers',
            'totalCustomers',
            'activeCustomers',
            'inactiveCustomers'
        ));
    }

    public function show(Customer $customer)
    {
        $orders = $customer->orders()
            ->latest()
            ->paginate(10);

        return view('admin.customers.show', compact(
            'customer',
            'orders'
        ));
    }

    public function updateStatus(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:active,inactive'],
        ]);

        $customer->update($validated);

        return back()->with('success', 'وضعیت مشتری با موفقیت تغییر کرد.');
    }


public function storeAddress(Request $request, Customer $customer)
{
    $validated = $request->validate([
        'title' => ['nullable', 'string', 'max:100'],
        'recipient_name' => ['required', 'string', 'max:150'],
        'recipient_mobile' => ['required', 'regex:/^09[0-9]{9}$/'],
        'province' => ['required', 'string', 'max:100'],
        'city' => ['required', 'string', 'max:100'],
        'address' => ['required', 'string', 'max:2000'],
        'postal_code' => ['nullable', 'string', 'max:20'],
    ], [
        'recipient_name.required' => 'نام گیرنده الزامی است.',
        'recipient_mobile.required' => 'شماره موبایل گیرنده الزامی است.',
        'recipient_mobile.regex' => 'شماره موبایل باید با 09 شروع شود و 11 رقم باشد.',
        'province.required' => 'استان را وارد کنید.',
        'city.required' => 'شهر را وارد کنید.',
        'address.required' => 'نشانی را وارد کنید.',
    ]);

    $isDefault = $request->boolean('is_default');

    \Illuminate\Support\Facades\DB::transaction(function () use (
        $customer,
        $validated,
        $isDefault
    ) {
        if ($isDefault) {
            $customer->addresses()->update(['is_default' => false]);
        }

        $validated['is_default'] = $isDefault;

        $customer->addresses()->create($validated);
    });

    return back()->with('success', 'آدرس مشتری با موفقیت ثبت شد.');
}

public function updateAddress(Request $request, Customer $customer, int $address)
{
    $customerAddress = $customer->addresses()->findOrFail($address);

    $validated = $request->validate([
        'title' => ['nullable', 'string', 'max:100'],
        'recipient_name' => ['required', 'string', 'max:150'],
        'recipient_mobile' => ['required', 'regex:/^09[0-9]{9}$/'],
        'province' => ['required', 'string', 'max:100'],
        'city' => ['required', 'string', 'max:100'],
        'address' => ['required', 'string', 'max:2000'],
        'postal_code' => ['nullable', 'string', 'max:20'],
    ], [
        'recipient_name.required' => 'نام گیرنده الزامی است.',
        'recipient_mobile.required' => 'شماره موبایل گیرنده الزامی است.',
        'recipient_mobile.regex' => 'شماره موبایل باید با 09 شروع شود و 11 رقم باشد.',
        'province.required' => 'استان را وارد کنید.',
        'city.required' => 'شهر را وارد کنید.',
        'address.required' => 'نشانی را وارد کنید.',
    ]);

    $isDefault = $request->boolean('is_default');

    \Illuminate\Support\Facades\DB::transaction(function () use (
        $customer,
        $customerAddress,
        $validated,
        $isDefault
    ) {
        if ($isDefault) {
            $customer->addresses()->update(['is_default' => false]);
        }

        $validated['is_default'] = $isDefault;

        $customerAddress->update($validated);
    });

    return back()->with('success', 'آدرس مشتری با موفقیت ویرایش شد.');
}

public function destroyAddress(Customer $customer, int $address)
{
    $customerAddress = $customer->addresses()->findOrFail($address);

    $customerAddress->delete();

    return back()->with('success', 'آدرس مشتری حذف شد.');
}

}
