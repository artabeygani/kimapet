<?php

namespace App\Services;

use App\Models\ProductVariant;
use Illuminate\Support\Facades\Session;

class CartService
{
    private const KEY = 'cart';

    public function all(): array
    {
        return Session::get(self::KEY, []);
    }

    public function add(int $variantId, int $qty = 1): array
    {
        $cart = $this->all();
        $key = (string) $variantId;
        $cart[$key] = ($cart[$key] ?? 0) + max(1, $qty);
        Session::put(self::KEY, $cart);
        return $cart;
    }

    public function update(int $variantId, int $qty): array
    {
        $cart = $this->all();
        $key = (string) $variantId;
        if ($qty <= 0) unset($cart[$key]);
        else $cart[$key] = $qty;
        Session::put(self::KEY, $cart);
        return $cart;
    }

    public function remove(int $variantId): array
    {
        $cart = $this->all();
        unset($cart[(string) $variantId]);
        Session::put(self::KEY, $cart);
        return $cart;
    }

    public function clear(): void
    {
        Session::forget(self::KEY);
    }

    /**
     * برمی‌گرداند: [{variant, product, qty, line_total}], total, savings
     */
    public function detailed(): array
    {
        $cart = $this->all();
        if (empty($cart)) {
            return ['items' => [], 'total' => 0, 'savings' => 0, 'count' => 0];
        }

        $variants = ProductVariant::with('product.primaryImage')
            ->whereIn('id', array_keys($cart))
            ->get();

        $items = [];
        $total = 0;
        $savings = 0;
        $count = 0;

        foreach ($variants as $variant) {
            $qty = (int) ($cart[(string) $variant->id] ?? 0);
            if ($qty <= 0) continue;

            $unit = (int) $variant->final_price;
            $original = (int) $variant->price;
            $line = $unit * $qty;

            $total += $line;
            $savings += max(0, ($original - $unit) * $qty);
            $count += $qty;

            $items[] = [
                'variant' => $variant,
                'product' => $variant->product,
                'qty' => $qty,
                'unit_price' => $unit,
                'original_price' => $original,
                'line_total' => $line,
            ];
        }

        return compact('items', 'total', 'savings', 'count');
    }
}