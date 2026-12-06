@extends('layouts.admin')

@section('title', 'Orders')

@section('content')

<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="eyebrow">Sales</p>
        <h1 class="mt-1 font-display text-3xl text-bark-900">Orders</h1>
        <p class="mt-1.5 text-sm text-bark-500">{{ $orders->total() }} orders</p>
    </div>
</div>

{{-- --------------------------- STATUS TABS --------------------------- --}}
<div class="mt-6 flex flex-wrap gap-2">
    <a href="{{ route('admin.orders.index') }}"
       class="chip {{ ! $activeStatus ? 'bg-clay-600 text-cream' : 'bg-white text-bark-600 ring-1 ring-inset ring-bark-200 hover:ring-bark-300' }}">
        All
    </a>

    @foreach (config('crafted.order_statuses') as $status => $label)
        <a href="{{ route('admin.orders.index', ['status' => $status]) }}"
           class="chip {{ $activeStatus === $status
                ? 'bg-clay-600 text-cream'
                : 'bg-white text-bark-600 ring-1 ring-inset ring-bark-200 hover:ring-bark-300' }}">
            {{ $label }}
            <span class="opacity-70">{{ $counts[$status] ?? 0 }}</span>
        </a>
    @endforeach
</div>

<form method="GET" class="card mt-4 flex flex-wrap gap-3 p-4">
    @if ($activeStatus)
        <input type="hidden" name="status" value="{{ $activeStatus }}">
    @endif

    <div class="flex-1">
        <label for="q" class="sr-only">Search</label>
        <input type="search" name="q" id="q" value="{{ request('q') }}"
               placeholder="Search order number, customer name or email…" class="input">
    </div>

    <button class="btn btn-secondary btn-sm">Search</button>

    @if (request()->hasAny(['q', 'status']))
        <a href="{{ route('admin.orders.index') }}" class="btn btn-ghost btn-sm">Reset</a>
    @endif
</form>

{{-- ------------------------------- TABLE ------------------------------- --}}
<div class="card mt-4 overflow-hidden">
    @if ($orders->isEmpty())
        <p class="px-6 py-16 text-center text-sm text-bark-500">No orders found.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full min-w-[52rem] text-left text-sm">
                <thead class="border-b border-bark-200 bg-parchment/40 text-xs uppercase tracking-wider text-bark-500">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Order</th>
                        <th class="px-5 py-3.5 font-semibold">Customer</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Items</th>
                        <th class="px-5 py-3.5 font-semibold">Payment</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Total</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Placed</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-bark-100">
                    @foreach ($orders as $order)
                        <tr class="transition hover:bg-parchment/30">
                            <td class="px-5 py-3.5">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="font-mono text-xs font-medium text-bark-900 transition hover:text-clay-700">
                                    {{ $order->order_number }}
                                </a>
                            </td>

                            <td class="px-5 py-3.5">
                                <p class="text-bark-800">{{ $order->user?->name ?? 'Guest customer' }}</p>
                                <p class="text-xs text-bark-500">{{ $order->user?->email ?? $order->shipping_address['phone'] ?? '—' }}</p>
                            </td>

                            <td class="px-5 py-3.5 text-right text-bark-700">{{ $order->items_count }}</td>

                            <td class="px-5 py-3.5">
                                <p class="uppercase text-bark-700">{{ $order->payment_method }}</p>
                                <p class="text-xs {{ $order->payment_status === 'paid' ? 'text-leaf-700' : 'text-bark-500' }}">
                                    {{ str_replace('_', ' ', $order->payment_status) }}
                                </p>
                            </td>

                            <td class="px-5 py-3.5 text-right font-semibold text-bark-900">{{ money($order->total) }}</td>

                            <td class="px-5 py-3.5">
                                <span class="chip ring-1 ring-inset {{ status_badge_classes($order->status) }}">
                                    {{ $order->status_label }}
                                </span>
                            </td>

                            <td class="px-5 py-3.5 text-right text-xs text-bark-500">
                                {{ $order->placed_at->format('j M Y') }}<br>
                                <span class="text-bark-400">{{ $order->placed_at->diffForHumans(short: true) }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@if ($orders->hasPages())
    <div class="mt-6">{{ $orders->links() }}</div>
@endif

@endsection
