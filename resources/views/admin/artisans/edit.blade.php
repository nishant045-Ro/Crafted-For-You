@extends('layouts.admin')

@section('title', 'Edit Artisan')

@section('content')

<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <a href="{{ route('admin.artisans.index') }}" class="inline-flex items-center gap-1.5 text-sm text-bark-600 transition hover:text-clay-700">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            All artisans
        </a>
        <h1 class="mt-2 font-display text-3xl text-bark-900">{{ $artisan->shop_name }}</h1>
    </div>

    <div class="flex gap-2">
        <a href="{{ route('artisans.show', $artisan) }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">
            View public page
        </a>

        <form method="POST" action="{{ route('admin.artisans.destroy', $artisan) }}"
              onsubmit="return confirm('Delete this artisan?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">Delete</button>
        </form>
    </div>
</div>

<form method="POST" action="{{ route('admin.artisans.update', $artisan) }}" class="mt-8">
    @csrf
    @method('PUT')
    @include('admin.artisans._form')
</form>

@endsection
