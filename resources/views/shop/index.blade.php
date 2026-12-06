@extends('layouts.app')

@section('title', ($activeCategory?->name ?? 'Shop').' — '.config('crafted.name'))
@section('description', $activeCategory?->description ?? 'Browse handmade candles, pottery, textiles and woodwork from local Nepali artisans.')

@section('content')

<section class="border-b border-bark-200/70 bg-parchment/50">
    <div class="wrap py-12">
        <p class="eyebrow">The shop</p>
        <h1 class="mt-2 font-display text-3xl text-bark-900 sm:text-4xl">
            {{ $activeCategory?->name ?? 'All handmade items' }}
        </h1>
        <p class="mt-3 max-w-2xl text-bark-600">
            {{ $activeCategory?->description ?? 'Everything is made by hand by verified local artisans. Pick individual items, or build a custom gift box around them.' }}
        </p>
    </div>
</section>

<div class="wrap py-10">
    <div class="grid gap-10 lg:grid-cols-[16rem_1fr]">

        {{-- ------------------------------ FILTERS ------------------------------ --}}
        <aside x-data="{ open: false }" class="lg:sticky lg:top-32 lg:self-start">
            <button @click="open = ! open" class="btn btn-secondary btn-sm w-full justify-between lg:hidden">
                Filters & categories
                <svg class="h-4 w-4" :class="open && 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </button>

            <div x-show="open" x-cloak class="mt-4 lg:!mt-0 lg:!block">
                <form method="GET" action="{{ route('shop.index') }}" class="space-y-6">
                    @if (request()->filled('q'))
                        <input type="hidden" name="q" value="{{ request('q') }}">
                    @endif
                    @if (request()->filled('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif

                    <div class="card p-5">
                        <h2 class="!text-sm font-semibold uppercase tracking-wider text-bark-800">Categories</h2>

                        <ul class="mt-4 space-y-1">
                            <li>
                                <a href="{{ route('shop.index', request()->except('category', 'page')) }}"
                                   class="flex items-center justify-between rounded-xl px-3 py-2 text-sm transition {{ ! $activeCategory ? 'bg-clay-50 font-semibold text-clay-700' : 'text-bark-700 hover:bg-sand/50' }}">
                                    All items
                                </a>
                            </li>
                            @foreach ($categories as $category)
                                <li>
                                    <a href="{{ route('shop.index', array_merge(request()->except('category', 'page'), ['category' => $category->slug])) }}"
                                       class="flex items-center justify-between rounded-xl px-3 py-2 text-sm transition {{ $activeCategory?->id === $category->id ? 'bg-clay-50 font-semibold text-clay-700' : 'text-bark-700 hover:bg-sand/50' }}">
                                        <span>{{ $category->name }}</span>
                                        <span class="text-xs text-bark-400">{{ $category->activeProducts()->count() }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="card p-5">
                        <h2 class="!text-sm font-semibold uppercase tracking-wider text-bark-800">Artisan</h2>
                        <select name="artisan" class="input mt-3 text-sm">
                            <option value="">All artisans</option>
                            @foreach ($artisans as $artisan)
                                <option value="{{ $artisan->slug }}" @selected(request('artisan') === $artisan->slug)>
                                    {{ $artisan->shop_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="card p-5">
                        <label for="min_price" class="!text-sm font-semibold uppercase tracking-wider text-bark-800">
                            Minimum price
                        </label>
                        <select name="min_price" id="min_price" class="input mt-3 text-sm">
                            <option value="">Any price</option>
                            @foreach ([500, 1000, 1500, 2500, 4000] as $amount)
                                <option value="{{ $amount }}" @selected((int) request('min_price') === $amount)>
                                    {{ money($amount) }} and up
                                </option>
                            @endforeach
                        </select>

                        <label class="mt-5 flex cursor-pointer items-center gap-2.5 text-sm text-bark-700">
                            <input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock'))
                                   class="rounded border-bark-300 text-clay-600 focus:ring-clay-500">
                            In stock only
                        </label>

                        <div class="mt-5 flex gap-2">
                            <button class="btn btn-primary btn-sm flex-1">Apply</button>
                            <a href="{{ route('shop.index') }}" class="btn btn-ghost btn-sm">Reset</a>
                        </div>
                    </div>
                </form>
            </div>
        </aside>

        {{-- ------------------------------ RESULTS ------------------------------ --}}
        <div>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <p class="text-sm text-bark-600">
                    Showing <span class="font-semibold text-bark-900">{{ $products->firstItem() ?? 0 }}&ndash;{{ $products->lastItem() ?? 0 }}</span>
                    of <span class="font-semibold text-bark-900">{{ $products->total() }}</span> items
                </p>

                <form method="GET" action="{{ route('shop.index') }}" class="flex items-center gap-2">
                    @foreach (request()->except(['sort', 'page'], ['sort']) as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <label for="sort" class="text-sm text-bark-600">Sort</label>
                    <select name="sort" id="sort" onchange="this.form.submit()" class="input w-auto py-2 text-sm">
                        @foreach ([
                            'newest' => 'Newest first',
                            'price_asc' => 'Price: low to high',
                            'price_desc' => 'Price: high to low',
                            'rating' => 'Top rated',
                            'name' => 'Name A-Z',
                        ] as $value => $label)
                            <option value="{{ $value }}" @selected(request('sort', 'newest') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </form>
            </div>

            @if ($products->isEmpty())
                <div class="mt-8">
                    <x-empty-state icon="search" title="No items matched your search"
                                   message="Try a different keyword, widen the price range, or clear your filters."
                                   :action="route('shop.index')" action-label="Clear all filters" />
                </div>
            @else
                <div class="mt-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                <div class="mt-12">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
