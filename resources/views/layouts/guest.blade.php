<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('crafted.name'))</title>

        <meta name="description" content="@yield('description', config('crafted.description'))">

        <link rel="icon" href="{{ asset('images/brand/favicon.svg') }}" type="image/svg+xml">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-cream text-bark-800 antialiased">

        <div class="flex min-h-screen flex-col justify-center py-10 sm:py-14">

            <div class="wrap">

                <a href="{{ route('home') }}" class="group mx-auto flex w-fit flex-col items-center gap-3 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full border border-bark-200 bg-parchment text-xl text-clay-600 transition group-hover:border-clay-400">
                        &#10047;
                    </span>
                    <span>
                        <span class="section-title block">{{ config('crafted.name') }}</span>
                        <span class="eyebrow block">{{ __('Handmade gift boxes, crafted in Nepal') }}</span>
                    </span>
                </a>

                <div class="card mx-auto mt-8 w-full max-w-md p-6 sm:p-8">
                    {{ $slot }}
                </div>

                <p class="mt-6 text-center">
                    <a href="{{ route('home') }}" class="link text-sm">{{ __('Back to the shop') }}</a>
                </p>

            </div>

        </div>

    </body>
</html>
