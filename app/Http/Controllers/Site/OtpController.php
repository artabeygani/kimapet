<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerOtp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class OtpController extends Controller
{
    private const OTP_TTL_MINUTES = 2;
    private const MAX_ATTEMPTS = 5;

    public function send(Request $request): JsonResponse
    {
        $data = $request->validate([
            'mobile' => ['required', 'regex:/^09\d{9}$/'],
        ], [
            'mobile.regex'    => 'شماره موبایل معتبر نیست.',
            'mobile.required' => 'شماره موبایل الزامی است.',
        ]);

        $mobile = $data['mobile'];

        $key = 'otp-send:' . $mobile;
        if (RateLimiter::tooManyAttempts($key, 3)) {
            return response()->json([
                'ok'      => false,
                'message' => 'تعداد درخواست‌ها زیاد است. چند دقیقه دیگر تلاش کنید.',
            ], 429);
        }
        RateLimiter::hit($key, 300);

        CustomerOtp::where('mobile', $mobile)
            ->whereNull('consumed_at')
            ->delete();

        $code = (string) random_int(10000, 99999);

        CustomerOtp::create([
            'mobile'     => $mobile,
            'code_hash'  => $code,           // ⚠️ plain — بعداً Hash::make
            'attempts'   => 0,
            'expires_at' => now()->addMinutes(self::OTP_TTL_MINUTES),
            'sent_at'    => now(),
            'ip_address' => $request->ip(),
        ]);

        // TODO: SmsService::send($mobile, "کد ورود شما: {$code}");

        return response()->json([
            'ok'      => true,
            'message' => 'کد تایید ارسال شد.',
            'csrf'    => csrf_token(),
        ]);
    }

    public function verify(Request $request): JsonResponse
    {
        $data = $request->validate([
            'mobile' => ['required', 'regex:/^09\d{9}$/'],
            'code'   => ['required', 'digits:5'],
        ]);

        $otp = CustomerOtp::query()
            ->where('mobile', $data['mobile'])
            ->whereNull('consumed_at')
            ->latest('id')
            ->first();

        if (! $otp) {
            return response()->json(['ok' => false, 'message' => 'کد تاییدی یافت نشد. دوباره درخواست دهید.'], 422);
        }

        if ($otp->isExpired()) {
            return response()->json(['ok' => false, 'message' => 'کد منقضی شده است. دوباره درخواست دهید.'], 422);
        }

        if ((int) $otp->attempts >= self::MAX_ATTEMPTS) {
            return response()->json(['ok' => false, 'message' => 'تعداد تلاش‌های ناموفق زیاد است. کد جدید بگیرید.'], 422);
        }

        if (! hash_equals((string) $otp->code_hash, $data['code'])) {
            $otp->increment('attempts');
            return response()->json(['ok' => false, 'message' => 'کد وارد شده صحیح نیست.'], 422);
        }

        $otp->update(['consumed_at' => now()]);

        /** @var Customer $customer */
        $customer = Customer::firstOrCreate(
            ['mobile' => $data['mobile']],
            ['status' => 'active'],
        );

        if (($customer->status ?? null) === 'blocked') {
            return response()->json(['ok' => false, 'message' => 'حساب کاربری شما مسدود است.'], 403);
        }

        $customer->mobile_verified_at = now();
        $customer->last_login_at      = now();
        $customer->save();

        Auth::guard('customer')->login($customer, true);

        return response()->json([
            'ok'      => true,
            'message' => 'با موفقیت وارد شدید.',
            'user'    => $this->userPayload($customer),
            'csrf'    => csrf_token(),         // ← توکن تازه بعد از login
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::guard('customer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['ok' => true, 'csrf' => csrf_token()]);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        /** @var Customer|null $customer */
        $customer = Auth::guard('customer')->user();

        if (! $customer) {
            return response()->json(['ok' => false, 'message' => 'لطفاً ابتدا وارد شوید.'], 401);
        }

        $data = $request->validate([
            'name'  => ['nullable', 'string', 'max:60'],
            'email' => ['nullable', 'email', 'max:80'],
        ]);

        $customer->name  = $data['name']  ?? null;
        $customer->email = $data['email'] ?? null;
        $customer->save();

        return response()->json([
            'ok'      => true,
            'message' => 'اطلاعات ذخیره شد.',
            'user'    => $this->userPayload($customer),
            'csrf'    => csrf_token(),
        ]);
    }

    private function userPayload(Customer $c): array
    {
        return [
            'id'     => $c->id,
            'phone'  => $c->mobile,
            'name'   => $c->name,
            'email'  => $c->email,
            'joined' => $c->created_at?->getTimestampMs(),
        ];
    }
}