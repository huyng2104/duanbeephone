<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Http\Controllers\Controller;

class AnalyticsController extends Controller
{
    public function index()
    {
        // Revenue metrics
        $totalRevenue = Order::sum('total_price');
        $monthlyRevenue = Order::whereYear('created_at', date('Y'))
            ->whereMonth('created_at', date('m'))
            ->sum('total_price');

        // Order metrics
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $completedOrders = Order::where('status', 'completed')->count();

        // User metrics
        $totalUsers = User::count();
        $newUsersThisMonth = User::whereYear('created_at', date('Y'))
            ->whereMonth('created_at', date('m'))
            ->count();

        // Product metrics
        $totalProducts = Product::count();
        $averageProductPrice = Product::avg('price');

        // Order status breakdown
        $ordersByStatus = Order::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->get();

        // Top products
        $topProducts = Product::select('products.*')
            ->selectRaw('COUNT(order_items.id) as order_count')
            ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->groupBy('products.id')
            ->orderByDesc('order_count')
            ->limit(10)
            ->get();

        return view('admin.databoard.index', compact(
            'totalRevenue',
            'monthlyRevenue',
            'totalOrders',
            'pendingOrders',
            'completedOrders',
            'totalUsers',
            'newUsersThisMonth',
            'totalProducts',
            'averageProductPrice',
            'ordersByStatus',
            'topProducts'
        ));
    }
}
