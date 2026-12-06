@props(['product'])

<a href="{{ route('shop.show', $product) }}" class="card card-hover group flex flex-col overflow-hidden">
    <div class="relative aspect-square overflow-hidden bg-parchment">
        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" loading="lazy"
             class="h-full w-full object-cover transition duration-500 group-hover:scale-105">

        @if ($product->is_on_sale)
            <span class="absolute left-3 top-3 chip bg-rose-600 text-white shadow-soft">
                -{{ $product->discount_percent }}%
            </span>
        @endif

        @if ($product->is_featured)
            <span class="absolute right-3 top-3 chip bg-clay-600/95 text-cream shadow-soft">
                Featured
            </span>
        @endif

        @unless ($product->is_in_stock)
            <div class="absolute inset-0 grid place-items-center bg-cream/75">
                <span class="chip bg-bark-800 text-cream">Out of stock</span>
            </div>
        @endunless
    </div>

    <div class="flex flex-1 flex-col p-4">
        <p class="text-[0.65rem] font-semibold uppercase tracking-[0.15em] text-bark-500">
            {{ $product->category?->name }}
        </p>

        <h3 class="mt-1.5 line-clamp-2 font-display text-base leading-snug text-bark-900 transition group-hover:text-clay-700">
            {{ $product->name }}
        </h3>

        @if ($product->artisan)
            <p class="mt-1 text-xs text-bark-500">by {{ $product->artisan->shop_name }}</p>
        @endif

        <div class="mt-3 flex items-end justify-between gap-2 pt-1">
            <div>
                <span class="font-display text-lg font-semibold text-clay-700">{{ money($product->current_price) }}</span>
                @if ($product->is_on_sale)
                    <span class="ml-1.5 text-sm text-bark-400 line-through">{{ money($product->price) }}</span>
                @endif
            </div>

            @if ($product->is_in_stock)
                <span class="text-xs text-bark-500">{{ $product->stock_label }}</span>
            @endif
        </div>
    </div>
</a>
