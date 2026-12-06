@php
    $navCategories = $navCategories ?? collect();
    $cartCount = $globalCartCount ?? 0;
@endphp

<header x-data="{ mobile: false, search: false }" class="sticky top-0 z-40 border-b border-bark-200/70 bg-cream/90 backdrop-blur">

    {{-- Announcement bar --}}
    <div class="bg-bark-800 text-cream">
        <div class="wrap flex items-center justify-center gap-2 py-2 text-center text-xs">
            <svg class="hidden h-4 w-4 shrink-0 sm:block" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.5a.56.56 0 0 1 1.04 0l2.13 5.11a.56.56 0 0 0 .95.24l4.76-3.06a.56.56 0 0 1 .78.71l-1.9 5.37a.56.56 0 0 0 .63.7l5.36.98a.56.56 0 0 1 .29.95l-4.35 3.8a.56.56 0 0 0-.13.7l2.28 5.13a.56.56 0 0 1-.77.72l-4.74-3.06a.56.56 0 0 0-.95.25l-2.12 5.11a.56.56 0 0 1-1.04 0l-2.13-5.11a.56.56 0 0 0-.95-.25l-4.74 3.06a.56.56 0 0 1-.78-.72l2.28-5.13a.56.56 0 0 0 .13-.7l-4.35-3.8a.56.56 0 0 1 .29-.95l5.36-.98a.56.56 0 0 0 .63-.7l-1.9-5.37a.56.56 0 0 1 .78-.71l4.76 3.06a.56.56 0 0 0 .95-.24l2.13-5.11Z" />
            </svg>
            <p>
                Handmade in Nepal &middot; Free delivery on orders over
                <span class="font-semibold">{{ money(config('crafted.shipping.free_threshold')) }}</span>
            </p>
        </div>
    </div>

    {{-- Main bar --}}
    <nav class="wrap flex items-center justify-between gap-4 py-4">

        <a href="{{ route('home') }}" class="group flex shrink-0 items-center gap-2.5">
            <span class="grid h-10 w-10 place-items-center rounded-2xl bg-clay-600 text-cream shadow-soft transition group-hover:bg-clay-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.34 8.34 12 3 3.66 8.34M5 10v9m14-9v9M3 19h18M12 3v16" />
                </svg>
            </span>
            <span class="leading-tight">
                <span class="block font-display text-lg font-semibold text-bark-900">Crafted For You</span>
                <span class="block text-[0.65rem] uppercase tracking-[0.18em] text-bark-500">Handmade gifts</span>
            </span>
        </a>

        {{-- Desktop links --}}
        <div class="hidden items-center gap-7 lg:flex">
            <a href="{{ route('shop.index') }}"
               class="text-sm font-medium text-bark-700 transition hover:text-clay-700 {{ request()->routeIs('shop.*') ? 'text-clay-700' : '' }}">Shop</a>

            <div x-data="{ open: false }" class="relative">
                <button @click="open = ! open" class="flex items-center gap-1 text-sm font-medium text-bark-700 transition hover:text-clay-700">
                    Categories
                    <svg class="h-3.5 w-3.5 transition" :class="open && 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <div x-show="open" @click.outside="open = false" x-cloak
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="absolute left-1/2 z-50 mt-4 w-64 -translate-x-1/2 rounded-3xl border border-bark-200 bg-white p-2 shadow-lift">
                    @foreach ($navCategories as $category)
                        <a href="{{ route('shop.index', ['category' => $category->slug]) }}"
                           class="flex items-center gap-3 rounded-2xl px-3 py-2.5 text-sm text-bark-700 transition hover:bg-sand/50 hover:text-clay-700">
                            <span class="h-9 w-9 shrink-0 overflow-hidden rounded-xl bg-parchment">
                                <img src="{{ asset($category->image) }}" alt="" class="h-full w-full object-cover">
                            </span>
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            <a href="{{ route('giftbox.create') }}"
               class="btn btn-secondary btn-sm {{ request()->routeIs('giftbox.*') ? 'border-clay-400 text-clay-700' : '' }}">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.34 8.34 12 3 3.66 8.34M5 10v9m14-9v9M3 19h18M12 3v16" />
                </svg>
                Build a Gift Box
            </a>

            <a href="{{ route('artisans.index') }}"
               class="text-sm font-medium text-bark-700 transition hover:text-clay-700 {{ request()->routeIs('artisans.*') ? 'text-clay-700' : '' }}">Artisans</a>
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-1.5">

            <button @click="search = ! search" aria-label="Search products"
                    class="grid h-10 w-10 place-items-center rounded-full text-bark-700 transition hover:bg-sand/60 hover:text-clay-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </button>

            <a href="{{ route('cart.index') }}" aria-label="Cart" class="relative grid h-10 w-10 place-items-center rounded-full text-bark-700 transition hover:bg-sand/60 hover:text-clay-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12A1.125 1.125 0 0 1 19.75 22H4.25a1.125 1.125 0 0 1-1.12-1.493l1.263-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                </svg>
                @if ($cartCount > 0)
                    <span class="absolute -right-0.5 -top-0.5 grid h-5 min-w-[1.25rem] place-items-center rounded-full bg-clay-600 px-1 text-[0.65rem] font-bold text-cream">
                        {{ $cartCount > 99 ? '99+' : $cartCount }}
                    </span>
                @endif
            </a>

            @auth
                <div x-data="{ open: false }" class="relative hidden sm:block">
                    <button @click="open = ! open" class="flex items-center gap-2 rounded-full py-1 pl-1 pr-3 transition hover:bg-sand/60">
                        <span class="grid h-8 w-8 place-items-center rounded-full bg-clay-100 text-xs font-bold text-clay-700">
                            {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="max-w-[7rem] truncate text-sm font-medium text-bark-700">{{ auth()->user()->name }}</span>
                    </button>

                    <div x-show="open" @click.outside="open = false" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="absolute right-0 z-50 mt-3 w-56 overflow-hidden rounded-3xl border border-bark-200 bg-white p-1.5 shadow-lift">
                        <a href="{{ route('orders.index') }}" class="block rounded-2xl px-3.5 py-2.5 text-sm text-bark-700 transition hover:bg-sand/50">My orders</a>
                        <a href="{{ route('profile.edit') }}" class="block rounded-2xl px-3.5 py-2.5 text-sm text-bark-700 transition hover:bg-sand/50">Profile</a>

                        @if (auth()->user()->isAdmin())
                            <div class="my-1 border-t border-bark-100"></div>
                            <a href="{{ route('admin.dashboard') }}" class="block rounded-2xl px-3.5 py-2.5 text-sm font-medium text-clay-700 transition hover:bg-clay-50">
                                Admin dashboard
                            </a>
                        @endif

                        <div class="my-1 border-t border-bark-100"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full rounded-2xl px-3.5 py-2.5 text-start text-sm text-rose-600 transition hover:bg-rose-50">
                                Log out
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm hidden sm:inline-flex">Log in</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm hidden sm:inline-flex">Sign up</a>
            @endauth

            <button @click="mobile = ! mobile" aria-label="Menu" class="grid h-10 w-10 place-items-center rounded-full text-bark-700 transition hover:bg-sand/60 lg:hidden">
                <svg class="h-5 w-5" x-show="! mobile" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
                <svg class="h-5 w-5" x-show="mobile" x-cloak fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </nav>

    {{-- Search --}}
    <div x-show="search" x-cloak class="border-t border-bark-200/70 bg-parchment/60"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0">
        <form method="GET" action="{{ route('shop.index') }}" class="wrap flex items-center gap-3 py-4">
            <svg class="h-5 w-5 shrink-0 text-bark-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </svg>
            <input type="search" name="q" value="{{ request('q') }}" autofocus
                   placeholder="Search candles, pottery, scarves&hellip;"
                   class="input border-transparent bg-white/80">
            <button class="btn btn-primary btn-sm">Search</button>
            @if (request()->filled('q'))
                <a href="{{ route('shop.index') }}" class="btn btn-ghost btn-sm">Clear</a>
            @endif
        </form>
    </div>

    {{-- Mobile menu --}}
    <div x-show="mobile" x-cloak class="border-t border-bark-200/70 bg-parchment/40 lg:hidden">
        <div class="wrap space-y-1 py-4">
            <a href="{{ route('shop.index') }}" class="block rounded-2xl px-3 py-2.5 text-sm font-medium text-bark-700 transition hover:bg-sand/60">Shop all</a>
            <a href="{{ route('giftbox.create') }}" class="block rounded-2xl px-3 py-2.5 text-sm font-medium text-clay-700 transition hover:bg-clay-50">Build a Gift Box</a>
            <a href="{{ route('artisans.index') }}" class="block rounded-2xl px-3 py-2.5 text-sm font-medium text-bark-700 transition hover:bg-sand/60">Meet our artisans</a>
            <a href="{{ route('cart.index') }}" class="block rounded-2xl px-3 py-2.5 text-sm font-medium text-bark-700 transition hover:bg-sand/60">Cart ({{ $cartCount }})</a>

            <div class="!mt-3 border-t border-bark-200 pt-3">
                <p class="px-3 pb-1.5 text-[0.65rem] font-semibold uppercase tracking-[0.18em] text-bark-500">Categories</p>
                <div class="flex flex-wrap gap-2 px-3">
                    @foreach ($navCategories as $category)
                        <a href="{{ route('shop.index', ['category' => $category->slug]) }}"
                           class="chip border border-bark-200 bg-white text-bark-700 transition hover:border-clay-300 hover:text-clay-700">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="!mt-3 border-t border-bark-200 pt-3 sm:hidden">
                @auth
                    <a href="{{ route('orders.index') }}" class="block rounded-2xl px-3 py-2.5 text-sm font-medium text-bark-700 transition hover:bg-sand/60">My orders</a>
                    <a href="{{ route('profile.edit') }}" class="block rounded-2xl px-3 py-2.5 text-sm font-medium text-bark-700 transition hover:bg-sand/60">Profile</a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="block rounded-2xl px-3 py-2.5 text-sm font-medium text-clay-700 transition hover:bg-clay-50">Admin dashboard</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full rounded-2xl px-3 py-2.5 text-start text-sm font-medium text-rose-600 transition hover:bg-rose-50">Log out</button>
                    </form>
                @else
                    <div class="flex gap-2 px-3 pt-1">
                        <a href="{{ route('login') }}" class="btn btn-secondary btn-sm flex-1">Log in</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm flex-1">Sign up</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>

</header>
