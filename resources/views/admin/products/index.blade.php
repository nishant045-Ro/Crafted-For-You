@extends('layouts.admin')

@section('title', 'Products')

@section('content')

<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="eyebrow">Catalogue</p>
        <h1 class="mt-1 font-display text-3xl text-bark-900">Products</h1>
        <p class="mt-1.5 text-sm text-bark-500">{{ $products->total() }} in the catalogue</p>
    </div>

    <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        New product
    </a>
</div>

{{-- ------------------------------- FILTERS ------------------------------ --}}
<form method="GET" class="card mt-6 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-5">
    <div class="lg:col-span-2">
        <label for="q" class="sr-only">Search</label>
        <input type="search" name="q" id="q" value="{{ request('q') }}" placeholder="Search name, SKU or description…"
               class="input">
    </div>

    <div>
        <label for="category" class="sr-only">Category</label>
        <select name="category" id="category" class="input">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="status" class="sr-only">Status</label>
        <select name="status" id="status" class="input">
            <option value="">Any status</option>
            @foreach ([
                'active' => 'Active',
                'inactive' => 'Hidden',
                'low' => 'Low stock',
                'trashed' => 'Deleted',
            ] as $value => $label)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="flex gap-2">
        <button class="btn btn-secondary btn-sm flex-1">Filter</button>
        @if (request()->hasAny(['q', 'category', 'status']))
            <a href="{{ route('admin.products.index') }}" class="btn btn-ghost btn-sm">Reset</a>
        @endif
    </div>
</form>

{{-- -------------------------------- TABLE ------------------------------- --}}
<div class="card mt-6 overflow-hidden">
    @if ($products->isEmpty())
        <p class="px-6 py-16 text-center text-sm text-bark-500">
            No products match these filters.
        </p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full min-w-[52rem] text-left text-sm">
                <thead class="border-b border-bark-200 bg-parchment/40 text-xs uppercase tracking-wider text-bark-500">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Product</th>
                        <th class="px-5 py-3.5 font-semibold">Category</th>
                        <th class="px-5 py-3.5 font-semibold">Artisan</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Price</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Stock</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-bark-100">
                    @foreach ($products as $product)
                        @php $trashed = $product->trashed(); @endphp
                        <tr class="{{ $trashed ? 'bg-rose-50/40 opacity-70' : '' }} transition hover:bg-parchment/30">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="h-11 w-11 shrink-0 overflow-hidden rounded-xl bg-parchment">
                                        @if ($product->image)
                                            <img src="{{ asset($product->image) }}" alt="" class="h-full w-full object-cover">
                                        @endif
                                    </span>
                                    <div class="min-w-0">
                                        <a href="{{ route('admin.products.edit', $product) }}"
                                           class="block truncate font-medium text-bark-900 transition hover:text-clay-700">
                                            {{ $product->name }}
                                        </a>
                                        <p class="truncate font-mono text-xs text-bark-400">{{ $product->sku }}</p>
                                    </div>
                                    @if ($product->is_featured && ! $trashed)
                                        <span class="chip shrink-0 bg-amber-50 text-amber-700">Featured</span>
                                    @endif
                                </div>
                            </td>

                            <td class="px-5 py-3.5 text-bark-600">{{ $product->category?->name ?? '—' }}</td>

                            <td class="px-5 py-3.5 text-bark-600">{{ $product->artisan?->shop_name ?? '—' }}</td>

                            <td class="px-5 py-3.5 text-right">
                                <p class="font-medium text-bark-900">{{ money($product->current_price) }}</p>
                                @if ($product->is_on_sale)
                                    <p class="text-xs text-bark-400 line-through">{{ money($product->price) }}</p>
                                @endif
                            </td>

                            <td class="px-5 py-3.5 text-right">
                                <span class="{{ $product->stock === 0 ? 'text-rose-600' : ($product->stock <= 5 ? 'text-amber-600' : 'text-bark-700') }}">
                                    {{ $product->stock }}
                                </span>
                            </td>

                            <td class="px-5 py-3.5">
                                @if ($trashed)
                                    <span class="chip bg-rose-50 text-rose-700">Deleted</span>
                                @else
                                    <span class="chip {{ $product->is_active ? 'bg-leaf-100 text-leaf-700' : 'bg-bark-100 text-bark-500' }}">
                                        {{ $product->is_active ? 'Active' : 'Hidden' }}
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-1">
                                    @if ($trashed)
                                        <form method="POST" action="{{ route('admin.products.restore', $product->id) }}">
                                            @csrf
                                            <button class="btn btn-ghost btn-xs text-leaf-700">Restore</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.products.toggle', $product) }}">
                                            @csrf
                                            <button class="btn btn-ghost btn-xs" title="{{ $product->is_active ? 'Hide from shop' : 'Show in shop' }}">
                                                {{ $product->is_active ? 'Hide' : 'Show' }}
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.products.feature', $product) }}">
                                            @csrf
                                            <button class="btn btn-ghost btn-xs" title="Toggle featured">
                                                {{ $product->is_featured ? 'Unstar' : 'Feature' }}
                                            </button>
                                        </form>

                                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-ghost btn-xs">Edit</a>

                                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                              onsubmit="return confirm('Delete &quot;{{ $product->name }}&quot;? It will be hidden from the shop.')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-ghost btn-xs text-rose-600">Delete</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@if ($products->hasPages())
    <div class="mt-6">{{ $products->links() }}</div>
@endif

@endsection
