<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PromotionUsage;
use App\Models\SearchLog;
use App\Models\ReturnRequest;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();
        $today = $now->copy()->startOfDay();
        $weekStart = $now->copy()->subDays(6)->startOfDay();
        $monthStart = $now->copy()->startOfMonth();
        $prevMonthStart = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $prevMonthEnd = $prevMonthStart->copy()->endOfMonth();

        $revenueBase = Order::whereIn('status', ['delivered', 'received']);
        $revenueToday = (clone $revenueBase)->whereBetween('created_at', [$today, $now])->sum('total_price');
        $revenueWeek = (clone $revenueBase)->whereBetween('created_at', [$weekStart, $now])->sum('total_price');
        $revenueMonth = (clone $revenueBase)->whereBetween('created_at', [$monthStart, $now])->sum('total_price');
        $revenuePrevMonth = (clone $revenueBase)->whereBetween('created_at', [$prevMonthStart, $prevMonthEnd])->sum('total_price');
        $revenueChange = $revenuePrevMonth > 0
            ? (($revenueMonth - $revenuePrevMonth) / $revenuePrevMonth) * 100
            : null;

        $ordersToday = Order::whereBetween('created_at', [$today, $now])->count();
        $yesterdayStart = $today->copy()->subDay();
        $yesterdayEnd = $today->copy()->subSecond();
        $ordersYesterday = Order::whereBetween('created_at', [$yesterdayStart, $yesterdayEnd])->count();
        $ordersChange = $ordersYesterday > 0
            ? (($ordersToday - $ordersYesterday) / $ordersYesterday) * 100
            : null;

        $newCustomersWeek = User::whereBetween('created_at', [$weekStart, $now])->count();
        $prevWeekStart = $weekStart->copy()->subDays(7);
        $prevWeekEnd = $weekStart->copy()->subSecond();
        $newCustomersPrevWeek = User::whereBetween('created_at', [$prevWeekStart, $prevWeekEnd])->count();
        $customersChange = $newCustomersPrevWeek > 0
            ? (($newCustomersWeek - $newCustomersPrevWeek) / $newCustomersPrevWeek) * 100
            : null;

        $ordersByStatus = Order::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $bestSelling = OrderItem::selectRaw('product_id, SUM(quantity) as total_qty')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->with('product.media')
            ->limit(5)
            ->get();

        $lowStock = Product::whereNotNull('stock')
            ->orderBy('stock')
            ->limit(5)
            ->get();
        $lowStockCount = Product::whereNotNull('stock')
            ->where('stock', '<=', 5)
            ->count();

        $topPromotion = PromotionUsage::selectRaw('promotion_id, COUNT(*) as total')
            ->groupBy('promotion_id')
            ->orderByDesc('total')
            ->with('promotion')
            ->first();

        $visitsTotal = SearchLog::count();
        $visitsWeek = SearchLog::whereBetween('created_at', [$weekStart, $now])->count();

        $returnPending = ReturnRequest::where('status', 'requested')->count();
        $returnMonth = ReturnRequest::whereBetween('created_at', [$monthStart, $now])->count();
        $returnTotal = ReturnRequest::count();

        $recentOrders = Order::with('user')
            ->latest()
            ->limit(4)
            ->get();

        return view('admin.dashboard', compact(
            'revenueToday',
            'revenueWeek',
            'revenueMonth',
            'ordersByStatus',
            'bestSelling',
            'lowStock',
            'lowStockCount',
            'topPromotion',
            'visitsTotal',
            'visitsWeek',
            'returnPending',
            'returnMonth',
            'returnTotal',
            'revenueChange',
            'ordersToday',
            'ordersChange',
            'newCustomersWeek',
            'customersChange',
            'recentOrders'
        ));
    }
}
