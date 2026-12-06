@extends('layouts.app')

@section('title', $product->name.' — '.config('crafted.name'))
@section('description', $product->short_description)

@section('content')

<div class="wrap py-8">
    <nav class="flex flex-wrap items-center gap-2 text-sm text-bark-500">
        <a href="{{ route('home') }}" class="transition hover:text-clay-700">Home</a>
        <span>/</span>
        <a href="{{ route('shop.index') }}" class="transition hover:text-clay-700">Shop</a>
        <span>/</span>
        <a href="{{ route('shop.index', ['category' => $product->category?->slug]) }}" class="transition hover:text-clay-700">
            {{ $product->category?->name }}
        </a>
        <span>/</span>
        <span class="text-bark-700">{{ $product->name }}</span>
    </nav>
</div>

<section class="wrap pb-16">
    <div class="grid gap-10 lg:grid-cols-2">

        {{-- -------------------------------- IMAGE -------------------------------- --}}
        <div>
            <div class="overflow-hidden rounded-4xl border border-bark-200/70 bg-parchment shadow-soft">
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-full">
            </div>

            <div class="mt-4 flex flex-wrap gap-2">
                <span class="chip bg-parchment text-bark-700 ring-1 ring-inset ring-bark-200">
                    SKU: {{ $product->sku }}
                </span>
                @if ($product->weight_grams)
                    <span class="chip bg-parchment text-bark-700 ring-1 ring-inset ring-bark-200">
                        {{ number_format($product->weight_grams) }} g
                    </span>
                @endif
                @if ($product->dimensions)
                    <span class="chip bg-parchment text-bark-700 ring-1 ring-inset ring-bark-200">
                        {{ $product->dimensions }}
                    </span>
                @endif
                <span class="chip bg-parchment text-bark-700 ring-1 ring-inset ring-bark-200">
                    Ready in {{ $product->lead_time_days }} {{ Str::plural('day', $product->lead_time_days) }}
                </span>
            </div>
        </div>

        {{-- -------------------------------- DETAILS -------------------------------- --}}
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('shop.index', ['category' => $product->category?->slug]) }}"
                   class="badge-soft">{{ $product->category?->name }}</a>
                @if ($product->is_featured)
                    <span class="chip bg-clay-600 text-cream">Featured</span>
                @endif
            </div>

            <h1 class="mt-4 font-display text-3xl leading-tight text-bark-900 sm:text-4xl">{{ $product->name }}</h1>

            @if ($product->rating_count > 0)
                <div class="mt-3 flex items-center gap-3">
                    <x-rating-stars :rating="$product->rating_avg" size="lg" />
                    <span class="text-sm text-bark-500">
                        {{ number_format($product->rating_avg, 1) }} from {{ $product->rating_count }} reviews
                    </span>
                </div>
            @endif

            <div class="mt-6 flex flex-wrap items-baseline gap-3">
                <span class="font-display text-3xl text-clay-700">{{ money($product->current_price) }}</span>
                @if ($product->is_on_sale)
                    <span class="text-lg text-bark-400 line-through">{{ money($product->price) }}</span>
                    <span class="chip bg-rose-600 text-white">Save {{ $product->discount_percent }}%</span>
                @endif
            </div>

            @if ($product->short_description)
                <p class="mt-5 text-base leading-relaxed text-bark-700">{{ $product->short_description }}</p>
            @endif

            {{-- Add to cart --}}
            <div class="mt-8 rounded-3xl border border-bark-200/70 bg-white p-5 shadow-soft">
                @if ($product->is_in_stock)
                    <form method="POST" action="{{ route('cart.store', $product) }}" class="flex flex-wrap items-end gap-3">
                        @csrf
                        <div class="w-28">
                            <label for="quantity" class="label">Quantity</label>
                            <input type="number" name="quantity" id="quantity" value="1" min="1"
                                   max="{{ min(20, $product->stock) }}"
                                   class="input text-center">
                        </div>
                        <button class="btn btn-primary flex-1">Add to cart</button>
                    </form>

                    <p class="mt-3 text-sm {{ $product->is_low_stock ? 'font-semibold text-amber-700' : 'text-bark-500' }}">
                        {{ $product->stock_label }} &middot; {{ $product->stock }} available
                    </p>
                @else
                    <p class="text-sm font-semibold text-rose-700">This item is currently out of stock.</p>
                @endif

                <div class="mt-4 border-t border-bark-100 pt-4">
                    <a href="{{ route('giftbox.create') }}" class="flex items-center gap-2 text-sm font-medium text-clay-700 transition hover:text-clay-800">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.34 8.34 12 3 3.66 8.34M5 10v9m14-9v9M3 19h18M12 3v16" />
                        </svg>
                        Add this inside a custom gift box
                    </a>
                </div>
            </div>

            {{-- Artisan --}}
            @if ($product->artisan)
                <div class="mt-6 rounded-3xl border border-bark-200/70 bg-parchment/50 p-5">
                    <p class="eyebrow">Made by</p>
                    <div class="mt-3 flex items-start gap-4">
                        <img src="{{ asset($product->artisan->photo) }}" alt="{{ $product->artisan->name }}"
                             class="h-16 w-16 shrink-0 rounded-full object-cover shadow-soft">
                        <div class="min-w-0">
                            <a href="{{ route('artisans.show', $product->artisan) }}"
                               class="font-display text-lg text-bark-900 transition hover:text-clay-700">
                                {{ $product->artisan->name }}
                            </a>
                            <p class="text-xs uppercase tracking-wider text-bark-500">
                                {{ $product->artisan->shop_name }} &middot; {{ $product->artisan->location }}
                            </p>
                            <p class="mt-2 text-sm leading-relaxed text-bark-600">
                                {{ Str::limit($product->artisan->bio, 140) }}
                            </p>
                            @if ($product->artisan->is_verified)
                                <span class="badge-leaf mt-2">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                    Verified maker
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- ------------------------------ DESCRIPTION ------------------------------ --}}
    @if ($product->description)
        <div class="mt-16 grid gap-10 lg:grid-cols-[1fr_20rem]">
            <div class="card p-7">
                <h2 class="font-display text-2xl text-bark-900">About this piece</h2>
                <div class="prose-craft mt-4 text-sm">
                    @foreach (explode("\n\n", $product->description) as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>

            <aside class="card h-fit p-6">
                <h2 class="!text-sm font-semibold uppercase tracking-wider text-bark-800">Good to know</h2>
                <ul class="mt-4 space-y-3 text-sm text-bark-600">
                    <li class="flex gap-2.5">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-clay-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>100% handmade, so small variations between pieces are expected.</span>
                    </li>
                    <li class="flex gap-2.5">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-clay-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>Your purchase directly pays the maker.</span>
                    </li>
                    <li class="flex gap-2.5">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-clay-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>Free delivery on orders over {{ money(config('crafted.shipping.free_threshold')) }}.</span>
                    </li>
                    <li class="flex gap-2.5">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-clay-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>Personalization available when you build a gift box.</span>
                    </li>
                </ul>
            </aside>
        </div>
    @endif
</section>

{{-- ------------------------------- RELATED ------------------------------- --}}
@if ($related->isNotEmpty())
    <section class="border-t border-bark-200/70 bg-parchment/40 py-16">
        <div class="wrap">
            <h2 class="section-title">You might also like</h2>

            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($related as $item)
                    <x-product-card :product="$item" />
                @endforeach
            </div>
        </div>
    </section>
@endif

@endsection
