<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Setting;

class OrderController extends Controller
{
    public function index()
    {
        $customer = auth('customer')->user();

        $orders = Order::query()
            ->where('customer_id', $customer->id)
            ->withCount('items')
            ->latest()
            ->paginate(10);

        $currency = (string) Setting::get('currency', 'تومان');

        return view('site.profile.orders', compact('orders', 'currency'));
    }

    public function show($order)
    {
        $customer = auth('customer')->user();

        $order = Order::query()
            ->where('customer_id', $customer->id)
            ->with([
                'items',
                'payments',
            ])
            ->findOrFail($order);

        $currency = (string) Setting::get('currency', 'تومان');

        return view('site.profile.order-show', compact('order', 'currency'));
    }
}
