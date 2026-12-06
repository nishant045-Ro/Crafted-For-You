@php
    $navCategories = $navCategories ?? collect();
@endphp

<footer class="mt-20 border-t border-bark-200/70 bg-bark-900 text-bark-200">
    <div class="wrap grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-4">

        <div class="lg:col-span-1">
            <div class="flex items-center gap-2.5">
                <span class="grid h-10 w-10 place-items-center rounded-2xl bg-clay-600 text-cream">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.34 8.34 12 3 3.66 8.34M5 10v9m14-9v9M3 19h18M12 3v16" />
                    </svg>
                </span>
                <span class="font-display text-lg font-semibold text-cream">Crafted For You</span>
            </div>

            <p class="mt-4 max-w-xs text-sm leading-relaxed text-bark-300">
                {{ config('crafted.description') }} Every order directly supports a maker in our valley.
            </p>

            <p class="mt-5 text-xs text-bark-400">{{ config('crafted.address') }}</p>
            <p class="text-xs text-bark-400">{{ config('crafted.contact_email') }}</p>
        </div>

        <div>
            <h3 class="!text-sm font-semibold uppercase tracking-[0.15em] text-cream">Shop</h3>
            <ul class="mt-4 space-y-2.5 text-sm">
                <li><a href="{{ route('shop.index') }}" class="transition hover:text-clay-300">All products</a></li>
                <li><a href="{{ route('giftbox.create') }}" class="transition hover:text-clay-300">Build a gift box</a></li>
                <li><a href="{{ route('artisans.index') }}" class="transition hover:text-clay-300">Our artisans</a></li>
                <li><a href="{{ route('cart.index') }}" class="transition hover:text-clay-300">Your cart</a></li>
            </ul>
        </div>

        <div>
            <h3 class="!text-sm font-semibold uppercase tracking-[0.15em] text-cream">Categories</h3>
            <ul class="mt-4 space-y-2.5 text-sm">
                @foreach ($navCategories->take(6) as $category)
                    <li><a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="transition hover:text-clay-300">{{ $category->name }}</a></li>
                @endforeach
            </ul>
        </div>

        <div>
            <h3 class="!text-sm font-semibold uppercase tracking-[0.15em] text-cream">Your account</h3>
            <ul class="mt-4 space-y-2.5 text-sm">
                @auth
                    <li><a href="{{ route('orders.index') }}" class="transition hover:text-clay-300">My orders</a></li>
                    <li><a href="{{ route('profile.edit') }}" class="transition hover:text-clay-300">Profile</a></li>
                    @if (auth()->user()->isAdmin())
                        <li><a href="{{ route('admin.dashboard') }}" class="transition hover:text-clay-300">Admin dashboard</a></li>
                    @endif
                @else
                    <li><a href="{{ route('login') }}" class="transition hover:text-clay-300">Log in</a></li>
                    <li><a href="{{ route('register') }}" class="transition hover:text-clay-300">Create an account</a></li>
                @endauth
                <li><a href="{{ route('checkout.create') }}" class="transition hover:text-clay-300">Checkout</a></li>
            </ul>
        </div>
    </div>

    <div class="border-t border-bark-800">
        <div class="wrap flex flex-col items-center justify-between gap-3 py-6 text-xs text-bark-400 sm:flex-row">
            <p>&copy; {{ date('Y') }} {{ config('crafted.name') }}. {{ config('crafted.tagline') }}.</p>
            <p>Made with care in Nepal &middot; Prices in {{ config('crafted.currency') }}</p>
        </div>
    </div>
</footer>
