@extends('layouts.app')

@section('title', 'Your Cart — '.config('crafted.name'))

@section('content')

<div class="wrap py-10">

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="eyebrow">Step 1 of 3</p>
            <h1 class="mt-2 font-display text-3xl text-bark-900 sm:text-4xl">Your cart</h1>
        </div>

        @if (! $cart->is_empty)
            <p class="text-sm text-bark-600">
                {{ $cart->items_count }} {{ Str::plural('item', $cart->items_count) }} &middot;
                <span class="font-semibold text-bark-900">{{ money($cart->subtotal) }}</span>
            </p>
        @endif
    </div>

    @if ($cart->is_empty)
        <div class="mt-10">
            <x-empty-state icon="cart" title="Your cart is empty"
                           message="Nothing here yet. Browse the handmade shop, or build a gift box from scratch and let us pack it for you."
                           :action="route('shop.index')" action-label="Browse the shop" />
            <div class="mt-6 text-center">
                <a href="{{ route('giftbox.create') }}" class="btn btn-secondary">Or build a gift box</a>
            </div>
        </div>
    @else
        <div class="mt-10 grid gap-10 lg:grid-cols-[1fr_22rem]">

            {{-- ------------------------------- ITEMS ------------------------------- --}}
            <div>
                <div class="card divide-y divide-bark-100 overflow-hidden">
                    @foreach ($cart->items as $item)
                        <div class="p-5">
                            <div class="flex gap-4">

                                {{-- Image --}}
                                <a href="{{ $item->isGiftBox() ? route('giftbox.create') : route('shop.show', $item->product) }}"
                                   class="h-24 w-24 shrink-0 overflow-hidden rounded-2xl bg-parchment">
                                    @if ($item->display_image)
                                        <img src="{{ asset($item->display_image) }}" alt="{{ $item->display_name }}" class="h-full w-full object-cover">
                                    @else
                                        <span class="grid h-full w-full place-items-center text-bark-300">
                                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="1.4" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.34 8.34 12 3 3.66 8.34M5 10v9m14-9v9M3 19h18M12 3v16" />
                                            </svg>
                                        </span>
                                    @endif
                                </a>

                                {{-- Detail --}}
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="font-display text-lg leading-snug text-bark-900">{{ $item->display_name }}</p>

                                            @if ($item->isGiftBox())
                                                <span class="badge-soft mt-1.5">Personalized gift box</span>
                                            @elseif ($item->product?->artisan)
                                                <p class="mt-1 text-xs text-bark-500">by {{ $item->product->artisan->shop_name }}</p>
                                            @endif
                                        </div>

                                        <p class="shrink-0 font-display text-lg text-clay-700">{{ money($item->line_total) }}</p>
                                    </div>

                                    {{-- Gift box configuration --}}
                                    @if ($item->isGiftBox())
                                        <dl class="mt-3 grid gap-x-6 gap-y-1.5 rounded-2xl bg-parchment/50 p-3.5 text-xs sm:grid-cols-2">
                                            @if ($item->boxSize)
                                                <div class="flex gap-1.5">
                                                    <dt class="text-bark-500">Size:</dt>
                                                    <dd class="font-medium text-bark-800">{{ $item->boxSize->name }} ({{ $item->boxSize->label }})</dd>
                                                </div>
                                            @endif
                                            @if ($item->boxStyle)
                                                <div class="flex gap-1.5">
                                                    <dt class="text-bark-500">Style:</dt>
                                                    <dd class="font-medium text-bark-800">{{ $item->boxStyle->name }}</dd>
                                                </div>
                                            @endif
                                            @if ($item->recipient_name)
                                                <div class="flex gap-1.5">
                                                    <dt class="text-bark-500">For:</dt>
                                                    <dd class="font-medium text-bark-800">{{ $item->recipient_name }}</dd>
                                                </div>
                                            @endif
                                            @if ($item->personalizationOption)
                                                <div class="flex gap-1.5">
                                                    <dt class="text-bark-500">Personalized:</dt>
                                                    <dd class="font-medium text-bark-800">{{ $item->personalizationOption->name }}</dd>
                                                </div>
                                            @endif
                                        </dl>

                                        @if ($item->personalization_text || $item->gift_message)
                                            <blockquote class="mt-3 border-l-2 border-clay-400 pl-3.5 font-display text-sm italic leading-relaxed text-bark-700">
                                                @if ($item->personalization_text)
                                                    &ldquo;{{ $item->personalization_text }}&rdquo;
                                                @endif
                                                @if ($item->gift_message)
                                                    <p class="mt-1 not-italic text-xs text-bark-500">
                                                        Delivery note: {{ $item->gift_message }}
                                                    </p>
                                                @endif
                                            </blockquote>
                                        @endif

                                        @if ($item->contents->isNotEmpty())
                                            <details class="group mt-3">
                                                <summary class="cursor-pointer text-xs font-medium text-clay-700 transition hover:text-clay-800">
                                                    <span class="group-open:hidden">Show the {{ $item->contents_count }} items inside</span>
                                                    <span class="hidden group-open:inline">Hide items inside</span>
                                                </summary>
                                                <ul class="mt-2 space-y-1.5 rounded-2xl border border-bark-100 p-3">
                                                    @foreach ($item->contents as $content)
                                                        <li class="flex items-center justify-between gap-3 text-xs text-bark-600">
                                                            <span class="truncate">{{ $content->quantity }} &times; {{ $content->product?->name ?? 'Removed item' }}</span>
                                                            <span class="shrink-0 text-bark-500">{{ money($content->line_total) }}</span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </details>
                                        @endif
                                    @endif

                                    {{-- Quantity + remove --}}
                                    <div class="mt-4 flex flex-wrap items-center gap-3">
                                        <form method="POST" action="{{ route('cart.update', $item) }}"
                                              class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <label for="qty-{{ $item->id }}" class="text-xs text-bark-500">Qty</label>
                                            <input type="number" name="quantity" id="qty-{{ $item->id }}"
                                                   value="{{ $item->quantity }}" min="1"
                                                   max="{{ $item->isProduct() && $item->product ? max(1, min(20, $item->product->stock)) : 20 }}"
                                                   class="input w-20 py-1.5 text-center text-sm">
                                            <button class="btn btn-secondary btn-sm">Update</button>
                                        </form>

                                        <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-ghost btn-sm text-rose-600 transition hover:bg-rose-50">
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 flex flex-wrap gap-3">
                    <a href="{{ route('shop.index') }}" class="btn btn-secondary btn-sm">Continue shopping</a>

                    <form method="POST" action="{{ route('cart.clear') }}"
                          onsubmit="return confirm('Remove everything from your cart?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-ghost btn-sm text-rose-600">Empty cart</button>
                    </form>
                </div>
            </div>

            {{-- ------------------------------ SUMMARY ------------------------------ --}}
            <aside class="lg:sticky lg:top-32 lg:self-start">
                <div class="card overflow-hidden">
                    <div class="border-b border-bark-100 bg-parchment/50 px-6 py-5">
                        <h2 class="font-display text-xl text-bark-900">Order summary</h2>
                    </div>

                    <div class="space-y-3 px-6 py-5 text-sm">
                        <div class="flex justify-between text-bark-600">
                            <span>Subtotal</span>
                            <span class="font-medium text-bark-800">{{ money($cart->subtotal) }}</span>
                        </div>
                        <div class="flex justify-between text-bark-600">
                            <span>Delivery</span>
                            <span class="font-medium {{ $cart->shipping_fee > 0 ? 'text-bark-800' : 'text-leaf-600' }}">
                                {{ $cart->shipping_fee > 0 ? money($cart->shipping_fee) : 'Free' }}
                            </span>
                        </div>

                        @if ($cart->shipping_fee > 0)
                            @php $remaining = config('crafted.shipping.free_threshold') - $cart->subtotal; @endphp
                            <p class="rounded-2xl bg-clay-50 px-3.5 py-2.5 text-xs text-clay-800">
                                Add {{ money(max(0, $remaining)) }} more for free delivery.
                            </p>
                        @endif

                        <div class="!mt-4 flex items-center justify-between border-t border-bark-200 pt-4">
                            <span class="font-semibold text-bark-900">Total</span>
                            <span class="font-display text-2xl text-clay-700">{{ money($cart->total) }}</span>
                        </div>
                    </div>

                    <div class="space-y-3 border-t border-bark-100 px-6 py-5">
                        @auth
                            <a href="{{ route('checkout.create') }}" class="btn btn-primary w-full">Proceed to checkout</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary w-full">Log in to checkout</a>
                            <p class="text-center text-xs text-bark-500">
                                New here?
                                <a href="{{ route('register') }}" class="font-medium text-clay-700 transition hover:underline">Create an account</a>
                            </p>
                        @endauth

                        <a href="{{ route('giftbox.create') }}" class="btn btn-secondary btn-sm w-full">
                            Add another gift box
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    @endif
</div>

@endsection
