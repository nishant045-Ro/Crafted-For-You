@extends('layouts.admin')

@section('title', 'Edit '.$product->name)

@section('content')

<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-1.5 text-sm text-bark-600 transition hover:text-clay-700">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            All products
        </a>
        <h1 class="mt-2 font-display text-3xl text-bark-900">{{ $product->name }}</h1>
        <p class="mt-1 font-mono text-xs text-bark-400">{{ $product->sku }}</p>
    </div>

    <div class="flex flex-wrap gap-2">
        @if (! $product->trashed())
            <a href="{{ route('shop.show', $product) }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">
                View in shop
            </a>
        @endif

        <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
              onsubmit="return confirm('Delete this product?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">Delete</button>
        </form>
    </div>
</div>

@if ($product->trashed())
    <div class="mt-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-rose-500/30 bg-rose-50 px-4 py-3 text-sm text-rose-700">
        <p>This product is deleted and hidden from the shop.</p>
        <form method="POST" action="{{ route('admin.products.restore', $product->id) }}">
            @csrf
            <button class="btn btn-secondary btn-sm">Restore it</button>
        </form>
    </div>
@endif

<form method="POST" action="{{ route('admin.products.update', $product) }}" class="mt-8">
    @csrf
    @method('PUT')
    @include('admin.products._form')
</form>

@endsection
