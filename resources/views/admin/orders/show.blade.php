@extends('layouts.admin')

@section('title', 'Order '.$order->order_number)

@section('content')

<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-1.5 text-sm text-bark-600 transition hover:text-clay-700">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            All orders
        </a>
        <h1 class="mt-2 font-display text-3xl text-bark-900">{{ $order->order_number }}</h1>
        <p class="mt-1.5 text-sm text-bark-500">
            {{ $order->user?->name ?? 'Guest customer' }} &middot; placed {{ $order->placed_at->format('j M Y, g:i a') }}
        </p>
    </div>

    <span class="chip ring-1 ring-inset {{ status_badge_classes($order->status) }}">{{ $order->status_label }}</span>
</div>

<div class="mt-8 grid gap-6 lg:grid-cols-[1fr_20rem]">

    {{-- ------------------------------- LEFT ------------------------------- --}}
    <div class="space-y-6">

        <section class="card overflow-hidden">
            <div class="border-b border-bark-100 bg-parchment/50 px-6 py-5">
                <h2 class="font-display text-xl text-bark-900">Items ({{ $order->items->count() }})</h2>
            </div>

            <div class="divide-y divide-bark-100">
                @foreach ($order->items as $item)
                    <div class="p-6">
                        <div class="flex gap-4">
                            <span class="h-16 w-16 shrink-0 overflow-hidden rounded-2xl bg-parchment">
                                @if ($item->item_image)
                                    <img src="{{ asset($item->item_image) }}" alt="" class="h-full w-full object-cover">
                                @endif
                            </span>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="font-display text-base text-bark-900">{{ $item->item_name }}</p>
                                        <p class="mt-0.5 text-xs text-bark-500">
                                            {{ $item->quantity }} &times; {{ money($item->unit_price) }}
                                            @if ($item->product?->sku)
                                                &middot; <span class="font-mono">{{ $item->product->sku }}</span>
                                            @endif
                                        </p>
                                    </div>
                                    <p class="font-semibold text-clay-700">{{ money($item->line_total) }}</p>
                                </div>

                                @if ($item->isGiftBox() && $item->configuration)
                                    @php $config = $item->configuration; @endphp

                                    <div class="mt-3 rounded-2xl bg-clay-50 p-4 text-xs">
                                        <p class="font-semibold uppercase tracking-wider text-clay-700">Gift box specification</p>

                                        <dl class="mt-2.5 grid gap-x-6 gap-y-1.5 sm:grid-cols-2">
                                            @foreach (['box_size' => 'Size', 'box_style' => 'Style', 'recipient_name' => 'Recipient', 'personalization' => 'Personalization'] as $key => $label)
                                                @if (! empty($config[$key]))
                                                    <div class="flex gap-1.5">
                                                        <dt class="text-bark-500">{{ $label }}:</dt>
                                                        <dd class="font-medium text-bark-800">{{ $config[$key] }}</dd>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </dl>

                                        @if (! empty($config['personalization_text']))
                                            <p class="mt-2.5 border-l-2 border-clay-400 pl-3 font-display italic text-bark-700">
                                                &ldquo;{{ $config['personalization_text'] }}&rdquo;
                                            </p>
                                        @endif

                                        @if (! empty($config['gift_message']))
                                            <p class="mt-2 text-bark-600">Note: {{ $config['gift_message'] }}</p>
                                        @endif

                                        @if (! empty($config['contents']))
                                            <ul class="mt-3 space-y-1 border-t border-clay-200 pt-2.5">
                                                @foreach ($config['contents'] as $content)
                                                    <li class="flex justify-between gap-3 text-bark-600">
                                                        <span class="truncate">{{ $content['quantity'] }} &times; {{ $content['name'] }}</span>
                                                        <span class="shrink-0">{{ money($content['unit_price'] * $content['quantity']) }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="card p-6">
            <h2 class="font-display text-xl text-bark-900">Status history</h2>

            <ul class="mt-5 space-y-4">
                @foreach ($order->statusHistories as $history)
                    <li class="flex gap-3.5">
                        <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-clay-500"></span>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-bark-900">
                                {{ $history->from_status ? $history->from_status.' → ' : '' }}{{ $history->to_status_label }}
                            </p>
                            <p class="text-xs text-bark-500">
                                {{ $history->created_at->format('j M Y, g:i a') }}
                                @if ($history->changedBy) &middot; by {{ $history->changedBy->name }} @endif
                            </p>
                            @if ($history->note)
                                <p class="mt-1 text-sm text-bark-600">{{ $history->note }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>

    {{-- ------------------------------- RIGHT ------------------------------ --}}
    <div class="space-y-6">

        {{-- Status update --}}
        <section class="card p-6">
            <h2 class="font-display text-lg text-bark-900">Update status</h2>

            <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="mt-4 space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="status" class="label">New status</label>
                    <select name="status" id="status" required class="input @error('status') input-error @enderror">
                        @foreach ($order->allowedTransitions() as $next)
                            <option value="{{ $next }}">{{ config('crafted.order_statuses.'.$next) }}</option>
                        @endforeach
                    </select>
                    @if (empty($order->allowedTransitions()))
                        <p class="hint">This order has reached a final state.</p>
                    @endif
                    @error('status') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="note" class="label">Note</label>
                    <textarea name="note" id="note" rows="2" maxlength="500"
                              placeholder="Visible to the customer in their order timeline"
                              class="input @error('note') input-error @enderror">{{ old('note') }}</textarea>
                    @error('note') <p class="error">{{ $message }}</p> @enderror
                </div>

                <button class="btn btn-primary w-full" @disabled(empty($order->allowedTransitions()))>
                    Update status
                </button>
            </form>
        </section>

        {{-- Customer --}}
        <section class="card p-6">
            <h2 class="font-display text-lg text-bark-900">Customer</h2>

            <dl class="mt-4 space-y-2.5 text-sm">
                <div class="flex justify-between gap-3">
                    <dt class="text-bark-500">Name</dt>
                    <dd class="text-right font-medium text-bark-900">{{ $order->user?->name ?? 'Guest' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-bark-500">Email</dt>
                    <dd class="truncate text-right text-bark-800">{{ $order->user?->email ?? '—' }}</dd>
                </div>
                @if ($order->user?->phone)
                    <div class="flex justify-between gap-3">
                        <dt class="text-bark-500">Phone</dt>
                        <dd class="text-right text-bark-800">{{ $order->user->phone }}</dd>
                    </div>
                @endif
            </dl>
        </section>

        {{-- Delivery --}}
        <section class="card p-6">
            <h2 class="font-display text-lg text-bark-900">Delivery address</h2>

            <address class="mt-4 not-italic text-sm leading-relaxed text-bark-600">
                <p class="font-semibold text-bark-900">{{ $order->shipping_address['recipient_name'] ?? '' }}</p>
                <p class="mt-1">{{ $order->shipping_address['full'] ?? '' }}</p>
                <p class="mt-1">{{ $order->shipping_address['phone'] ?? '' }}</p>
            </address>
        </section>

        {{-- Payment & totals --}}
        <section class="card p-6">
            <h2 class="font-display text-lg text-bark-900">Payment</h2>

            <dl class="mt-4 space-y-2.5 text-sm">
                <div class="flex justify-between">
                    <dt class="text-bark-500">Method</dt>
                    <dd class="font-medium uppercase text-bark-900">{{ $order->payment_method }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-bark-500">Status</dt>
                    <dd class="font-medium capitalize {{ $order->payment_status === 'paid' ? 'text-leaf-700' : 'text-amber-700' }}">
                        {{ str_replace('_', ' ', $order->payment_status) }}
                    </dd>
                </div>
                @if ($order->transaction_id)
                    <div class="flex justify-between gap-3">
                        <dt class="shrink-0 text-bark-500">Transaction</dt>
                        <dd class="truncate font-mono text-xs text-bark-700">{{ $order->transaction_id }}</dd>
                    </div>
                @endif
            </dl>

            <dl class="mt-5 space-y-2.5 border-t border-bark-100 pt-4 text-sm">
                <div class="flex justify-between">
                    <dt class="text-bark-500">Subtotal</dt>
                    <dd class="text-bark-800">{{ money($order->subtotal) }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-bark-500">Delivery</dt>
                    <dd class="text-bark-800">{{ $order->shipping_fee > 0 ? money($order->shipping_fee) : 'Free' }}</dd>
                </div>
                <div class="flex justify-between border-t border-bark-200 pt-2.5">
                    <dt class="font-semibold text-bark-900">Total</dt>
                    <dd class="font-display text-xl text-clay-700">{{ money($order->total) }}</dd>
                </div>
            </dl>

            @if ($order->customer_note)
                <div class="mt-5 border-t border-bark-100 pt-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-bark-500">Customer note</p>
                    <p class="mt-1.5 text-sm text-bark-600">{{ $order->customer_note }}</p>
                </div>
            @endif
        </section>
    </div>
</div>

@endsection
