<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_mobile', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $orders = $query->with(['latestPayment', 'items'])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function create()
    {
        $products = Product::with([
            'variants' => function ($query) {
                $query->where('is_active', true)->orderBy('sort_order');
            }
        ])
            ->where('status', 'active')
            ->whereHas('variants', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('name')
            ->get();

        return view('admin.orders.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_mobile' => ['required', 'string', 'max:30'],
            'customer_email' => ['nullable', 'email', 'max:255'],

            'recipient_name' => ['nullable', 'string', 'max:255'],
            'recipient_mobile' => ['nullable', 'string', 'max:30'],
            'province' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'shipping_address' => ['nullable', 'string'],
            'postal_code' => ['nullable', 'string', 'max:30'],

            'shipping_amount' => ['nullable', 'numeric', 'min:0'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],

            'payment_method' => [
                'required_if:payment_status,paid',
                'nullable',
                Rule::in(['online', 'cash', 'card_to_card', 'bank_transfer', 'cod']),
            ],

            'payment_status' => [
                'required',
                Rule::in(['unpaid', 'paid']),
            ],

            'customer_note' => ['nullable', 'string'],
            'admin_note' => ['nullable', 'string'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.variant_id' => [
                'required',
                'integer',
                'distinct',
                'exists:product_variants,id',
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ], [
            'customer_name.required' => 'نام مشتری الزامی است.',
            'customer_mobile.required' => 'شماره موبایل مشتری الزامی است.',
            'items.required' => 'حداقل یک محصول به سفارش اضافه کنید.',
            'items.min' => 'حداقل یک محصول به سفارش اضافه کنید.',
            'items.*.variant_id.required' => 'یک تنوع محصول انتخاب کنید.',
            'items.*.variant_id.distinct' => 'یک تنوع را دوبار انتخاب نکنید.',
            'items.*.quantity.min' => 'تعداد هر محصول حداقل باید یک باشد.',
        ]);

        $order = DB::transaction(function () use ($validated) {

            $items = [];
            $subtotal = 0;

            foreach ($validated['items'] as $item) {
                $variant = ProductVariant::with('product')
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->findOrFail($item['variant_id']);

                if (!$variant->product || $variant->product->status !== 'active') {
                    throw ValidationException::withMessages([
                        'items' => 'یکی از محصولات انتخاب‌شده فعال نیست.',
                    ]);
                }

                $quantity = (int) $item['quantity'];

                if ($variant->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "موجودی محصول «{$variant->product->name}» کافی نیست.",
                    ]);
                }

                if ($variant->purchase_limit && $quantity > $variant->purchase_limit) {
                    throw ValidationException::withMessages([
                        'items' => "تعداد انتخاب‌شده برای محصول «{$variant->product->name}» بیشتر از محدودیت خرید است.",
                    ]);
                }

                $unitPrice = (
                    $variant->sale_price !== null &&
                    $variant->sale_price > 0 &&
                    $variant->sale_price < $variant->price
                ) ? $variant->sale_price : $variant->price;

                $lineTotal = $unitPrice * $quantity;

                $items[] = [
                    'variant' => $variant,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];

                $subtotal += $lineTotal;
            }

            $discount = (float) ($validated['discount_amount'] ?? 0);
            $shipping = (float) ($validated['shipping_amount'] ?? 0);

            if ($discount > $subtotal) {
                throw ValidationException::withMessages([
                    'discount_amount' => 'تخفیف نمی‌تواند بیشتر از مبلغ محصولات باشد.',
                ]);
            }

            $paymentStatus = $validated['payment_status'];

            $order = Order::create([
                'order_number' => 'PP-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                'source' => 'admin',

                'customer_name' => $validated['customer_name'],
                'customer_mobile' => $validated['customer_mobile'],
                'customer_email' => $validated['customer_email'] ?? null,

                'recipient_name' => $validated['recipient_name'] ?? $validated['customer_name'],
                'recipient_mobile' => $validated['recipient_mobile'] ?? $validated['customer_mobile'],

                'province' => $validated['province'] ?? null,
                'city' => $validated['city'] ?? null,
                'shipping_address' => $validated['shipping_address'] ?? null,
                'postal_code' => $validated['postal_code'] ?? null,

                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'shipping_amount' => $shipping,
                'total_amount' => $subtotal - $discount + $shipping,

                'status' => 'pending',
                'payment_status' => $paymentStatus,
                'payment_method' => $validated['payment_method'] ?? null,

                'customer_note' => $validated['customer_note'] ?? null,
                'admin_note' => $validated['admin_note'] ?? null,

                'paid_at' => $paymentStatus === 'paid' ? now() : null,
            ]);

            foreach ($items as $item) {
                $variant = $item['variant'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $variant->product_id,
                    'variant_id' => $variant->id,

                    'product_name' => $variant->product->name,
                    'variant_name' => $variant->name,
                    'sku' => $variant->sku,

                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'discount_amount' => 0,
                    'subtotal' => $item['line_total'],
                    'total' => $item['line_total'],
                ]);

                // موجودی پس از ثبت سفارش از موجودی قابل فروش کم می‌شود.
                $variant->decrement('stock', $item['quantity']);
            }

            if ($paymentStatus === 'paid' && !empty($validated['payment_method'])) {
                Payment::create([
                    'order_id' => $order->id,
                    'payment_number' => 'PAY-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                    'method' => $validated['payment_method'],
                    'status' => 'successful',
                    'amount' => $order->total_amount,
                    'paid_at' => now(),
                    'description' => 'پرداخت ثبت‌شده توسط مدیر',
                ]);
            }

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'from_status' => null,
                'to_status' => 'pending',
                'note' => 'ثبت سفارش توسط مدیر',
                'changed_by' => auth()->id(),
            ]);

            return $order;
        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'سفارش با موفقیت ثبت شد.');
    }

    public function show(Order $order)
    {
        $order->load([
            'items',
            'payments' => fn ($query) => $query->latest(),
            'statusHistories',
        ]);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['pending', 'processing', 'shipped', 'completed', 'cancelled']),
            ],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($validated, $order) {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            $oldStatus = $order->status;
            $newStatus = $validated['status'];

            if ($oldStatus === $newStatus) {
                return;
            }

            // لغو سفارش: موجودی به انبار قابل فروش برمی‌گردد.
            if ($newStatus === 'cancelled' && $oldStatus !== 'cancelled') {
                foreach ($order->items as $item) {
                    if ($item->variant_id) {
                        $variant = ProductVariant::whereKey($item->variant_id)
                            ->lockForUpdate()
                            ->first();

                        if ($variant) {
                            $variant->increment('stock', $item->quantity);
                        }
                    }
                }

                $order->cancelled_at = now();
            }

            // فعال‌سازی مجدد سفارش لغوشده: موجودی دوباره کسر می‌شود.
            if ($oldStatus === 'cancelled' && $newStatus !== 'cancelled') {
                foreach ($order->items as $item) {
                    if (!$item->variant_id) {
                        throw ValidationException::withMessages([
                            'status' => 'تنوع یکی از محصولات این سفارش دیگر در دسترس نیست.',
                        ]);
                    }

                    $variant = ProductVariant::whereKey($item->variant_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$variant || $variant->stock < $item->quantity) {
                        throw ValidationException::withMessages([
                            'status' => 'موجودی کافی برای فعال‌سازی مجدد این سفارش وجود ندارد.',
                        ]);
                    }

                    $variant->decrement('stock', $item->quantity);
                }

                $order->cancelled_at = null;
            }

            $order->status = $newStatus;

            if ($newStatus === 'shipped') {
                $order->shipped_at = now();
            }

            if ($newStatus === 'completed') {
                $order->completed_at = now();
            }

            $order->save();

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'from_status' => $oldStatus,
                'to_status' => $newStatus,
                'note' => $validated['note'] ?? null,
                'changed_by' => auth()->id(),
            ]);
        });

        return back()->with('success', 'وضعیت سفارش با موفقیت تغییر کرد.');
    }
}
