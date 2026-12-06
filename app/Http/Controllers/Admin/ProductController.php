<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\ProductRequest;
use App\Models\Artisan;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductController extends AdminController
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'artisan'])->withTrashed();

        if ($request->filled('q')) {
            $query->search($request->string('q')->toString());
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->input('category')));
        }

        if ($request->filled('status')) {
            match ($request->input('status')) {
                'active' => $query->where('is_active', true),
                'inactive' => $query->where('is_active', false),
                'low' => $query->whereColumn('stock', '<=', 5),
                'trashed' => $query->onlyTrashed(),
                default => null,
            };
        }

        if ($request->filled('category') || $request->filled('q')) {
            $query->whereNull('deleted_at');
        }

        $products = $query->orderByDesc('is_featured')->latest()->paginate(15)->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.products.create', [
            'product' => new Product([
                'is_active' => true,
                'is_featured' => false,
                'lead_time_days' => 2,
                'stock' => 0,
            ]),
            'categories' => Category::orderBy('sort_order')->get(),
            'artisans' => Artisan::orderBy('name')->get(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $product = Product::create($this->payload($request));

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('success', 'Product "'.$product->name.'" was created.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', [
            'product' => $product,
            'categories' => Category::orderBy('sort_order')->get(),
            'artisans' => Artisan::orderBy('name')->get(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($this->payload($request));

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('success', 'Product "'.$product->name.'" was updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return $this->done('Product "'.$product->name.'" was moved to the trash.');
    }

    public function restore(int $id): RedirectResponse
    {
        $product = Product::withTrashed()->findOrFail($id);
        $product->restore();

        return $this->done('Product "'.$product->name.'" was restored.');
    }

    public function toggle(Product $product): RedirectResponse
    {
        $product->update(['is_active' => ! $product->is_active]);

        return $this->done(
            $product->name.' is now '.($product->is_active ? 'visible in the shop.' : 'hidden from the shop.')
        );
    }

    public function feature(Product $product): RedirectResponse
    {
        $product->update(['is_featured' => ! $product->is_featured]);

        return $this->done($product->name.' '.($product->is_featured ? 'is now featured on the home page.' : 'is no longer featured.'));
    }

    private function payload(ProductRequest $request): array
    {
        $data = $request->validated();

        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sale_price'] = $request->input('sale_price') !== null && $request->input('sale_price') !== ''
            ? (float) $request->input('sale_price')
            : null;
        $data['artisan_id'] = $request->input('artisan_id') ?: null;

        return $data;
    }
}
