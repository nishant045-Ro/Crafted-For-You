<?php

namespace App\Support;

class CraftMoney
{
    /**
     * Format a value using the store currency symbol.
     */
    public static function format(float|int|string|null $amount, bool $withSymbol = true): string
    {
        $formatted = number_format((float) $amount, 0);

        if (! $withSymbol) {
            return $formatted;
        }

        return config('crafted.currency_symbol').' '.$formatted;
    }
}
