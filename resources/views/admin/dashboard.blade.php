@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="eyebrow">Overview</p>
        <h1 class="mt-1 font-display text-3xl text-bark-900">
            Namaste, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}
        </h1>
        <p class="mt-1.5 text-sm text-bark-500">Here is how {{ config('crafted.name') }} is doing right now.</p>
    </div>

    <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="btn btn-primary btn-sm">
        {{ $stats['pending'] }} order{{ $stats['pending'] === 1 ? '' : 's' }} awaiting work
    </a>
</div>

{{-- ------------------------------- STATS ------------------------------- --}}
<div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

    @foreach ([
        ['Revenue (crafting+)', money($stats['revenue']), 'text-clay-700', 'M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z'],
        ['Total orders', number_format($stats['orders']), 'text-bark-900', 'M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12A1.125 1.125 0 0 1 19.75 22.5H4.25a1.125 1.125 0 0 1-1.119-1.993l1.263-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z'],
        ['Gift boxes built', number_format($stats['boxes_built']), 'text-bark-900', 'm21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9'],
        ['Average order', money($stats['avg_order']), 'text-bark-900', 'M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
    ] as $card)
        <div class="card p-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-bark-500">{{ $card[0] }}</p>
                    <p class="mt-2 font-display text-2xl {{ $card[2] }}">{{ $card[1] }}</p>
                </div>
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-clay-50 text-clay-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $card[3] }}" />
                    </svg>
                </span>
            </div>
        </div>
    @endforeach
</div>

<div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ([
        ['Live products', $stats['products'], 'admin.products.index'],
        ['Registered customers', $stats['customers'], null],
        ['Partner artisans', $stats['artisans'], 'admin.artisans.index'],
    ] as $mini)
        <div class="card flex items-center justify-between p-4">
            <p class="text-sm text-bark-600">{{ $mini[0] }}</p>
            <p class="font-display text-xl text-bark-900">
                {{ number_format($mini[1]) }}
                @if ($mini[2])
                    <a href="{{ route($mini[2]) }}" class="ml-1 text-sm font-normal text-clay-600 transition hover:underline">&rarr;</a>
                @endif
            </p>
        </div>
    @endforeach

    <div class="card flex items-center justify-between p-4">
        <p class="text-sm text-bark-600">Pending review</p>
        <p class="font-display text-xl text-clay-700">{{ $stats['pending'] }}</p>
    </div>
</div>

