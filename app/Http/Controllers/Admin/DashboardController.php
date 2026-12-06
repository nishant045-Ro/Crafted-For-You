<?php

namespace App\Http\Controllers\Admin;

use App\Models\BoxStyle;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class DashboardController extends AdminController
{
    public function index()
    {
        $revenueStatuses = [Order::STATUS_DELIVERED, Order::STATUS_SHIPPED, Order::STATUS_PACKED, Order::STATUS_CRAFTING];

        $stats = [
            'revenue' => (float) Order::whereIn('status', $revenueStatuses)->sum('total'),
            'orders' => Order::count(),
            'pending' => Order::where('status', Order::STATUS_PENDING)->count(),
            'products' => Product::active()->count(),
            'customers' => \App\Models\User::where('role', 'customer')->count(),
            'artisans' => \App\Models\Artisan::count(),
            'boxes_built' => (int) DB::table('order_items')->where('item_type', 'gift_box')->sum('quantity'),
            'avg_order' => (float) Order::avg('total'),
        ];

        $statusCounts = Order::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        $ordersByStatus = collect(config('crafted.order_statuses'))->map(fn ($label, $status) => [
            'status' => $status,
            'label' => $label,
            'count' => (int) ($statusCounts[$status] ?? 0),
        ])->values();

        $last14 = collect(range(13, 0))->map(function ($daysAgo) {
            $date = now()->subDays($daysAgo);

            return [
                'date' => $date->format('M j'),
                'total' => (float) Order::whereDate('placed_at', $date->toDateString())->sum('total'),
            ];
        });

        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereNotIn('orders.status', [Order::STATUS_CANCELLED])
            ->selectRaw('order_items.item_name, SUM(order_items.quantity) as units, SUM(order_items.line_total) as revenue')
            ->groupBy('order_items.item_name')
            ->orderByDesc('units')
            ->limit(5)
            ->get();

        $lowStock = Product::active()
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->with('category')
            ->take(6)
            ->get();

        $recentOrders = Order::with('user')->latestFirst()->take(8)->get();

        $topCategories = Category::active()
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->orderByDesc('products_count')
            ->take(6)
            ->get();

        $recentBoxStyles = BoxStyle::active()->orderBy('sort_order')->get();

        return view('admin.dashboard', compact(
            'stats',
            'ordersByStatus',
            'last14',
            'topProducts',
            'lowStock',
            'recentOrders',
            'topCategories',
            'recentBoxStyles',
        ));
    }
}
