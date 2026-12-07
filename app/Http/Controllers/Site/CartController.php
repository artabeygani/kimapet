<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'ok'   => true,
            'cart' => $this->payload(),
            'csrf' => csrf_token(),
        ]);
    }

    public function add(Request $request): JsonResponse
    {
        $data = $request->validate([
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'qty'        => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $this->cart->add((int) $data['variant_id'], (int) ($data['qty'] ?? 1));

        return response()->json([
            'ok'   => true,
            'cart' => $this->payload(),
            'csrf' => csrf_token(),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $data = $request->validate([
            'variant_id' => ['required', 'integer'],
            'qty'        => ['required', 'integer', 'min:0', 'max:20'],
        ]);

        $this->cart->update((int) $data['variant_id'], (int) $data['qty']);

        return response()->json([
            'ok'   => true,
            'cart' => $this->payload(),
            'csrf' => csrf_token(),
        ]);
    }

    public function remove(Request $request): JsonResponse
    {
        $data = $request->validate([
            'variant_id' => ['required', 'integer'],
        ]);

        $this->cart->remove((int) $data['variant_id']);

        return response()->json([
            'ok'   => true,
            'cart' => $this->payload(),
            'csrf' => csrf_token(),
        ]);
    }

    private function payload(): array
    {
        $d = $this->cart->detailed();

        return [
            'count'   => $d['count'],
            'total'   => $d['total'],
            'savings' => $d['savings'],
            'items'   => array_map(function ($row) {
                /** @var \App\Models\ProductVariant $v */
                $v = $row['variant'];
                /** @var \App\Models\Product $p */
                $p = $row['product'];

                $imagePath = optional($p->primaryImage)->image;

                return [
                    'variant_id'     => $v->id,
                    'name'           => $p->name . ($v->name ? ' · ' . $v->name : ''),
                    'image'          => $imagePath ? asset('storage/' . ltrim($imagePath, '/')) : '',
                    'qty'            => $row['qty'],
                    'unit_price'     => $row['unit_price'],
                    'original_price' => $row['original_price'],
                    'line_total'     => $row['line_total'],
                    'slug'           => $p->slug,
                ];
            }, $d['items']),
        ];
    }
}