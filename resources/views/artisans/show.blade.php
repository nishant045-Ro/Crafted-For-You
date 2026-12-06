@extends('layouts.app')

@section('title', $artisan->shop_name.' — '.config('crafted.name'))

@section('content')

<div class="wrap py-10">

    <a href="{{ route('artisans.index') }}" class="inline-flex items-center gap-1.5 text-sm text-bark-600 transition hover:text-clay-700">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
        All artisans
    </a>

    {{-- ------------------------------- HEADER ------------------------------- --}}
    <div class="mt-6 grid gap-8 lg:grid-cols-[20rem_1fr] lg:items-center">
        <div class="aspect-[4/3] overflow-hidden rounded-3xl bg-parchment shadow-soft">
            @if ($artisan->photo)
                <img src="{{ asset($artisan->photo) }}" alt="{{ $artisan->shop_name }}" class="h-full w-full object-cover">
            @endif
        </div>

        <div>
            <div class="flex flex-wrap items-center gap-3">
                <p class="eyebrow">Handmade in {{ $artisan->location ?: 'Nepal' }}</p>
                @if ($artisan->is_verified)
                    <span class="inline-flex items-center gap-1 rounded-full bg-leaf-100 px-2.5 py-1 text-[0.7rem] font-medium text-leaf-700">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        Verified maker
                    </span>
                @endif
            </div>

            <h1 class="mt-2 font-display text-3xl text-bark-900 sm:text-4xl">{{ $artisan->shop_name }}</h1>
            <p class="mt-2 text-sm text-bark-500">
                {{ $artisan->name }}
                @if ($artisan->location) &middot; {{ $artisan->location }} @endif
            </p>

            <p class="mt-5 max-w-2xl text-sm leading-relaxed text-bark-600">{{ $artisan->bio }}</p>

            <dl class="mt-6 flex flex-wrap gap-x-10 gap-y-4">
                <div>
                    <dt class="text-xs uppercase tracking-wider text-bark-500">Experience</dt>
                    <dd class="mt-0.5 font-display text-lg text-bark-900">{{ $artisan->years_experience }} yrs</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wider text-bark-500">Products</dt>
                    <dd class="mt-0.5 font-display text-lg text-bark-900">{{ $artisan->products_count ?? $products->total() }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wider text-bark-500">Member since</dt>
                    <dd class="mt-0.5 font-display text-lg text-bark-900">{{ $artisan->created_at->format('M Y') }}</dd>
                </div>
            </dl>
        </div>
    </div>

    {{-- ------------------------------ PRODUCTS ------------------------------ --}}
    <div class="mt-14">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <h2 class="font-display text-2xl text-bark-900">Made by {{ $artisan->shop_name }}</h2>
            <a href="{{ route('shop.index', ['artisan' => $artisan->slug]) }}" class="text-sm font-medium text-clay-700 transition hover:underline">
                Shop everything
            </a>
        </div>

        @if ($products->isEmpty())
            <div class="mt-8">
                <x-empty-state icon="box" title="No products yet"
                               message="This workshop has not listed anything in the shop so far. Please check back soon." />
            </div>
        @else
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>

            <div class="mt-10">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>

@endsection
