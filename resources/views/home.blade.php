@extends('layouts.app')

@section('title', config('crafted.name').' — '.config('crafted.tagline'))
@section('description', config('crafted.description'))

@section('content')

{{-- ------------------------------- HERO ------------------------------- --}}
<section class="relative overflow-hidden border-b border-bark-200/70 bg-parchment/50">
    <div class="wrap grid items-center gap-12 py-16 lg:grid-cols-2 lg:py-24">
        <div>
            <span class="badge-soft">
                <span class="h-1.5 w-1.5 rounded-full bg-clay-500"></span>
                {{ $stats['artisans'] }} local artisans &middot; {{ $stats['products'] }} handmade items
            </span>

            <h1 class="mt-6 font-display text-4xl leading-[1.1] text-bark-900 sm:text-5xl lg:text-6xl">
                Gifts that were
                <span class="relative whitespace-nowrap">
                    <span class="relative z-10 text-clay-700">made by hand</span>
                    <svg class="absolute -bottom-1 left-0 z-0 w-full text-kraft/70" viewBox="0 0 200 12" fill="none" aria-hidden="true">
                        <path d="M2 8c40-6 80-6 120-3s60 4 76 1" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                    </svg>
                </span>
                , just for you.
            </h1>

            <p class="mt-6 max-w-lg text-base leading-relaxed text-bark-600">
                Build your own gift box from handmade candles, pottery, textiles and woodwork.
                Pick the box, choose your style, add a personal message, and we will pack it by hand
                and deliver it to their door.
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="{{ route('giftbox.create') }}" class="btn btn-primary">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.34 8.34 12 3 3.66 8.34M5 10v9m14-9v9M3 19h18M12 3v16" />
                    </svg>
                    Build a Gift Box
                </a>
                <a href="{{ route('shop.index') }}" class="btn btn-secondary">Browse the shop</a>
            </div>

            <div class="mt-10 flex flex-wrap items-center gap-x-8 gap-y-4">
                <div>
                    <p class="font-display text-2xl text-bark-900">{{ $stats['products'] }}+</p>
                    <p class="text-xs uppercase tracking-wider text-bark-500">Handmade items</p>
                </div>
                <div class="h-10 w-px bg-bark-200"></div>
                <div>
                    <p class="font-display text-2xl text-bark-900">{{ $stats['artisans'] }}</p>
                    <p class="text-xs uppercase tracking-wider text-bark-500">Partner makers</p>
                </div>
                <div class="h-10 w-px bg-bark-200"></div>
                <div>
                    <p class="font-display text-2xl text-bark-900">{{ $stats['delivered'] }}+</p>
                    <p class="text-xs uppercase tracking-wider text-bark-500">Boxes delivered</p>
                </div>
            </div>
        </div>

        <div class="relative">
            <div class="overflow-hidden rounded-4xl border border-bark-200/70 shadow-lift">
                <img src="{{ asset('images/brand/hero.jpg') }}" alt="Handmade gift boxes packed for delivery"
                     class="aspect-[3/2] w-full object-cover">
            </div>

            <div class="absolute -bottom-6 -left-4 hidden w-52 rounded-3xl border border-bark-200/70 bg-white p-4 shadow-lift sm:block">
                <div class="flex items-center gap-2">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-leaf-100 text-leaf-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-bark-900">Packed by hand</p>
                        <p class="text-xs text-bark-500">Tissue paper + card</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ---------------------------- CATEGORIES ---------------------------- --}}
<section class="wrap py-20">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="eyebrow">Browse by craft</p>
            <h2 class="section-title mt-2">Find the perfect handmade piece</h2>
        </div>
        <a href="{{ route('shop.index') }}" class="btn btn-ghost btn-sm">
            See everything
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
            </svg>
        </a>
    </div>

    <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($categories as $category)
            <a href="{{ route('shop.index', ['category' => $category->slug]) }}"
               class="card card-hover group flex items-center gap-4 p-4">
                <span class="h-20 w-20 shrink-0 overflow-hidden rounded-2xl bg-parchment">
                    <img src="{{ asset($category->image) }}" alt="" loading="lazy"
                         class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
                </span>
                <span class="min-w-0">
                    <span class="block font-display text-lg text-bark-900 transition group-hover:text-clay-700">
                        {{ $category->name }}
                    </span>
                    <span class="mt-1 block text-xs text-bark-500">
                        {{ $category->products()->where('is_active', true)->count() }} items
                    </span>
                </span>
            </a>
        @endforeach
    </div>
</section>

