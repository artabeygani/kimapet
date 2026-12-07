<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Customer;
use App\Models\Post;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $monthStart = Carbon::now()->startOfMonth();
        $sevenDaysAgo = Carbon::today()->subDays(6);

        /*
        |--------------------------------------------------------------------------
        | آمار کلی
        |--------------------------------------------------------------------------
        */

        $totalProducts = Product::count();

        $activeProducts = Product::where('status', 'active')->count();

        $totalOrders = Order::count();

        $totalCustomers = Customer::count();

        $totalPosts = Post::count();

        /*
        |--------------------------------------------------------------------------
        | سفارش‌ها
        |--------------------------------------------------------------------------
        */

        $todayOrders = Order::whereDate('created_at', $today)->count();

        $pendingOrders = Order::where('status', 'pending')->count();

        $processingOrders = Order::where('status', 'processing')->count();

        $completedOrders = Order::where('status', 'completed')->count();

        /*
        |--------------------------------------------------------------------------
        | فروش
        |--------------------------------------------------------------------------
        | فروش بر اساس پرداخت‌های موفق محاسبه می‌شود.
        | سفارش لغوشده در آمار فروش لحاظ نمی‌شود.
        */

        $paidOrders = Order::where('payment_status', 'paid')
            ->where('status', '!=', 'cancelled');

        $totalRevenue = (clone $paidOrders)->sum('total_amount');

        $todayRevenue = (clone $paidOrders)
            ->whereDate('paid_at', $today)
            ->sum('total_amount');

        $monthRevenue = (clone $paidOrders)
            ->where('paid_at', '>=', $monthStart)
            ->sum('total_amount');

        $todayPaidOrders = (clone $paidOrders)
            ->whereDate('paid_at', $today)
            ->count();

        /*
        |--------------------------------------------------------------------------
        | نمودار فروش ۷ روز اخیر
        |--------------------------------------------------------------------------
        */

        $salesData = Order::query()
            ->selectRaw('DATE(paid_at) as sale_date')
            ->selectRaw('SUM(total_amount) as total')
            ->selectRaw('COUNT(*) as orders_count')
            ->where('payment_status', 'paid')
            ->where('status', '!=', 'cancelled')
            ->whereNotNull('paid_at')
            ->whereDate('paid_at', '>=', $sevenDaysAgo)
            ->groupBy(DB::raw('DATE(paid_at)'))
            ->orderBy('sale_date')
            ->get()
            ->keyBy('sale_date');

        $salesChart = collect();

        for ($i = 0; $i < 7; $i++) {
            $date = $sevenDaysAgo->copy()->addDays($i);

            $dateKey = $date->format('Y-m-d');

            $sale = $salesData->get($dateKey);

            $salesChart->push([
                'label' => $date->format('m/d'),
                'date' => $dateKey,
                'total' => (float) ($sale->total ?? 0),
                'orders' => (int) ($sale->orders_count ?? 0),
            ]);
        }

        $chartMax = max(
            1,
            (float) $salesChart->max('total')
        );

        /*
        |--------------------------------------------------------------------------
        | آخرین سفارش‌ها
        |--------------------------------------------------------------------------
        */

        $recentOrders = Order::with([
            'latestPayment',
            'items',
        ])
            ->latest()
            ->take(8)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | محصولات پرفروش
        |--------------------------------------------------------------------------
        */

        $topProducts = OrderItem::query()
            ->select('product_id', 'product_name')
            ->selectRaw('SUM(quantity) as sold_quantity')
            ->selectRaw('SUM(total) as sold_amount')
            ->whereHas('order', function ($query) {
                $query->where('status', '!=', 'cancelled')
                    ->where('payment_status', 'paid');
            })
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('sold_quantity')
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | موجودی محصولات
        |--------------------------------------------------------------------------
        */

        $totalStock = ProductVariant::sum('stock');

        $lowStockVariants = ProductVariant::with('product')
            ->where('is_active', true)
            ->where('stock', '<=', 5)
            ->whereHas('product', function ($query) {
                $query->where('status', 'active');
            })
            ->orderBy('stock')
            ->take(8)
            ->get();

        $outOfStockCount = ProductVariant::where('is_active', true)
            ->where('stock', '<=', 0)
            ->count();

        /*
        |--------------------------------------------------------------------------
        | آخرین مشتریان
        |--------------------------------------------------------------------------
        */

        $recentCustomers = Customer::latest()
            ->take(6)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | آخرین مقالات
        |--------------------------------------------------------------------------
        */

        $recentPosts = Post::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'activeProducts',
            'totalOrders',
            'totalCustomers',
            'totalPosts',
            'todayOrders',
            'pendingOrders',
            'processingOrders',
            'completedOrders',
            'totalRevenue',
            'todayRevenue',
            'monthRevenue',
            'todayPaidOrders',
            'salesChart',
            'chartMax',
            'recentOrders',
            'topProducts',
            'totalStock',
            'lowStockVariants',
            'outOfStockCount',
            'recentCustomers',
            'recentPosts'
        ));
    }
}