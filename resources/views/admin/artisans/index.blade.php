@extends('layouts.admin')

@section('title', 'Artisans')

@section('content')

<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="eyebrow">Catalogue</p>
        <h1 class="mt-1 font-display text-3xl text-bark-900">Artisans</h1>
        <p class="mt-1.5 text-sm text-bark-500">{{ $artisans->count() }} partner workshops</p>
    </div>

    <a href="{{ route('admin.artisans.create') }}" class="btn btn-primary btn-sm">New artisan</a>
</div>

<div class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
    @foreach ($artisans as $artisan)
        <div class="card overflow-hidden">
            <div class="flex items-center gap-4 p-5">
                <span class="h-16 w-16 shrink-0 overflow-hidden rounded-2xl bg-parchment">
                    @if ($artisan->photo)
                        <img src="{{ asset($artisan->photo) }}" alt="{{ $artisan->shop_name }}" class="h-full w-full object-cover">
                    @endif
                </span>

                <div class="min-w-0 flex-1">
                    <p class="truncate font-display text-lg text-bark-900">{{ $artisan->shop_name }}</p>
                    <p class="truncate text-xs text-bark-500">
                        {{ $artisan->name }}
                        @if ($artisan->location) &middot; {{ $artisan->location }} @endif
                    </p>
                    <p class="mt-1 text-xs text-bark-400">{{ $artisan->years_experience }} yrs experience</p>
                </div>
            </div>

            <div class="flex items-center gap-2 border-t border-bark-100 px-5 py-3">
                <span class="chip {{ $artisan->is_verified ? 'bg-leaf-100 text-leaf-700' : 'bg-bark-100 text-bark-500' }}">
                    {{ $artisan->is_verified ? 'Verified' : 'Unverified' }}
                </span>

                <span class="chip bg-bark-100 text-bark-600">{{ $artisan->products_count }} products</span>

                <div class="ml-auto flex items-center gap-1">
                    <form method="POST" action="{{ route('admin.artisans.verify', $artisan) }}">
                        @csrf
                        <button class="btn btn-ghost btn-xs">{{ $artisan->is_verified ? 'Unverify' : 'Verify' }}</button>
                    </form>

                    <a href="{{ route('admin.artisans.edit', $artisan) }}" class="btn btn-ghost btn-xs">Edit</a>

                    <form method="POST" action="{{ route('admin.artisans.destroy', $artisan) }}"
                          onsubmit="return confirm('Delete this artisan?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-ghost btn-xs text-rose-600">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>

@if ($artisans->isEmpty())
    <div class="card mt-6 px-6 py-16 text-center text-sm text-bark-500">No artisans yet.</div>
@endif

@endsection
