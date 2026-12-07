<?php

namespace App\Services;

use App\Models\Setting;

class ShippingService
{
    /**
     * @return array<int, array{key:string,name:string,cost:int,note:string}>
     */
    public function methods(int $subtotal): array
    {
        $cost      = (int) Setting::get('shipping_cost', 240_000);
        $threshold = (int) Setting::get('free_shipping_threshold', 2_000_000);
        $estimate  = (string) Setting::get('estimated_delivery', '۲ تا ۴ روز کاری');

        if ($threshold > 0 && $subtotal >= $threshold) {
            return [
                [
                    'key'  => 'standard',
                    'name' => 'ارسال استاندارد',
                    'cost' => 0,
                    'note' => 'ارسال رایگان · ' . $estimate,
                ],
            ];
        }

        return [
            [
                'key'  => 'standard',
                'name' => 'ارسال استاندارد',
                'cost' => $cost,
                'note' => $estimate,
            ],
        ];
    }

    public function find(int $subtotal, string $key): ?array
    {
        foreach ($this->methods($subtotal) as $m) {
            if ($m['key'] === $key) return $m;
        }
        return null;
    }

    public function isFreeThresholdReached(int $subtotal): bool
    {
        $threshold = (int) Setting::get('free_shipping_threshold', 2_000_000);
        return $threshold > 0 && $subtotal >= $threshold;
    }

    public function remainingForFree(int $subtotal): int
    {
        $threshold = (int) Setting::get('free_shipping_threshold', 2_000_000);
        if ($threshold <= 0) return 0;
        return max(0, $threshold - $subtotal);
    }
}