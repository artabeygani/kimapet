<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Discount;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Setting;
use App\Services\CartService;
use App\Services\ShippingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;
use Zarinpal\Zarinpal;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cart,
        private ShippingService $shipping,
    ) {}

    /*
    |--------------------------------------------------------------------------
    | صفحه تسویه حساب
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        if ((string) Setting::get('store_status', '1') !== '1') {
            return redirect()->route('site.home')
                ->with('error', 'فروشگاه موقتاً غیرفعال است.');
        }

        $customer = Auth::guard('customer')->user();

        if (!$customer instanceof Customer) {
            return redirect()->route('site.home')
                ->with('error', 'برای ثبت سفارش ابتدا وارد حساب کاربری شوید.');
        }

        $data = $this->cart->detailed();

        if (empty($data['items'])) {
            return redirect()->route('site.home')
                ->with('error', 'سبد خرید خالی است.');
        }

        $minAmount = (int) Setting::get('min_order_amount', 0);

        if ($minAmount > 0 && (int) $data['total'] < $minAmount) {
            return redirect()->route('site.cart.index')
                ->with(
                    'error',
                    'حداقل مبلغ سفارش ' . number_format($minAmount) . ' تومان است.'
                );
        }

        $addresses = $customer->addresses()
            ->orderByDesc('is_default')
            ->orderByDesc('id')
            ->get();

        $default = $addresses->firstWhere('is_default', true)
            ?? $addresses->first();

        $shipMethods = $this->shipping->methods((int) $data['total']);

        $payments = [];

        if ((string) Setting::get('payment_online_enabled', '1') === '1') {
            $payments['online'] = 'پرداخت آنلاین (زرین‌پال)';
        }

        if ((string) Setting::get('payment_cod_enabled', '0') === '1') {
            $payments['cod'] = 'پرداخت در محل';
        }

        if (empty($payments)) {
            $payments['online'] = 'پرداخت آنلاین';
        }

        $freeRemaining = $this->shipping->remainingForFree(
            (int) $data['total']
        );

        $currency = (string) Setting::get('currency', 'تومان');

        return view('site.checkout.index', compact(
            'data',
            'customer',
            'addresses',
            'default',
            'shipMethods',
            'payments',
            'freeRemaining',
            'currency'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | اعمال کد تخفیف
    |--------------------------------------------------------------------------
    */

    public function applyCoupon(Request $request): JsonResponse
    {
        $customer = Auth::guard('customer')->user();

        if (!$customer instanceof Customer) {
            return response()->json([
                'ok' => false,
                'message' => 'برای استفاده از کد تخفیف وارد حساب کاربری شوید.',
            ], 401);
        }

        $request->validate([
            'code' => ['required', 'string', 'max:50'],
        ], [
            'code.required' => 'کد تخفیف را وارد کنید.',
        ]);

        $data = $this->cart->detailed();

        if (empty($data['items'])) {
            return response()->json([
                'ok' => false,
                'message' => 'سبد خرید خالی است.',
            ], 422);
        }

        [$discount, $error] = $this->validateCoupon(
            $request->input('code'),
            $customer,
            (int) $data['total']
        );

        if ($error || !$discount) {
            return response()->json([
                'ok' => false,
                'message' => $error ?: 'کد تخفیف معتبر نیست.',
            ], 422);
        }

        $amount = (int) round(
            $discount->calculateDiscount((float) $data['total'])
        );

        if ($amount <= 0) {
            return response()->json([
                'ok' => false,
                'message' => 'مبلغ تخفیف این کد صفر است.',
            ], 422);
        }

        return response()->json([
            'ok' => true,
            'message' => 'کد تخفیف با موفقیت اعمال شد.',
            'coupon' => [
                'code' => $discount->code,
                'title' => $discount->title,
                'discount_amount' => $amount,
            ],
            'discount_amount' => $amount,
            'formatted_discount' => number_format($amount),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | حذف کد تخفیف از فاکتور
    |--------------------------------------------------------------------------
    */

    public function removeCoupon(): JsonResponse
    {
        return response()->json([
            'ok' => true,
            'message' => 'کد تخفیف حذف شد.',
            'discount_amount' => 0,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | اعتبارسنجی کد تخفیف
    |--------------------------------------------------------------------------
    */

    private function validateCoupon(
        string $code,
        Customer $customer,
        int $orderAmount
    ): array {
        $code = strtoupper(trim($code));

        $discount = Discount::where('code', $code)->first();

        if (!$discount) {
            return [null, 'کد تخفیف واردشده وجود ندارد.'];
        }

        if (!$discount->is_active) {
            return [null, 'این کد تخفیف غیرفعال است.'];
        }

        if ($discount->starts_at && now()->lt($discount->starts_at)) {
            return [null, 'زمان استفاده از این کد هنوز شروع نشده است.'];
        }

        if ($discount->expires_at && now()->gt($discount->expires_at)) {
            return [null, 'مهلت استفاده از این کد به پایان رسیده است.'];
        }

        if (
            $discount->min_order_amount !== null &&
            $orderAmount < (float) $discount->min_order_amount
        ) {
            return [
                null,
                'حداقل مبلغ سفارش برای استفاده از این کد ' .
                number_format((float) $discount->min_order_amount) .
                ' تومان است.',
            ];
        }

        $usedCount = (int) $discount->used_count;

        // سفارش‌های آنلاین پرداخت‌نشده، موقتاً ظرفیت کد را رزرو می‌کنند.
        $reservedOrders = Order::where('coupon_code', $discount->code)
            ->where('payment_method', 'online')
            ->where('payment_status', 'unpaid')
            ->count();

        if (
            $discount->usage_limit !== null &&
            ($usedCount + $reservedOrders) >= (int) $discount->usage_limit
        ) {
            return [null, 'ظرفیت استفاده از این کد به پایان رسیده است.'];
        }

        // بررسی محدودیت استفاده هر مشتری
        if ($discount->usage_limit_per_customer !== null) {
            $customerUsage = Order::where('coupon_code', $discount->code)
                ->where('customer_id', $customer->id)
                ->where(function ($query) {
                    $query->where('payment_status', 'paid')
                        ->orWhere(function ($q) {
                            $q->where('payment_method', 'cod')
                                ->where('payment_status', '!=', 'failed');
                        })
                        ->orWhere(function ($q) {
                            $q->where('payment_method', 'online')
                                ->where('payment_status', 'unpaid');
                        });
                })
                ->count();

            if (
                $customerUsage >=
                (int) $discount->usage_limit_per_customer
            ) {
                return [
                    null,
                    'شما قبلاً از این کد به حداکثر تعداد مجاز استفاده کرده‌اید.',
                ];
            }
        }

        return [$discount, null];
    }

    /*
    |--------------------------------------------------------------------------
    | ثبت سفارش
    |--------------------------------------------------------------------------
    */

    public function store(Request $request): JsonResponse
    {
        if ((string) Setting::get('store_status', '1') !== '1') {
            return response()->json([
                'ok' => false,
                'message' => 'فروشگاه موقتاً غیرفعال است.',
            ], 422);
        }

        $customer = Auth::guard('customer')->user();

        if (!$customer instanceof Customer) {
            return response()->json([
                'ok' => false,
                'message' => 'برای ثبت سفارش ابتدا وارد حساب کاربری شوید.',
            ], 401);
        }

        $data = $this->cart->detailed();

        if (empty($data['items'])) {
            return response()->json([
                'ok' => false,
                'message' => 'سبد خرید خالی است.',
            ], 422);
        }

        // روش‌های پرداخت فعال
        $allowedPayments = [];

        if ((string) Setting::get('payment_online_enabled', '1') === '1') {
            $allowedPayments[] = 'online';
        }

        if ((string) Setting::get('payment_cod_enabled', '0') === '1') {
            $allowedPayments[] = 'cod';
        }

        if (empty($allowedPayments)) {
            return response()->json([
                'ok' => false,
                'message' => 'در حال حاضر روش پرداختی فعال نیست.',
            ], 422);
        }

        // اعتبارسنجی اطلاعات فرم
        $payload = $request->validate([
            'address_id' => ['required', 'integer'],
            'shipping_key' => ['required', 'string'],
            'payment_method' => [
                'required',
                'in:' . implode(',', $allowedPayments),
            ],
            'customer_note' => ['nullable', 'string', 'max:500'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
        ]);

        // دریافت آدرس متعلق به همین مشتری
        $address = $customer->addresses()
            ->whereKey($payload['address_id'])
            ->first();

        if (!$address) {
            return response()->json([
                'ok' => false,
                'message' => 'آدرس انتخاب‌شده معتبر نیست.',
            ], 422);
        }

        // بررسی حداقل مبلغ سفارش
        $minAmount = (int) Setting::get('min_order_amount', 0);

        if ($minAmount > 0 && (int) $data['total'] < $minAmount) {
            return response()->json([
                'ok' => false,
                'message' => 'حداقل مبلغ سفارش ' .
                    number_format($minAmount) . ' تومان است.',
            ], 422);
        }

        // بررسی روش ارسال
        $ship = $this->shipping->find(
            (int) $data['total'],
            $payload['shipping_key']
        );

        if (!$ship) {
            return response()->json([
                'ok' => false,
                'message' => 'روش ارسال معتبر نیست.',
            ], 422);
        }

        $couponCode = strtoupper(trim($payload['coupon_code'] ?? ''));

        try {
            $order = DB::transaction(function () use (
                $customer,
                $address,
                $data,
                $payload,
                $ship,
                $couponCode
            ) {
                // مبلغ محصولات پس از تخفیف خود محصول
                $itemsPayable = (int) $data['total'];

                // مجموع تخفیف‌های خود محصولات
                $productDiscount = (int) ($data['savings'] ?? 0);

                // مبلغ محصولات قبل از تخفیف
                $originalSubtotal = $itemsPayable + $productDiscount;

                $couponDiscount = 0;
                $discount = null;

                // بررسی و محاسبه کد تخفیف
                if ($couponCode !== '') {
                    $discount = Discount::where('code', $couponCode)
                        ->lockForUpdate()
                        ->first();

                    if (!$discount) {
                        throw ValidationException::withMessages([
                            'coupon_code' => 'کد تخفیف معتبر نیست.',
                        ]);
                    }

                    [$validDiscount, $error] = $this->validateCoupon(
                        $discount->code,
                        $customer,
                        $itemsPayable
                    );

                    if ($error || !$validDiscount) {
                        throw ValidationException::withMessages([
                            'coupon_code' => $error ?: 'کد تخفیف معتبر نیست.',
                        ]);
                    }

                    $couponDiscount = (int) round(
                        $discount->calculateDiscount(
                            (float) $itemsPayable
                        )
                    );
                }

                // مبلغ ارسال
                $shippingAmount = (int) $ship['cost'];

                // مبلغ نهایی
                $finalTotal = max(
                    0,
                    $itemsPayable - $couponDiscount + $shippingAmount
                );

                // ایجاد سفارش
                $order = Order::create([
                    'order_number' => 'KP-' .
                        now()->format('ymd') . '-' .
                        strtoupper(Str::random(5)),

                    'source' => 'online',

                    'customer_id' => $customer->id,
                    'customer_name' => $customer->name
                        ?: $address->recipient_name,
                    'customer_mobile' => $customer->mobile,
                    'customer_email' => $customer->email,

                    'recipient_name' => $address->recipient_name,
                    'recipient_mobile' => $address->recipient_mobile,

                    'province' => $address->province,
                    'city' => $address->city,
                    'shipping_address' => $address->address,
                    'postal_code' => $address->postal_code,

                    'subtotal' => $originalSubtotal,
                    'discount_amount' => $productDiscount + $couponDiscount,
                    'shipping_amount' => $shippingAmount,
                    'total_amount' => $finalTotal,

                    'coupon_code' => $discount?->code,

                    'status' => 'pending',
                    'payment_status' => 'unpaid',
                    'payment_method' => $payload['payment_method'],

                    'customer_note' => $payload['customer_note'] ?? null,
                    'admin_note' => $ship['name'],
                ]);

                // ثبت ردیف‌های سفارش
                foreach ($data['items'] as $row) {
                    $quantity = (int) $row['qty'];

                    $originalUnit = (int) $row['original_price'];
                    $discountedLine = (int) $row['line_total'];

                    $originalLine = $originalUnit * $quantity;

                    OrderItem::create([
                        'order_id' => $order->id,

                        'product_id' => $row['product']->id,
                        'variant_id' => $row['variant']->id,

                        'product_name' => $row['product']->name,
                        'variant_name' => $row['variant']->name,
                        'sku' => $row['variant']->sku,

                        'quantity' => $quantity,

                        'unit_price' => $originalUnit,
                        'discount_amount' => max(
                            0,
                            $originalLine - $discountedLine
                        ),

                        'subtotal' => $originalLine,
                        'total' => $discountedLine,
                    ]);
                }

                // ثبت مصرف کد تخفیف برای پرداخت در محل
                if (
                    $discount &&
                    $payload['payment_method'] === 'cod'
                ) {
                    $discount->increment('used_count');
                }

                return $order;
            });
        } catch (ValidationException $e) {
            return response()->json([
                'ok' => false,
                'message' => collect($e->errors())->flatten()->first()
                    ?: 'اطلاعات سفارش معتبر نیست.',
            ], 422);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'ok' => false,
                'message' => 'خطا در ثبت سفارش. لطفاً دوباره تلاش کنید.',
            ], 500);
        }

        // پرداخت در محل
        if ($payload['payment_method'] === 'cod') {
            $this->cart->clear();

            return response()->json([
                'ok' => true,
                'redirect' => route('site.checkout.success', $order),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | پرداخت آنلاین زرین‌پال
        |--------------------------------------------------------------------------
        */

        try {
            $zarinpal = new Zarinpal(
                config('services.zarinpal.merchant_id')
            );

            if (config('services.zarinpal.sandbox')) {
                $zarinpal->enableSandbox();
            }

            $callbackUrl = config('services.zarinpal.callback')
                . '?order=' . $order->id;

            $result = $zarinpal->request(
                $callbackUrl,
                (int) $order->total_amount,
                'پرداخت سفارش ' . $order->order_number
            );

            $authority = $result['Authority']
                ?? $result['authority']
                ?? ($result['data']['authority'] ?? null);

            if (empty($authority)) {
                $order->update([
                    'payment_status' => 'failed',
                ]);

                return response()->json([
                    'ok' => false,
                    'message' => 'خطا در ایجاد تراکنش زرین‌پال.',
                ], 422);
            }

            Payment::create([
                'order_id' => $order->id,
                'payment_number' => 'PAY-' . strtoupper(Str::random(8)),
                'method' => 'online',
                'status' => 'pending',
                'amount' => $order->total_amount,
                'gateway' => 'zarinpal',
                'transaction_id' => $authority,
            ]);

            $this->cart->clear();

            $base = config('services.zarinpal.sandbox')
                ? 'https://sandbox.zarinpal.com'
                : 'https://payment.zarinpal.com';

            return response()->json([
                'ok' => true,
                'redirect' => $base . '/pg/StartPay/' . $authority,
            ]);
        } catch (Throwable $e) {
            report($e);

            $order->update([
                'payment_status' => 'failed',
            ]);

            return response()->json([
                'ok' => false,
                'message' => 'اتصال به درگاه پرداخت ناموفق بود.',
            ], 500);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | بازگشت از زرین‌پال
    |--------------------------------------------------------------------------
    */

    public function callback(Request $request)
    {
        $order = Order::find((int) $request->query('order'));

        if (!$order) {
            return redirect()->route('site.home')
                ->with('error', 'سفارش یافت نشد.');
        }

        $status = $request->query('Status');
        $authority = $request->query('Authority');

        $payment = $order->payments()
            ->where('transaction_id', $authority)
            ->first();

        if ($status !== 'OK' || !$payment) {
            if ($payment && $payment->status !== 'successful') {
                $payment->update([
                    'status' => 'failed',
                ]);
            }

            if ($order->payment_status !== 'paid') {
                $order->update([
                    'payment_status' => 'failed',
                ]);
            }

            return redirect()->route('site.checkout.failed', $order);
        }

        if (
            $payment->status === 'successful' &&
            $order->payment_status === 'paid'
        ) {
            return redirect()->route('site.checkout.success', $order);
        }

        try {
            $zarinpal = new Zarinpal(
                config('services.zarinpal.merchant_id')
            );

            if (config('services.zarinpal.sandbox')) {
                $zarinpal->enableSandbox();
            }

            $result = $zarinpal->verify(
                $status,
                (int) $order->total_amount,
                $authority
            );

            $isSuccess = (($result['Status'] ?? null) === 'success')
                || ((int) ($result['data']['code'] ?? 0) === 100);

            if ($isSuccess) {
                $refId = $result['RefID']
                    ?? ($result['data']['ref_id'] ?? null);

                DB::transaction(function () use (
                    $order,
                    $payment,
                    $refId
                ) {
                    $lockedOrder = Order::whereKey($order->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($lockedOrder->payment_status === 'paid') {
                        return;
                    }

                    $lockedPayment = Payment::whereKey($payment->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    $lockedPayment->update([
                        'status' => 'successful',
                        'reference_number' => $refId,
                        'paid_at' => now(),
                    ]);

                    $lockedOrder->update([
                        'payment_status' => 'paid',
                        'status' => 'processing',
                        'paid_at' => now(),
                    ]);

                    // افزایش تعداد استفاده از کد تخفیف
                    if ($lockedOrder->coupon_code) {
                        $discount = Discount::where(
                            'code',
                            $lockedOrder->coupon_code
                        )
                            ->lockForUpdate()
                            ->first();

                        if ($discount) {
                            $discount->increment('used_count');
                        }
                    }
                });

                return redirect()->route('site.checkout.success', $order);
            }

            $payment->update([
                'status' => 'failed',
            ]);

            if ($order->payment_status !== 'paid') {
                $order->update([
                    'payment_status' => 'failed',
                ]);
            }

            return redirect()->route('site.checkout.failed', $order);
        } catch (Throwable $e) {
            report($e);

            if ($payment->status !== 'successful') {
                $payment->update([
                    'status' => 'failed',
                ]);
            }

            if ($order->payment_status !== 'paid') {
                $order->update([
                    'payment_status' => 'failed',
                ]);
            }

            return redirect()->route('site.checkout.failed', $order);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | صفحه موفقیت
    |--------------------------------------------------------------------------
    */

    public function success(Order $order)
    {
        return view('site.checkout.success', compact('order'));
    }

    /*
    |--------------------------------------------------------------------------
    | صفحه عدم موفقیت
    |--------------------------------------------------------------------------
    */

    public function failed(Order $order)
    {
        return view('site.checkout.failed', compact('order'));
    }
}
