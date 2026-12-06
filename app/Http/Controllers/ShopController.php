<?php

namespace App\Http\Controllers;

use App\Models\Artisan;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active()->with(['artisan', 'category']);

        if ($request->filled('category')) {
            $slug = $request->string('category')->toString();
            $query->whereHas('category', fn ($q) => $q->where('slug', $slug));
        }

        if ($request->filled('artisan')) {
            $slug = $request->string('artisan')->toString();
            $query->whereHas('artisan', fn ($q) => $q->where('slug', $slug));
        }

        if ($request->filled('min_price')) {
            // Compare the price the customer actually pays (sale price when set).
            $minimum = (float) $request->input('min_price');

            $query->where(function ($q) use ($minimum) {
                $q->where('sale_price', '>=', $minimum)
                    ->orWhere(function ($q) use ($minimum) {
                        $q->whereNull('sale_price')->where('price', '>=', $minimum);
                    });
            });
        }

        if ($request->filled('q')) {
            $query->search($request->string('q')->toString());
        }

        if ($request->boolean('in_stock')) {
            $query->inStock();
        }

        match ($request->string('sort')->toString()) {
            'price_asc' => $query->orderByRaw('COALESCE(sale_price, price) asc'),
            'price_desc' => $query->orderByRaw('COALESCE(sale_price, price) desc'),
            'name' => $query->orderBy('name'),
            'rating' => $query->orderByDesc('rating_avg'),
            'newest' => $query->latest(),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        $priceBounds = Product::active()
            ->selectRaw('MIN(price) as min_price, MAX(price) as max_price')
            ->first();

        return view('shop.index', [
            'products' => $products,
            'categories' => Category::active()->orderBy('sort_order')->get(),
            'artisans' => Artisan::orderBy('name')->get(),
            'activeCategory' => $request->filled('category')
                ? Category::where('slug', $request->input('category'))->first()
                : null,
            'priceBounds' => $priceBounds,
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        $product->load(['artisan', 'category']);

        $related = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->inStock()
            ->take(4)
            ->get();

        if ($related->count() < 4) {
            $related = $related->concat(
                Product::active()
                    ->where('id', '!=', $product->id)
                    ->whereNotIn('id', $related->pluck('id'))
                    ->inStock()
                    ->take(4 - $related->count())
                    ->get()
            );
        }

        return view('shop.show', [
            'product' => $product,
            'related' => $related,
        ]);
    }
}
