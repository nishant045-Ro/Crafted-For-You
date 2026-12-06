<?php

namespace App\Http\Controllers;

use App\Http\Requests\PlaceOrderRequest;
use App\Models\Address;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function create()
    {
        $cart = Cart::current()->load([
            'items.product',
            'items.boxSize',
            'items.boxStyle',
            'items.personalizationOption',
            'items.contents.product',
        ]);

        if ($cart->is_empty) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('checkout.index', [
            'cart' => $cart,
            'addresses' => auth()->user()->addresses()->get(),
        ]);
    }

    public function store(PlaceOrderRequest $request): RedirectResponse
    {
        $cart = Cart::current()->load([
            'items.product',
            'items.boxSize',
            'items.boxStyle',
            'items.personalizationOption',
            'items.contents.product',
        ]);

        if ($cart->is_empty) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $address = Address::where('user_id', $request->user()->id)
            ->findOrFail($request->input('address_id'));

        $stockProblems = $this->stockProblems($cart);

        if ($stockProblems !== []) {
            return back()->withInput()->with('error', implode(' ', $stockProblems));
        }

        $order = DB::transaction(function () use ($cart, $address, $request) {
            $subtotal = (float) $cart->subtotal;
            $shippingFee = (float) $cart->shipping_fee;

            $order = Order::create([
                'user_id' => $request->user()->id,
                'subtotal' => $subtotal,
                'discount' => 0,
                'shipping_fee' => $shippingFee,
                'total' => $subtotal + $shippingFee,
                'status' => Order::STATUS_PENDING,
                'payment_method' => $request->input('payment_method'),
                'payment_status' => $request->input('payment_method') === 'cod' ? 'unpaid' : 'paid',
                'transaction_id' => $request->input('payment_method') === 'cod'
                    ? null
                    : strtoupper($request->input('payment_method')).'-'.strtoupper(bin2hex(random_bytes(4))),
                'shipping_address' => $address->toSnapshot(),
                'customer_note' => $request->input('customer_note'),
            ]);

            foreach ($cart->items as $item) {
                if ($item->isProduct()) {
                    $product = $item->product;
                    $product->decrement('stock', $item->quantity);

                    $order->items()->create([
                        'item_type' => CartItem::TYPE_PRODUCT,
                        'product_id' => $product->id,
                        'item_name' => $product->name,
                        'item_image' => $product->image,
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                        'line_total' => $item->line_total,
                        'configuration' => null,
                    ]);

                    continue;
                }

                $order->items()->create([
                    'item_type' => CartItem::TYPE_GIFT_BOX,
                    'product_id' => null,
                    'item_name' => $item->display_name,
                    'item_image' => $item->boxStyle?->image,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'line_total' => $item->line_total,
                    'configuration' => $item->configuration,
                ]);

                foreach ($item->contents as $content) {
                    $content->product?->decrement('stock', $content->quantity);
                }
            }

            $order->recordStatusChange(Order::STATUS_PENDING, 'Order received. We will start crafting it shortly.', $request->user()->id);

            $cart->items()->delete();

            return $order;
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Order placed! Your gift is now in the queue to be crafted.');
    }

    /**
     * @return array<int, string>
     */
    private function stockProblems(Cart $cart): array
    {
        $problems = [];

        foreach ($cart->items as $item) {
            if ($item->isProduct()) {
                $product = $item->product;

                if (! $product || ! $product->is_active) {
                    $problems[] = 'One of the items in your cart is no longer available.';

                    continue;
                }

                if ($item->quantity > $product->stock) {
                    $problems[] = "Only {$product->stock} of {$product->name} left in stock.";
                }

                continue;
            }

            foreach ($item->contents as $content) {
                $product = $content->product;

                if (! $product) {
                    continue;
                }

                if ($content->quantity > $product->stock) {
                    $problems[] = "Only {$product->stock} of {$product->name} left, which is not enough for your gift box.";
                }
            }
        }

        return $problems;
    }
}
