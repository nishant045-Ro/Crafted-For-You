<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') &middot; {{ config('crafted.name') }} Admin</title>

    <link rel="icon" href="{{ asset('images/brand/favicon.svg') }}">

    {{-- Live reload for local development --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ sidebarOpen: false }" x-on:keydown.escape.window="sidebarOpen = false"
      class="min-h-screen bg-parchment/40 font-sans text-bark-800 antialiased">

{{-- Mobile top bar --}}
<header class="sticky top-0 z-30 flex items-center justify-between border-b border-bark-200 bg-cream px-4 py-3 lg:hidden">
    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
        <img src="{{ asset('images/brand/logo.svg') }}" alt="" class="h-8 w-8">
        <span class="font-display text-lg text-bark-900">Admin</span>
    </a>

    <button type="button" @click="sidebarOpen = ! sidebarOpen"
            class="btn btn-ghost btn-sm" aria-label="Toggle navigation">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
        </svg>
    </button>
</header>

<div class="lg:flex">

    {{-- ----------------------------- SIDEBAR ----------------------------- --}}
    <aside
        class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full overflow-y-auto border-r border-bark-200 bg-cream transition-transform lg:static lg:z-auto lg:translate-x-0"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    >
        <div class="flex h-16 items-center gap-2.5 border-b border-bark-200 px-5">
            <img src="{{ asset('images/brand/logo.svg') }}" alt="" class="h-9 w-9">
            <div>
                <p class="font-display text-base leading-none text-bark-900">{{ config('crafted.name') }}</p>
                <p class="mt-0.5 text-[0.65rem] uppercase tracking-widest text-clay-700">Admin panel</p>
            </div>
        </div>

        <nav class="space-y-6 p-4" aria-label="Admin">
            @php
                $navGroups = [
                    [
                        'label' => 'Overview',
                        'links' => [
                            ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'grid'],
                        ],
                    ],
                    [
                        'label' => 'Sales',
                        'links' => [
                            ['route' => 'admin.orders.index', 'label' => 'Orders', 'icon' => 'receipt'],
                        ],
                    ],
                    [
                        'label' => 'Catalogue',
                        'links' => [
                            ['route' => 'admin.products.index', 'label' => 'Products', 'icon' => 'tag'],
                            ['route' => 'admin.categories.index', 'label' => 'Categories', 'icon' => 'folder'],
                            ['route' => 'admin.artisans.index', 'label' => 'Artisans', 'icon' => 'user'],
                        ],
                    ],
                    [
                        'label' => 'Gift box builder',
                        'links' => [
                            ['route' => 'admin.box-sizes.index', 'label' => 'Box sizes', 'icon' => 'cube'],
                            ['route' => 'admin.box-styles.index', 'label' => 'Box styles', 'icon' => 'swatch'],
                            ['route' => 'admin.personalizations.index', 'label' => 'Personalization', 'icon' => 'sparkle'],
                        ],
                    ],
                ];

                $icons = [
                    'grid' => 'M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z',
                    'receipt' => 'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z',
                    'tag' => 'M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.569 3Z M6 6h.008v.008H6V6Z',
                    'folder' => 'M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z',
                    'user' => 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z',
                    'cube' => 'm21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9',
                    'swatch' => 'M9.53 16.122a3 3 0 0 0-5.78 1.128 2.25 2.25 0 0 0 1.9 2.226h5.324a2.25 2.25 0 0 0 1.9-2.226 3 3 0 0 0-5.342 1.128 3 3 0 0 0-5.78 1.128M15 4.5H3.545m12.866 0H18.21l3.049-3.162a.75.75 0 0 0-.564-1.248H3.547a.75.75 0 0 0-.564 1.248L6 4.5m12.545 0 3.162-3.162a.75.75 0 0 0-1.248-.564L19.455 4.5M9 20.121a48.66 48.66 0 0 1 3.51-3.518c2.088-1.328 3.818-1.434 4.764-1.434zM5.742 6.136l9.476 5.834M21.12 12.055a48.66 48.66 0 0 0-3.51-3.518c-2.088-1.328-3.818-1.434-4.764-1.434',
                    'sparkle' => 'M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456Z',
                ];
            @endphp

            @foreach ($navGroups as $group)
                <div>
                    <p class="px-3 text-[0.65rem] font-semibold uppercase tracking-widest text-bark-400">{{ $group['label'] }}</p>

                    <ul class="mt-2 space-y-0.5">
                        @foreach ($group['links'] as $link)
                            @php $active = request()->routeIs($link['route']); @endphp
                            <li>
                                <a href="{{ route($link['route']) }}"
                                   class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-sm transition
                                          {{ $active
                                                ? 'bg-clay-600 font-medium text-cream shadow-sm'
                                                : 'text-bark-600 hover:bg-bark-100 hover:text-bark-900' }}">
                                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$link['icon']] }}" />
                                    </svg>
                                    {{ $link['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </nav>

        <div class="space-y-3 border-t border-bark-200 p-4">
            <a href="{{ route('home') }}" target="_blank" rel="noopener"
               class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm text-bark-600 transition hover:bg-bark-100 hover:text-bark-900">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                </svg>
                View storefront
            </a>

            <div class="flex items-center gap-2.5 rounded-xl bg-bark-100 px-3 py-2.5">
                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-clay-600 text-xs font-bold text-cream">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-xs font-semibold text-bark-900">{{ auth()->user()->name }}</p>
                    <p class="truncate text-[0.7rem] text-bark-500">{{ auth()->user()->email }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full rounded-xl px-3 py-2 text-left text-sm text-bark-600 transition hover:bg-rose-50 hover:text-rose-700">
                    Log out
                </button>
            </form>
        </div>
    </aside>

    {{-- Mobile backdrop --}}
    <div x-show="sidebarOpen" x-on:click="sidebarOpen = false" x-cloak
         class="fixed inset-0 z-30 bg-bark-900/40 lg:hidden"></div>

    {{-- ----------------------------- CONTENT ----------------------------- --}}
    <div class="min-w-0 flex-1">
        <main class="px-4 py-6 sm:px-6 lg:px-10 lg:py-10">
            @if (session('success'))
                <div class="mb-6 flex items-start gap-3 rounded-2xl border border-leaf-500/30 bg-leaf-100 px-4 py-3 text-sm text-leaf-700">
                    <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 flex items-start gap-3 rounded-2xl border border-rose-500/30 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-rose-500/30 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    <p class="font-semibold">Please fix the following:</p>
                    <ul class="mt-1.5 list-inside list-disc space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')

</body>
</html>
