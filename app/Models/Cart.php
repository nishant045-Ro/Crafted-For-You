<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
        'session_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Session key that remembers which guest cart belongs to this visitor.
     *
     * Session data survives the id regeneration Laravel performs on login, so
     * this is what lets the guest cart still be found and merged afterwards.
     */
    public const GUEST_CART_SESSION_KEY = 'guest_cart_id';

    /**
     * Resolve the active cart for the current visitor, creating it on demand.
     */
    public static function current(): self
    {
        if (Auth::check()) {
            return static::firstOrCreate(['user_id' => Auth::id()]);
        }

        if (! Session::isStarted()) {
            Session::start();
        }

        // A cart id remembered from an earlier request wins, because the session
        // id can be regenerated between visits.
        $rememberedId = Session::get(self::GUEST_CART_SESSION_KEY);

        if ($rememberedId) {
            $cart = static::whereNull('user_id')->find($rememberedId);

            if ($cart) {
                return $cart;
            }
        }

        $cart = static::firstOrCreate(['session_id' => Session::getId()]);

        Session::put(self::GUEST_CART_SESSION_KEY, $cart->id);

        return $cart;
    }

    public function getItemsCountAttribute(): int
    {
        return (int) $this->items->sum('quantity');
    }

    public function getSubtotalAttribute(): float
    {
        return (float) $this->items->sum(fn (CartItem $item) => $item->line_total);
    }

    public function getShippingFeeAttribute(): float
    {
        $subtotal = $this->subtotal;

        if ($subtotal <= 0) {
            return 0.0;
        }

        return $subtotal >= config('crafted.shipping.free_threshold')
            ? 0.0
            : (float) config('crafted.shipping.flat_fee');
    }

    public function getTotalAttribute(): float
    {
        return $this->subtotal + $this->shipping_fee;
    }

    public function getIsEmptyAttribute(): bool
    {
        return $this->items->isEmpty();
    }

    /**
     * Fold a guest cart into the signed-in user's cart.
     *
     * Lines are matched on their full identity (product or box configuration plus
     * personalization text) so that two distinct gift boxes are never collapsed
     * into one. Box contents are copied as well, otherwise a guest-built gift box
     * would arrive empty after login.
     */
    public function mergeFrom(?self $guestCart): void
    {
        if (! $guestCart || $guestCart->is_empty) {
            return;
        }

        foreach ($guestCart->items as $guestItem) {
            $identity = [
                'item_type' => $guestItem->item_type,
                'product_id' => $guestItem->product_id,
                'box_size_id' => $guestItem->box_size_id,
                'box_style_id' => $guestItem->box_style_id,
                'personalization_option_id' => $guestItem->personalization_option_id,
                'recipient_name' => $guestItem->recipient_name,
                'personalization_text' => $guestItem->personalization_text,
                'gift_message' => $guestItem->gift_message,
                'notes' => $guestItem->notes,
            ];

            $existing = $this->items()->where($identity)->first();

            if ($existing) {
                $existing->update(['quantity' => $existing->quantity + $guestItem->quantity]);
                $target = $existing;
            } else {
                $target = $this->items()->create($identity + [
                    'quantity' => $guestItem->quantity,
                    'unit_price' => $guestItem->unit_price,
                ]);
            }

            foreach ($guestItem->contents as $content) {
                $target->contents()->create([
                    'product_id' => $content->product_id,
                    'quantity' => $content->quantity,
                    'unit_price' => $content->unit_price,
                ]);
            }
        }

        $guestCart->delete();
    }
}
