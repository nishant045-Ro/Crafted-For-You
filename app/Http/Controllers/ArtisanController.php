<?php

namespace App\Http\Controllers;

use App\Models\Artisan;
use App\Models\Product;

class ArtisanController extends Controller
{
    public function index()
    {
        return view('artisans.index', [
            'artisans' => Artisan::withCount('products')->orderBy('name')->paginate(12),
        ]);
    }

    public function show(Artisan $artisan)
    {
        $products = Product::active()
            ->where('artisan_id', $artisan->id)
            ->inStock()
            ->with('category')
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->paginate(12);

        return view('artisans.show', [
            'artisan' => $artisan,
            'products' => $products,
        ]);
    }
}
