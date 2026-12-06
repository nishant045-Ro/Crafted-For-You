@extends('layouts.app')

@section('title', 'My Orders — '.config('crafted.name'))

@section('content')

<div class="wrap py-10">

    <p class="eyebrow">Your account</p>
    <h1 class="mt-2 font-display text-3xl text-bark-900 sm:text-4xl">My orders</h1>
    <p class="mt-2 text-sm text-bark-600">
        Track where each gift is in our crafting process.
    </p>

    @if ($orders->isEmpty())
        <div class="mt-10">
            <x-empty-state icon="orders" title="No orders yet"
                           message="When you place an order it will appear here, along with live tracking of the crafting status."
                           :action="route('shop.index')" action-label="Start shopping" />
        </div>
    @else
        <div class="mt-10 space-y-4">
            @foreach ($orders as $order)
                <a href="{{ route('orders.show', $order) }}"
                   class="card card-hover block p-5 sm:p-6">

                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="font-display text-lg text-bark-900">{{ $order->order_number }}</p>
                            <p class="mt-0.5 text-xs text-bark-500">
                                Placed {{ $order->placed_at->format('j M Y') }}
                                &middot; {{ $order->item_count }} {{ Str::plural('item', $order->item_count) }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <span class="chip ring-1 ring-inset {{ status_badge_classes($order->status) }}">
                                {{ $order->status_label }}
                            </span>
                            <span class="font-display text-xl text-clay-700">{{ money($order->total) }}</span>
                        </div>
                    </div>

                    {{-- Progress --}}
                    @if ($order->status !== \App\Models\Order::STATUS_CANCELLED)
                        @php $flow = ['pending', 'crafting', 'packed', 'shipped', 'delivered']; @endphp
                        @php $currentIndex = array_search($order->status, $flow, true); @endphp

                        <div class="mt-5 flex items-center gap-1.5">
                            @foreach ($flow as $index => $step)
                                <div class="flex flex-1 flex-col gap-1.5">
                                    <div class="h-1.5 rounded-full {{ $index <= $currentIndex ? 'bg-clay-500' : 'bg-bark-200' }}"></div>
                                    <span class="text-[0.65rem] {{ $index <= $currentIndex ? 'font-medium text-bark-800' : 'text-bark-400' }}">
                                        {{ config('crafted.order_statuses.'.$step) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="mt-4 text-sm text-rose-700">This order was cancelled.</p>
                    @endif

                    {{-- Thumbnails --}}
                    <div class="mt-5 flex flex-wrap items-center gap-2">
                        @foreach ($order->items->take(5) as $item)
                            <span class="h-12 w-12 overflow-hidden rounded-xl bg-parchment">
                                @if ($item->item_image)
                                    <img src="{{ asset($item->item_image) }}" alt="" class="h-full w-full object-cover">
                                @endif
                            </span>
                        @endforeach

                        @if ($order->items->count() > 5)
                            <span class="chip bg-bark-100 text-bark-600">+{{ $order->items->count() - 5 }}</span>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $orders->links() }}
        </div>
    @endif
</div>

@endsection