{{-- ------------------------------ PIPELINE ----------------------------- --}}
<div class="mt-8 grid gap-6 lg:grid-cols-[2fr_1fr]">

    {{-- Sales chart --}}
    <div class="card p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-display text-xl text-bark-900">Orders, last 14 days</h2>
            <span class="text-xs text-bark-500">{{ money($last14->sum('total')) }} total</span>
        </div>

        @php
            $max = max(1, (float) $last14->max('total'));
        @endphp

        <div class="mt-6 flex h-48 items-end gap-1.5">
            @foreach ($last14 as $day)
                <div class="group relative flex flex-1 flex-col items-center justify-end" title="{{ $day['date'] }}: {{ money($day['total']) }}">
                    <div class="w-full rounded-t-md bg-clay-500/85 transition group-hover:bg-clay-600"
                         style="height: {{ max(2, round(($day['total'] / $max) * 100)) }}%"></div>
                </div>
            @endforeach
        </div>

        <div class="mt-2 flex justify-between text-[0.7rem] text-bark-400">
            <span>{{ $last14->first()['date'] }}</span>
            <span>{{ $last14->last()['date'] }}</span>
        </div>

        {{-- Status pipeline --}}
        <div class="mt-6 grid grid-cols-2 gap-2 border-t border-bark-100 pt-5 sm:grid-cols-3">
            @foreach ($ordersByStatus as $bucket)
                <a href="{{ route('admin.orders.index', ['status' => $bucket['status']]) }}"
                   class="rounded-2xl border border-bark-100 px-3.5 py-2.5 transition hover:border-clay-400 hover:bg-clay-50">
                    <p class="text-[0.7rem] uppercase tracking-wider text-bark-500">{{ $bucket['label'] }}</p>
                    <p class="mt-0.5 font-display text-lg text-bark-900">{{ $bucket['count'] }}</p>
                </a>
            @endforeach
        </div>
    </div>

    {{-- Low stock --}}
    <div class="card p-6">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-display text-xl text-bark-900">Running low</h2>
            <a href="{{ route('admin.products.index', ['status' => 'low']) }}" class="text-xs font-medium text-clay-700 hover:underline">All</a>
        </div>

        @if ($lowStock->isEmpty())
            <p class="mt-6 text-sm text-bark-500">Every product is comfortably stocked.</p>
        @else
            <ul class="mt-5 space-y-3">
                @foreach ($lowStock as $product)
                    <li class="flex items-center gap-3">
                        <span class="h-11 w-11 shrink-0 overflow-hidden rounded-xl bg-parchment">
                            @if ($product->image)
                                <img src="{{ asset($product->image) }}" alt="" class="h-full w-full object-cover">
                            @endif
                        </span>
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('admin.products.edit', $product) }}" class="block truncate text-sm text-bark-800 transition hover:text-clay-700">
                                {{ $product->name }}
                            </a>
                            <p class="text-xs text-bark-500">{{ $product->category?->name ?? 'Uncategorised' }}</p>
                        </div>
                        <span class="chip shrink-0 {{ $product->stock === 0 ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ $product->stock }} left
                        </span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-2">

    {{-- Recent orders --}}
    <div class="card overflow-hidden">
        <div class="flex items-center justify-between gap-3 border-b border-bark-100 px-6 py-5">
            <h2 class="font-display text-xl text-bark-900">Recent orders</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-medium text-clay-700 hover:underline">See all</a>
        </div>

        @if ($recentOrders->isEmpty())
            <p class="px-6 py-8 text-sm text-bark-500">No orders yet.</p>
        @else
            <ul class="divide-y divide-bark-100">
                @foreach ($recentOrders as $order)
                    <li>
                        <a href="{{ route('admin.orders.show', $order) }}" class="flex items-center gap-3 px-6 py-3.5 transition hover:bg-parchment/50">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-bark-900">{{ $order->order_number }}</p>
                                <p class="truncate text-xs text-bark-500">
                                    {{ $order->user?->name ?? 'Guest' }}
                                    &middot; {{ $order->placed_at->diffForHumans() }}
                                </p>
                            </div>
                            <span class="chip shrink-0 ring-1 ring-inset {{ status_badge_classes($order->status) }}">
                                {{ $order->status_label }}
                            </span>
                            <p class="w-24 shrink-0 text-right text-sm font-semibold text-bark-800">{{ money($order->total) }}</p>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    {{-- Top products --}}
    <div class="card overflow-hidden">
        <div class="border-b border-bark-100 px-6 py-5">
            <h2 class="font-display text-xl text-bark-900">Best sellers</h2>
        </div>

        @if ($topProducts->isEmpty())
            <p class="px-6 py-8 text-sm text-bark-500">Nothing sold yet.</p>
        @else
            <ul class="divide-y divide-bark-100">
                @foreach ($topProducts as $product)
                    <li class="flex items-center gap-4 px-6 py-3.5">
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-bark-100 text-xs font-bold text-bark-600">
                            {{ $loop->iteration }}
                        </span>
                        <p class="min-w-0 flex-1 truncate text-sm text-bark-800">{{ $product->item_name }}</p>
                        <p class="shrink-0 text-xs text-bark-500">{{ $product->units }} units</p>
                        <p class="w-24 shrink-0 text-right text-sm font-semibold text-clay-700">{{ money($product->revenue) }}</p>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>

@endsection
