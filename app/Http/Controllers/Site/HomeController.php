<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // ۱. دسته‌بندی‌های اصلی
        $categories = Category::query()
            ->active()
            ->parents()
            ->with([
                'children' => function ($q) {
                    $q->active()->orderBy('sort_order');
                }
            ])
            ->orderBy('sort_order')
            ->take(5)
            ->get();

        // ۲. جدیدترین محصولات
        $latestProducts = Product::query()
            ->with([
                'primaryImage',
                'defaultVariant' => function ($q) {
                    $q->where('is_active', true);
                },
                'variants' => function ($q) {
                    $q->where('is_active', true)->orderBy('sort_order');
                },
                'category',
            ])
            ->active()
            ->whereHas('variants', function ($q) {
                $q->where('is_active', true);
            })
            ->latest('published_at')
            ->take(4)
            ->get();

        // ۳. محصولات تخفیف‌دار (بر اساس sale_price)
        $discountedProducts = Product::query()
            ->with([
                'primaryImage',
                'defaultVariant' => function ($q) {
                    $q->where('is_active', true);
                },
                'variants' => function ($q) {
                    $q->where('is_active', true)->orderBy('sort_order');
                },
                'category',
            ])
            ->active()
            ->whereHas('variants', function ($q) {
                $q->where('is_active', true)
                  ->whereNotNull('sale_price')
                  ->whereColumn('sale_price', '<', 'price');
            })
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('site.home', compact(
            'categories',
            'latestProducts',
            'discountedProducts'
        ));
    }
}