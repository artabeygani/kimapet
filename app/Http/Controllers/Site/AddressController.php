<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerAddress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function index(): JsonResponse
    {
        $customer = $this->currentCustomer();
        if (! $customer) return $this->unauth();

        $addresses = $customer->addresses()
            ->orderByDesc('is_default')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'ok'        => true,
            'addresses' => $addresses->map(fn ($a) => $this->payload($a))->values()->all(),
            'csrf'      => csrf_token(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $customer = $this->currentCustomer();
        if (! $customer) return $this->unauth();

        $data = $this->validateAddress($request);

        $isDefault = ! empty($data['is_default']) || $customer->addresses()->count() === 0;

        if ($isDefault) {
            $customer->addresses()->update(['is_default' => false]);
        }

        $address = $customer->addresses()->create([
            'title'            => $data['title']            ?? null,
            'recipient_name'   => $data['recipient_name'],
            'recipient_mobile' => $data['recipient_mobile'],
            'province'         => $data['province'],
            'city'             => $data['city'],
            'address'          => $data['address'],
            'postal_code'      => $data['postal_code']      ?? null,
            'is_default'       => $isDefault,
        ]);

        // ✅ مطمئن شو مدل با همه فیلدها برگرده
        $address->refresh();

        // ✅ اگه کاربر نامش خالیه، از این آدرس پر کن
        if (empty($customer->name) && ! empty($address->recipient_name)) {
            $customer->name = $address->recipient_name;
            $customer->save();
        }

        return response()->json([
            'ok'      => true,
            'message' => 'آدرس اضافه شد.',
            'address' => $this->payload($address),
            'user'    => [
                'name' => $customer->name,
            ],
            'csrf'    => csrf_token(),
        ]);
    }

    public function update(Request $request, CustomerAddress $address): JsonResponse
    {
        $customer = $this->currentCustomer();
        if (! $customer) return $this->unauth();

        if ((int) $address->customer_id !== (int) $customer->id) {
            return response()->json(['ok' => false, 'message' => 'دسترسی غیرمجاز.'], 403);
        }

        $data = $this->validateAddress($request);

        $isDefault = ! empty($data['is_default']);

        if ($isDefault) {
            $customer->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
        }

        $address->title            = $data['title']            ?? null;
        $address->recipient_name   = $data['recipient_name'];
        $address->recipient_mobile = $data['recipient_mobile'];
        $address->province         = $data['province'];
        $address->city             = $data['city'];
        $address->address          = $data['address'];
        $address->postal_code      = $data['postal_code']      ?? null;
        $address->is_default       = $isDefault || $address->is_default;
        $address->save();
        $address->refresh();

        if (empty($customer->name) && ! empty($address->recipient_name)) {
            $customer->name = $address->recipient_name;
            $customer->save();
        }

        return response()->json([
            'ok'      => true,
            'message' => 'آدرس ویرایش شد.',
            'address' => $this->payload($address),
            'user'    => ['name' => $customer->name],
            'csrf'    => csrf_token(),
        ]);
    }

    public function destroy(CustomerAddress $address): JsonResponse
    {
        $customer = $this->currentCustomer();
        if (! $customer) return $this->unauth();

        if ((int) $address->customer_id !== (int) $customer->id) {
            return response()->json(['ok' => false, 'message' => 'دسترسی غیرمجاز.'], 403);
        }

        $wasDefault = (bool) $address->is_default;
        $address->delete();

        if ($wasDefault) {
            $next = $customer->addresses()->orderByDesc('id')->first();
            if ($next) {
                $next->is_default = true;
                $next->save();
            }
        }

        return response()->json([
            'ok'      => true,
            'message' => 'آدرس حذف شد.',
            'csrf'    => csrf_token(),
        ]);
    }

    public function setDefault(CustomerAddress $address): JsonResponse
    {
        $customer = $this->currentCustomer();
        if (! $customer) return $this->unauth();

        if ((int) $address->customer_id !== (int) $customer->id) {
            return response()->json(['ok' => false, 'message' => 'دسترسی غیرمجاز.'], 403);
        }

        $customer->addresses()->update(['is_default' => false]);
        $address->is_default = true;
        $address->save();

        return response()->json([
            'ok'      => true,
            'message' => 'آدرس پیش‌فرض تغییر کرد.',
            'csrf'    => csrf_token(),
        ]);
    }

    /* ─────────── helpers ─────────── */

    private function currentCustomer(): ?Customer
    {
        /** @var Customer|null $c */
        $c = Auth::guard('customer')->user();
        return $c;
    }

    private function unauth(): JsonResponse
    {
        return response()->json(['ok' => false, 'message' => 'لطفاً ابتدا وارد شوید.'], 401);
    }

    private function validateAddress(Request $request): array
    {
        return $request->validate([
            'title'            => ['nullable', 'string', 'max:50'],
            'recipient_name'   => ['required', 'string', 'max:100'],
            'recipient_mobile' => ['required', 'regex:/^09\d{9}$/'],
            'province'         => ['required', 'string', 'max:50'],
            'city'             => ['required', 'string', 'max:50'],
            'postal_code'      => ['nullable', 'digits:10'],
            'address'          => ['required', 'string', 'max:500'],
            'is_default'       => ['sometimes', 'boolean'],
        ], [
            'recipient_name.required'   => 'نام گیرنده الزامی است.',
            'recipient_mobile.required' => 'شماره موبایل گیرنده الزامی است.',
            'recipient_mobile.regex'    => 'شماره موبایل معتبر نیست.',
            'province.required'         => 'استان الزامی است.',
            'city.required'             => 'شهر الزامی است.',
            'address.required'          => 'آدرس الزامی است.',
            'postal_code.digits'        => 'کد پستی باید ۱۰ رقم باشد.',
        ]);
    }

    private function payload(CustomerAddress $a): array
    {
        return [
            'id'               => (int) $a->id,
            'title'            => $a->title,
            'recipient_name'   => $a->recipient_name,
            'recipient_mobile' => $a->recipient_mobile,
            'province'         => $a->province,
            'city'             => $a->city,
            'postal_code'      => $a->postal_code,
            'address'          => $a->address,
            'is_default'       => (bool) $a->is_default,
        ];
    }
}