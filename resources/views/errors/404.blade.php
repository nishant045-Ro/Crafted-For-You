@extends('layouts.app')

@section('title', 'Page not found — '.config('crafted.name'))
@section('description', 'The page you were looking for could not be found.')

@section('content')
<section class="wrap py-20 lg:py-28">
    <div class="grid items-center gap-12 lg:grid-cols-2">
        <div>
            <span class="badge-soft">
                <span class="h-1.5 w-1.5 rounded-full bg-clay-500"></span>
                Error 404
            </span>

            <h1 class="mt-6 font-display text-4xl leading-[1.1] text-bark-900 sm:text-5xl">
                This page has wandered off the <span class="text-clay-700">workbench</span>.
            </h1>

            <p class="mt-5 max-w-lg text-base leading-relaxed text-bark-600">
                The link may be old, or the page may have moved. Nothing is broken — let's get you
                back to something handmade.
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('home') }}" class="btn btn-primary">Back to home</a>
                <a href="{{ route('shop.index') }}" class="btn btn-secondary">Browse the shop</a>
                <a href="{{ route('giftbox.create') }}" class="btn btn-ghost">Build a gift box</a>
            </div>
        </div>

        <div class="relative">
            <div class="overflow-hidden rounded-4xl border border-bark-200/70 shadow-lift">
                <img src="{{ asset('images/brand/craft-process.jpg') }}"
                     alt="A handmade gift box being packed"
                     class="aspect-[4/3] w-full object-cover">
            </div>

            <div class="absolute -bottom-6 -left-4 hidden w-56 rounded-3xl border border-bark-200/70 bg-white p-4 shadow-lift sm:block">
                <p class="font-display text-3xl text-clay-700">404</p>
                <p class="mt-1 text-sm text-bark-600">But our makers are still here.</p>
            </div>
        </div>
    </div>
</section>
@endsection
