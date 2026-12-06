<?php

use App\Models\Cart;
use App\Support\CraftMoney;

if (! function_exists('money')) {
    /**
     * Format a number as store currency, e.g. money(1500) => "Rs 1,500".
     */
    function money(float|int|string|null $amount, bool $withSymbol = true): string
    {
        return CraftMoney::format($amount, $withSymbol);
    }
}

if (! function_exists('status_badge_classes')) {
    /**
     * Tailwind classes for an order status badge.
     */
    function status_badge_classes(?string $status): string
    {
        $color = config('crafted.status_colors.'.$status, 'gray');

        return match ($color) {
            'amber' => 'bg-amber-100 text-amber-800 ring-amber-200',
            'orange' => 'bg-orange-100 text-orange-800 ring-orange-200',
            'sky' => 'bg-sky-100 text-sky-800 ring-sky-200',
            'indigo' => 'bg-indigo-100 text-indigo-800 ring-indigo-200',
            'emerald' => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
            'rose' => 'bg-rose-100 text-rose-800 ring-rose-200',
            default => 'bg-stone-100 text-stone-700 ring-stone-200',
        };
    }
}

if (! function_exists('current_cart')) {
    /**
     * The active cart for the current visitor, or null when there is none.
     */
    function current_cart(): ?Cart
    {
        return Cart::current();
    }
}