{{-- --------------------------- GIFT BOX BUILDER --------------------------- --}}
<section class="border-y border-bark-200/70 bg-bark-900 py-20 text-bark-200">
    <div class="wrap">
        <div class="mx-auto max-w-2xl text-center">
            <p class="eyebrow !text-clay-300">Our signature feature</p>
            <h2 class="section-title mt-2 !text-cream">Build a gift box, your way</h2>
            <p class="mx-auto mt-4 max-w-xl text-bark-300">
                This is what makes us different. You are not buying a pre-packed box.
                You choose every item, the box size, the wrapping style and the message inside.
            </p>
        </div>

        <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($boxSizes as $size)
                <a href="{{ route('giftbox.create', ['size' => $size->id]) }}"
                   class="group rounded-3xl border border-bark-700 bg-bark-800/60 p-6 transition duration-300 hover:-translate-y-1 hover:border-clay-500/60 hover:bg-bark-800">
                    <div class="flex items-baseline justify-between">
                        <h3 class="font-display text-xl text-cream transition group-hover:text-clay-300">{{ $size->name }}</h3>
                        <span class="chip bg-bark-700 text-bark-200">{{ $size->label }}</span>
                    </div>

                    <p class="mt-3 text-sm leading-relaxed text-bark-400">{{ $size->description }}</p>

                    <p class="mt-5 font-display text-2xl text-clay-300">
                        {{ money($size->base_price) }}
                        <span class="text-xs font-sans font-normal text-bark-500">+ items</span>
                    </p>
                </a>
            @endforeach
        </div>

        <div class="mt-10 text-center">
            <a href="{{ route('giftbox.create') }}" class="btn btn-primary">
                Start building
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>
    </div>
</section>

{{-- ------------------------------ FEATURED ------------------------------ --}}
@if ($featured->isNotEmpty())
    <section class="wrap py-20">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow">Loved this month</p>
                <h2 class="section-title mt-2">Handpicked favourites</h2>
            </div>
            <a href="{{ route('shop.index') }}" class="btn btn-ghost btn-sm">Browse the shop</a>
        </div>

        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($featured as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>
@endif

{{-- ----------------------------- HOW IT WORKS ----------------------------- --}}
<section class="border-y border-bark-200/70 bg-parchment/50 py-20">
    <div class="wrap grid items-center gap-12 lg:grid-cols-2">
        <div>
            <p class="eyebrow">Simple by design</p>
            <h2 class="section-title mt-2">How it works</h2>
            <p class="mt-4 max-w-lg text-bark-600">
                No guesswork, no phone calls. You stay in control of every detail,
                and we handle the crafting and the delivery.
            </p>

            <ol class="mt-8 space-y-5">
                @foreach ([
                    ['Choose your items', 'Browse handmade products from verified local artisans and add the ones you like to your box.'],
                    ['Pick box & style', 'Select a box size that fits your picks, then choose the wrapping style you like best.'],
                    ['Add your message', 'Write a personal message, add a recipient name, and note anything our makers should know.'],
                    ['We pack & deliver', 'Our makers prepare your box by hand, we photograph it, and our delivery partner brings it to them.'],
                ] as $index => $step)
                    <li class="flex gap-4">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-clay-600 font-display text-sm text-cream">
                            {{ $index + 1 }}
                        </span>
                        <div>
                            <h3 class="!text-base font-semibold text-bark-900">{{ $step[0] }}</h3>
                            <p class="mt-1 text-sm leading-relaxed text-bark-600">{{ $step[1] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>

        <div class="overflow-hidden rounded-4xl border border-bark-200/70 bg-white shadow-soft">
            <img src="{{ asset('images/brand/craft-process.jpg') }}" alt="A handmade gift box being packed by hand"
                 class="aspect-[1200/420] w-full object-cover">
        </div>
    </div>
</section>

{{-- ------------------------------ ARTISANS ------------------------------ --}}
@if ($artisans->isNotEmpty())
    <section class="wrap py-20">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow">The hands behind the craft</p>
                <h2 class="section-title mt-2">Meet our artisans</h2>
            </div>
            <a href="{{ route('artisans.index') }}" class="btn btn-ghost btn-sm">All artisans</a>
        </div>

        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($artisans as $artisan)
                <a href="{{ route('artisans.show', $artisan) }}" class="card card-hover group p-5 text-center">
                    <img src="{{ asset($artisan->photo) }}" alt="{{ $artisan->name }}"
                         class="mx-auto h-24 w-24 rounded-full object-cover shadow-soft">
                    <h3 class="mt-4 font-display text-lg text-bark-900 transition group-hover:text-clay-700">{{ $artisan->name }}</h3>
                    <p class="text-xs uppercase tracking-wider text-bark-500">{{ $artisan->shop_name }}</p>
                    <p class="mt-2 text-xs text-bark-500">{{ $artisan->location }} &middot; {{ $artisan->products_count }} items</p>

                    @if ($artisan->is_verified)
                        <span class="badge-leaf mt-3">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            Verified maker
                        </span>
                    @endif
                </a>
            @endforeach
        </div>
    </section>
@endif

{{-- -------------------------------- CTA -------------------------------- --}}
<section class="wrap pb-20">
    <div class="overflow-hidden rounded-4xl border border-clay-200 bg-clay-50 px-6 py-14 text-center sm:px-12">
        <h2 class="section-title !text-clay-900">Ready to send something special?</h2>
        <p class="mx-auto mt-3 max-w-lg text-clay-800/80">
            Build a box in about two minutes. Free delivery on orders over
            {{ money(config('crafted.shipping.free_threshold')) }}.
        </p>
        <div class="mt-7 flex flex-wrap justify-center gap-3">
            <a href="{{ route('giftbox.create') }}" class="btn btn-primary">Build a Gift Box</a>
            <a href="{{ route('shop.index') }}" class="btn btn-secondary">Browse handmade items</a>
        </div>
    </div>
</section>

@endsection
