@extends('layouts.app')

@section('title', 'Checkout — '.config('crafted.name'))

@section('content')

<div class="wrap py-10">

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="eyebrow">Step 2 of 3</p>
            <h1 class="mt-2 font-display text-3xl text-bark-900 sm:text-4xl">Checkout</h1>
            <p class="mt-2 text-sm text-bark-600">
                Tell us where to deliver and how you would like to pay.
            </p>
        </div>
    </div>

    <form method="POST" action="{{ route('checkout.store') }}"
          x-data="{ selectedAddress: {{ $addresses->first()?->id ?? 'null' }} }"
          class="mt-10 grid gap-10 lg:grid-cols-[1fr_22rem]">
        @csrf

        <div class="space-y-8">

            {{-- ----------------------------- ADDRESSES ----------------------------- --}}
            <section class="card p-6 sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="font-display text-2xl text-bark-900">Delivery address</h2>
                    <span class="text-sm text-bark-500">{{ $addresses->count() }} saved</span>
                </div>

                @if ($addresses->isNotEmpty())
                    <div class="mt-6 grid gap-3 sm:grid-cols-2">
                        @foreach ($addresses as $address)
                            <label class="relative flex cursor-pointer gap-3 rounded-2xl border p-4 transition"
                                   :class="selectedAddress === {{ $address->id }}
                                       ? 'border-clay-500 bg-clay-50 ring-2 ring-clay-500/25'
                                       : 'border-bark-200 bg-white hover:border-bark-300'">
                                <input type="radio" name="address_id" value="{{ $address->id }}"
                                       class="mt-1 h-4 w-4 border-bark-300 text-clay-600 focus:ring-clay-500"
                                       x-model.number="selectedAddress"
                                       @checked($loop->first)>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold text-bark-900">
                                        {{ $address->label }} &middot; {{ $address->recipient_name }}
                                        @if ($address->is_default)
                                            <span class="badge-leaf ml-1 align-middle">Default</span>
                                        @endif
                                    </p>
                                    <p class="mt-1 text-xs text-bark-600">{{ $address->full_address }}</p>
                                    <p class="mt-1 text-xs text-bark-500">{{ $address->phone }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                @else
                    <div class="mt-6 rounded-2xl border border-dashed border-clay-300 bg-clay-50/50 p-6 text-center">
                        <p class="text-sm font-medium text-clay-800">You have no saved address yet.</p>
                        <p class="mt-1 text-xs text-clay-700/80">Add one using the form below to continue.</p>
                    </div>
                @endif

                {{-- Add new address --}}
                <div x-data="{ open: @js($addresses->isEmpty()) }" class="mt-6 border-t border-bark-100 pt-6">
                    <button type="button" @click="open = ! open" class="btn btn-secondary btn-sm" x-show="! open">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Add a new address
                    </button>

                    <div x-show="open" x-cloak>
                        <p class="text-sm font-semibold text-bark-900">New delivery address</p>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="label" class="label">Label</label>
                                <input type="text" name="label" id="label" value="Home" required class="input">
                            </div>
                            <div>
                                <label for="recipient_name" class="label">Recipient name</label>
                                <input type="text" name="recipient_name" id="recipient_name" required class="input"
                                       placeholder="Who receives the gift?">
                            </div>
                            <div>
                                <label for="phone" class="label">Mobile number</label>
                                <input type="text" name="phone" id="phone" required
                                       placeholder="98XXXXXXXX" inputmode="numeric" class="input">
                            </div>
                            <div>
                                <label for="province" class="label">Province</label>
                                <input type="text" name="province" id="province" required class="input">
                            </div>
                            <div>
                                <label for="district" class="label">District</label>
                                <input type="text" name="district" id="district" required class="input">
                            </div>
                            <div>
                                <label for="municipality" class="label">Municipality / Rural municipality</label>
                                <input type="text" name="municipality" id="municipality" class="input">
                            </div>
                            <div>
                                <label for="ward_no" class="label">Ward number</label>
                                <input type="text" name="ward_no" id="ward_no" class="input">
                            </div>
                            <div>
                                <label for="postal_code" class="label">Postal code</label>
                                <input type="text" name="postal_code" id="postal_code" class="input">
                            </div>
                            <div class="sm:col-span-2">
                                <label for="street" class="label">Street / tole / house details</label>
                                <input type="text" name="street" id="street" required class="input"
                                       placeholder="e.g. Jhamsikhel Road, House 22">
                            </div>
                            <label class="flex items-center gap-2.5 text-sm text-bark-700 sm:col-span-2">
                                <input type="checkbox" name="is_default" value="1" class="rounded border-bark-300 text-clay-600 focus:ring-clay-500">
                                Make this my default delivery address
                            </label>
                        </div>

                        <div class="mt-5 flex gap-2">
                            <button type="submit" class="btn btn-primary btn-sm"
                                    formaction="{{ route('addresses.store') }}">
                                Save address
                            </button>
                            <button type="button" @click="open = false" class="btn btn-ghost btn-sm">Cancel</button>
                        </div>

                        <p class="mt-3 text-xs text-bark-500">
                            Saving the address will reload this page so you can select it.
                        </p>
                    </div>
                </div>
            </section>

            {{-- ------------------------------ PAYMENT ------------------------------ --}}
            <section class="card p-6 sm:p-8">
                <h2 class="font-display text-2xl text-bark-900">Payment method</h2>

                <div class="mt-6 grid gap-3 sm:grid-cols-3">
                    @foreach ([
                        'cod' => ['Cash on delivery', 'Pay when the gift arrives'],
                        'esewa' => ['eSewa', 'Scan and pay from your phone'],
                        'khalti' => ['Khalti', 'Scan and pay from your phone'],
                    ] as $value => [$label, $hint])
                        <label class="cursor-pointer rounded-2xl border p-4 transition has-[:checked]:border-clay-500 has-[:checked]:bg-clay-50 has-[:checked]:ring-2 has-[:checked]:ring-clay-500/25 has-[:focus-visible]:border-clay-500 border-bark-200 bg-white hover:border-bark-300">
                            <input type="radio" name="payment_method" value="{{ $value }}"
                                   class="h-4 w-4 border-bark-300 text-clay-600 focus:ring-clay-500"
                                   @checked($value === 'cod')>
                            <p class="mt-2.5 text-sm font-semibold text-bark-900">{{ $label }}</p>
                            <p class="mt-0.5 text-xs text-bark-500">{{ $hint }}</p>
                        </label>
                    @endforeach
                </div>

                <div class="mt-6 border-t border-bark-100 pt-6">
                    <label for="customer_note" class="label">Order note (optional)</label>
                    <textarea name="customer_note" id="customer_note" rows="2" maxlength="500" class="input"
                              placeholder="Anything about delivery timing or the gift?"></textarea>
                </div>
            </section>
        </div>

        {{-- ------------------------------ SUMMARY ------------------------------ --}}
        <aside class="lg:sticky lg:top-32 lg:self-start">
            <div class="card overflow-hidden">
                <div class="border-b border-bark-100 bg-parchment/50 px-6 py-5">
                    <h2 class="font-display text-xl text-bark-900">Your order</h2>
                </div>

                <ul class="max-h-72 divide-y divide-bark-100 overflow-y-auto px-6">
                    @foreach ($cart->items as $item)
                        <li class="flex items-center gap-3 py-3.5">
                            <span class="h-14 w-14 shrink-0 overflow-hidden rounded-xl bg-parchment">
                                @if ($item->display_image)
                                    <img src="{{ asset($item->display_image) }}" alt="" class="h-full w-full object-cover">
                                @endif
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm text-bark-800">{{ $item->display_name }}</p>
                                <p class="text-xs text-bark-500">
                                    Qty {{ $item->quantity }}
                                    @if ($item->isGiftBox() && $item->boxSize)
                                        &middot; {{ $item->boxSize->name }} box
                                    @endif
                                </p>
                            </div>
                            <p class="shrink-0 text-sm font-semibold text-bark-800">{{ money($item->line_total) }}</p>
                        </li>
                    @endforeach
                </ul>

                <div class="space-y-3 border-t border-bark-100 px-6 py-5 text-sm">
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
                    <div class="!mt-4 flex items-center justify-between border-t border-bark-200 pt-4">
                        <span class="font-semibold text-bark-900">Total</span>
                        <span class="font-display text-2xl text-clay-700">{{ money($cart->total) }}</span>
                    </div>
                </div>

                <div class="border-t border-bark-100 px-6 py-5">
                    <button type="submit" class="btn btn-primary w-full"
                            @disabled($addresses->isEmpty())>
                        Place order
                    </button>

                    @if ($addresses->isEmpty())
                        <p class="mt-2 text-center text-xs text-rose-600">
                            Add a delivery address to place your order.
                        </p>
                    @endif

                    <a href="{{ route('cart.index') }}" class="btn btn-ghost btn-sm mt-3 w-full">
                        Back to cart
                    </a>
                </div>
            </div>
        </aside>
    </form>
</div>

@endsection
