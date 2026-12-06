@extends('layouts.admin')

@section('title', 'New Product')

@section('content')

<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-1.5 text-sm text-bark-600 transition hover:text-clay-700">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            All products
        </a>
        <h1 class="mt-2 font-display text-3xl text-bark-900">New product</h1>
    </div>
</div>

<form method="POST" action="{{ route('admin.products.store') }}" class="mt-8">
    @csrf
    @include('admin.products._form')
</form>

@endsection
