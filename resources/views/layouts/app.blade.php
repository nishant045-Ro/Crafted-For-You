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
<body class="min-h-screen bg-cream">

<div class="flex min-h-screen flex-col">

    @include('components.shop.navbar')

    @if (session('success') || session('error') || $errors->any())
        <div class="wrap pt-5">
            <x-shop.flash />
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    @include('components.shop.footer')

</div>

@stack('scripts')

</body>
</html>
