<?php

namespace App\Http\Controllers;

use App\Models\Artisan;
use App\Models\BoxSize;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Product::active()
            ->with(['artisan', 'category'])
            ->featured()
            ->inStock()
            ->latest()
            ->take(8)
            ->get();

        if ($featured->count() < 8) {
            $extra = Product::active()
                ->with(['artisan', 'category'])
                ->inStock()
                ->whereNotIn('id', $featured->pluck('id'))
                ->latest()
                ->take(8 - $featured->count())
                ->get();

            $featured = $featured->concat($extra);
        }

        $stats = [
            'artisans' => Artisan::count(),
            'products' => Product::active()->count(),
            'delivered' => Order::where('status', Order::STATUS_DELIVERED)->count(),
            'boxes' => BoxSize::active()->count(),
        ];

        return view('home', [
            'featured' => $featured,
            'categories' => Category::active()->orderBy('sort_order')->take(6)->get(),
            'boxSizes' => BoxSize::active()->orderBy('capacity')->get(),
            'artisans' => Artisan::withCount('products')->orderByDesc('products_count')->take(4)->get(),
            'stats' => $stats,
        ]);
    }
}
