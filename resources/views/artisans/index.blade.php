@extends('layouts.app')

@section('title', 'Our Artisans — '.config('crafted.name'))

@section('content')

<div class="wrap py-10">
    <p class="eyebrow">The hands behind the craft</p>
    <h1 class="mt-2 font-display text-3xl text-bark-900 sm:text-4xl">Our artisans</h1>
    <p class="mt-3 max-w-2xl text-sm leading-relaxed text-bark-600">
        Every piece in {{ config('crafted.name') }} is made by a small local workshop. Meet the people
        behind the work, and shop the collections they handcraft.
    </p>

    @if ($artisans->isEmpty())
        <div class="mt-10">
            <x-empty-state icon="artisans" title="No artisans listed yet"
                           message="We are still introducing our maker community. Please check back soon." />
        </div>
    @else
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($artisans as $artisan)
                <a href="{{ route('artisans.show', $artisan) }}" class="card card-hover flex flex-col overflow-hidden">

                    <div class="relative aspect-[4/3] overflow-hidden bg-parchment">
                        @if ($artisan->photo)
                            <img src="{{ asset($artisan->photo) }}" alt="{{ $artisan->shop_name }}"
                                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        @endif

                        @if ($artisan->is_verified)
                            <span class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-cream/95 px-2.5 py-1 text-[0.7rem] font-medium text-leaf-700 shadow-sm">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                                Verified
                            </span>
                        @endif
                    </div>

                    <div class="flex flex-1 flex-col p-5">
                        <h2 class="font-display text-xl text-bark-900">{{ $artisan->shop_name }}</h2>
                        <p class="mt-0.5 text-xs text-bark-500">
                            {{ $artisan->name }}
                            @if ($artisan->location) &middot; {{ $artisan->location }} @endif
                        </p>

                        <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-bark-600">{{ $artisan->bio }}</p>

                        <p class="mt-auto pt-5 text-sm font-medium text-clay-700">
                            {{ $artisan->products_count }} {{ Str::plural('product', $artisan->products_count) }}
                            <span class="text-bark-400">&rarr;</span>
                        </p>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $artisans->links() }}
        </div>
    @endif
</div>

@endsection
