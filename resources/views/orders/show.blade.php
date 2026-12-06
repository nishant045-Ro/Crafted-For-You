@extends('layouts.app')

@section('title', 'Order '.$order->order_number.' — '.config('crafted.name'))

@section('content')

<div class="wrap py-10">

    <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-1.5 text-sm text-bark-600 transition hover:text-clay-700">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
        Back to my orders
    </a>

    {{-- ------------------------------- HEADER ------------------------------- --}}
    <div class="mt-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="eyebrow">Order details</p>
            <h1 class="mt-2 font-display text-3xl text-bark-900 sm:text-4xl">{{ $order->order_number }}</h1>
            <p class="mt-2 text-sm text-bark-600">
                Placed on {{ $order->placed_at->format('j M Y, g:i a') }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <span class="chip ring-1 ring-inset {{ status_badge_classes($order->status) }}">{{ $order->status_label }}</span>

            @if ($order->is_cancellable_by_customer)
                <form method="POST" action="{{ route('orders.cancel', $order) }}"
                      onsubmit="return confirm('Cancel this order?')">
                    @csrf
                    <button class="btn btn-ghost btn-sm text-rose-600">Cancel order</button>
                </form>
            @endif
        </div>
    </div>

    {{-- ------------------------------ PROGRESS ------------------------------ --}}
    <section class="card mt-8 p-6 sm:p-8">
        @if ($order->status === \App\Models\Order::STATUS_CANCELLED)
            <div class="flex items-center gap-3 rounded-2xl bg-rose-50 px-4 py-3.5 text-rose-800">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <p class="text-sm font-medium">This order was cancelled. Any reserved stock has been released.</p>
            </div>
        @else
            @php
                $flow = ['pending', 'crafting', 'packed', 'shipped', 'delivered'];
                $currentIndex = array_search($order->status, $flow, true);
            @endphp

            <ol class="space-y-5">
                @foreach ($flow as $index => $step)
                    @php
                        $done = $index <= $currentIndex;
                        $history = $order->statusHistories->firstWhere('to_status', $step);
                    @endphp
                    <li class="flex gap-4">
                        <div class="flex flex-col items-center">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full text-xs font-bold
                                         {{ $done ? 'bg-clay-600 text-cream' : 'border-2 border-dashed border-bark-300 text-bark-400' }}">
                                @if ($done)
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                    </svg>
                                @else
                                    {{ $index + 1 }}
                                @endif
                            </span>
                            @if (! $loop->last)
                                <span class="mt-1 w-0.5 flex-1 {{ $index < $currentIndex ? 'bg-clay-400' : 'bg-bark-200' }}"></span>
                            @endif
                        </div>

                        <div class="pb-1">
                            <p class="text-sm font-semibold {{ $done ? 'text-bark-900' : 'text-bark-400' }}">
                                {{ config('crafted.order_statuses.'.$step) }}
                            </p>
                            @if ($history)
                                <p class="mt-0.5 text-xs text-bark-500">
                                    {{ $history->created_at->format('j M Y, g:i a') }}
                                    @if ($history->note) &middot; {{ $history->note }} @endif
                                </p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        @endif
    </section>

    <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_22rem]">

        {{-- ------------------------------- ITEMS ------------------------------- --}}
        <div class="space-y-8">

            <section class="card overflow-hidden">
                <div class="border-b border-bark-100 bg-parchment/50 px-6 py-5">
                    <h2 class="font-display text-xl text-bark-900">
                        Items in this order
                        <span class="text-sm font-normal text-bark-500">({{ $order->item_count }})</span>
                    </h2>
                </div>

                <div class="divide-y divide-bark-100">
                    @foreach ($order->items as $item)
                        <div class="p-6">
                            <div class="flex gap-4">
                                <span class="h-20 w-20 shrink-0 overflow-hidden rounded-2xl bg-parchment">
                                    @if ($item->item_image)
                                        <img src="{{ asset($item->item_image) }}" alt="" class="h-full w-full object-cover">
                                    @endif
                                </span>

                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="font-display text-lg text-bark-900">{{ $item->item_name }}</p>
                                            @if ($item->isGiftBox())
                                                <span class="badge-soft mt-1.5">Personalized gift box</span>
                                            @endif
                                        </div>
                                        <p class="shrink-0 font-semibold text-clay-700">{{ money($item->line_total) }}</p>
                                    </div>

                                    <p class="mt-1.5 text-xs text-bark-500">
                                        {{ $item->quantity }} &times; {{ money($item->unit_price) }}
                                    </p>

                                    {{-- Gift box snapshot --}}
                                    @if ($item->isGiftBox() && $item->configuration)
                                        @php $config = $item->configuration; @endphp

                                        <dl class="mt-3 grid gap-x-6 gap-y-1.5 rounded-2xl bg-parchment/50 p-3.5 text-xs sm:grid-cols-2">
                                            @if (! empty($config['box_size']))
                                                <div class="flex gap-1.5">
                                                    <dt class="text-bark-500">Size:</dt>
                                                    <dd class="font-medium text-bark-800">{{ $config['box_size'] }}</dd>
                                                </div>
                                            @endif
                                            @if (! empty($config['box_style']))
                                                <div class="flex gap-1.5">
                                                    <dt class="text-bark-500">Style:</dt>
                                                    <dd class="font-medium text-bark-800">{{ $config['box_style'] }}</dd>
                                                </div>
                                            @endif
                                            @if (! empty($config['recipient_name']))
                                                <div class="flex gap-1.5">
                                                    <dt class="text-bark-500">For:</dt>
                                                    <dd class="font-medium text-bark-800">{{ $config['recipient_name'] }}</dd>
                                                </div>
                                            @endif
                                            @if (! empty($config['personalization']))
                                                <div class="flex gap-1.5">
                                                    <dt class="text-bark-500">Personalized:</dt>
                                                    <dd class="font-medium text-bark-800">{{ $config['personalization'] }}</dd>
                                                </div>
                                            @endif
                                        </dl>

                                        @if (! empty($config['personalization_text']))
                                            <blockquote class="mt-3 border-l-2 border-clay-400 pl-3.5 font-display text-sm italic leading-relaxed text-bark-700">
                                                &ldquo;{{ $config['personalization_text'] }}&rdquo;
                                            </blockquote>
                                        @endif

                                        @if (! empty($config['contents']))
                                            <details class="group mt-3">
                                                <summary class="cursor-pointer text-xs font-medium text-clay-700">
                                                    <span class="group-open:hidden">Show what is inside</span>
                                                    <span class="hidden group-open:inline">Hide what is inside</span>
                                                </summary>
                                                <ul class="mt-2 space-y-1.5 rounded-2xl border border-bark-100 p-3">
                                                    @foreach ($config['contents'] as $content)
                                                        <li class="flex items-center justify-between gap-3 text-xs text-bark-600">
                                                            <span class="truncate">{{ $content['quantity'] }} &times; {{ $content['name'] }}</span>
                                                            <span class="shrink-0 text-bark-500">{{ money($content['unit_price'] * $content['quantity']) }}</span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </details>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- ------------------------------ HISTORY ------------------------------ --}}
            @if ($order->statusHistories->isNotEmpty())
                <section class="card p-6 sm:p-8">
                    <h2 class="font-display text-xl text-bark-900">Status history</h2>

                    <ul class="mt-5 space-y-4">
                        @foreach ($order->statusHistories as $history)
                            <li class="flex gap-3.5">
                                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-clay-500"></span>
                                <div>
                                    <p class="text-sm font-medium text-bark-900">{{ $history->to_status_label }}</p>
                                    <p class="text-xs text-bark-500">{{ $history->created_at->format('j M Y, g:i a') }}</p>
                                    @if ($history->note)
                                        <p class="mt-1 text-sm text-bark-600">{{ $history->note }}</p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>

        {{-- ------------------------------ SIDEBAR ------------------------------ --}}
        <aside class="space-y-6">

            <div class="card p-6">
                <h2 class="!text-sm font-semibold uppercase tracking-wider text-bark-800">Payment</h2>
                <dl class="mt-4 space-y-2.5 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-bark-500">Method</dt>
                        <dd class="font-medium capitalize text-bark-900">{{ $order->payment_method }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-bark-500">Status</dt>
                        <dd class="font-medium capitalize text-bark-900">{{ str_replace('_', ' ', $order->payment_status) }}</dd>
                    </div>
                    @if ($order->transaction_id)
                        <div class="flex justify-between gap-3">
                            <dt class="shrink-0 text-bark-500">Transaction</dt>
                            <dd class="truncate font-mono text-xs text-bark-700">{{ $order->transaction_id }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <div class="card p-6">
                <h2 class="!text-sm font-semibold uppercase tracking-wider text-bark-800">Delivering to</h2>
                <address class="mt-4 not-italic text-sm leading-relaxed text-bark-600">
                    <p class="font-semibold text-bark-900">{{ $order->shipping_address['recipient_name'] ?? '' }}</p>
                    <p class="mt-1">{{ $order->shipping_address['full'] ?? '' }}</p>
                    <p class="mt-1">{{ $order->shipping_address['phone'] ?? '' }}</p>
                </address>
            </div>

            <div class="card p-6">
                <h2 class="!text-sm font-semibold uppercase tracking-wider text-bark-800">Total</h2>

                <dl class="mt-4 space-y-2.5 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-bark-500">Subtotal</dt>
                        <dd class="text-bark-800">{{ money($order->subtotal) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-bark-500">Delivery</dt>
                        <dd class="text-bark-800">{{ $order->shipping_fee > 0 ? money($order->shipping_fee) : 'Free' }}</dd>
                    </div>
                    <div class="flex items-center justify-between border-t border-bark-200 pt-3">
                        <dt class="font-semibold text-bark-900">Total</dt>
                        <dd class="font-display text-xl text-clay-700">{{ money($order->total) }}</dd>
                    </div>
                </dl>

                @if ($order->customer_note)
                    <div class="mt-5 border-t border-bark-100 pt-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-bark-500">Your note</p>
                        <p class="mt-1.5 text-sm text-bark-600">{{ $order->customer_note }}</p>
                    </div>
                @endif
            </div>
        </aside>
    </div>
</div>

@endsection
