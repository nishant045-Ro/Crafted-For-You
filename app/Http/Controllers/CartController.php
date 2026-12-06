<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::current()->load([
            'items.product',
            'items.boxSize',
            'items.boxStyle',
            'items.personalizationOption',
            'items.contents.product',
        ]);

        return view('cart.index', ['cart' => $cart]);
    }

    public function store(AddToCartRequest $request, Product $product)
    {
        abort_unless($product->is_active, 404);

        if ($product->stock < 1) {
            return back()->with('error', 'Sorry, '.$product->name.' just went out of stock.');
        }

        $quantity = min((int) $request->input('quantity'), $product->stock);
        $cart = Cart::current();

        $existing = $cart->items()
            ->where('item_type', CartItem::TYPE_PRODUCT)
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->update([
                'quantity' => min($existing->quantity + $quantity, $product->stock),
                'unit_price' => $product->current_price,
            ]);
        } else {
            $cart->items()->create([
                'item_type' => CartItem::TYPE_PRODUCT,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $product->current_price,
            ]);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', $product->name.' has been added to your cart.');
    }

    public function update(UpdateCartItemRequest $request, CartItem $item)
    {
        $cart = Cart::current();

        abort_unless($item->cart_id === $cart->id, 404);

        $quantity = (int) $request->input('quantity');

        if ($item->isProduct() && $item->product && $quantity > $item->product->stock) {
            return back()->with('error', 'Only '.$item->product->stock.' of '.$item->product->name.' left in stock.');
        }

        $item->update(['quantity' => $quantity]);

        return back()->with('success', 'Cart updated.');
    }

    public function destroy(CartItem $item)
    {
        $cart = Cart::current();

        abort_unless($item->cart_id === $cart->id, 404);

        $name = $item->display_name;
        $item->delete();

        return back()->with('success', $name.' was removed from your cart.');
    }

    public function clear()
    {
        $cart = Cart::current();
        $cart->items()->delete();

        return back()->with('success', 'Your cart is now empty.');
    }
}
