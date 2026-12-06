<?php

namespace App\Listeners;

use App\Models\Cart;
use Illuminate\Auth\Events\Login;

class MergeGuestCart
{
    public function handle(Login $event): void
    {
        $request = request();

        if (! $request->hasSession()) {
            return;
        }

        $session = $request->session();

        // Prefer the id we remembered for this visitor. The session id itself is
        // regenerated on login, so looking it up would miss the guest cart.
        $guestCart = null;

        if ($rememberedId = $session->get(Cart::GUEST_CART_SESSION_KEY)) {
            $guestCart = Cart::find($rememberedId);
        }

        $guestCart ??= Cart::where('session_id', $session->getId())->first();

        if (! $guestCart || $guestCart->is_empty) {
            return;
        }

        Cart::firstOrCreate(['user_id' => $event->user->id])->mergeFrom($guestCart);

        $session->forget(Cart::GUEST_CART_SESSION_KEY);
    }
}
