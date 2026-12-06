<?php

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Cart
|--------------------------------------------------------------------------
*/

it('adds a single product to a guest cart', function () {
    $product = makeProduct(['price' => 500, 'stock' => 5]);

    $this->post("/cart/products/{$product->slug}", ['quantity' => 2])
        ->assertRedirect()
        ->assertSessionHas('success');

    $item = CartItem::first();

    expect($item->item_type)->toBe(CartItem::TYPE_PRODUCT)
        ->and($item->product_id)->toBe($product->id)
        ->and($item->quantity)->toBe(2)
        ->and((float) $item->unit_price)->toBe(500.0);
});

it('lets a guest update the quantity of a line item', function () {
    $product = makeProduct(['stock' => 10]);
    $this->post("/cart/products/{$product->slug}", ['quantity' => 1]);

    $item = CartItem::first();

    // A guest must not be blocked by the auth check on the form request.
    $this->patch("/cart/items/{$item->id}", ['quantity' => 4])
        ->assertRedirect()
        ->assertSessionHas('success');

    expect(CartItem::first()->quantity)->toBe(4);
});

it('rejects a quantity of zero or less', function () {
    $product = makeProduct(['stock' => 10]);
    $this->post("/cart/products/{$product->slug}", ['quantity' => 1]);

    $item = CartItem::first();

    $this->patch("/cart/items/{$item->id}", ['quantity' => 0])
        ->assertSessionHasErrors('quantity');
});

it('will not let one session touch another session cart item', function () {
    $product = makeProduct(['stock' => 10]);
    $this->post("/cart/products/{$product->slug}", ['quantity' => 1]);
    $item = CartItem::first();

    $foreignItem = Cart::create(['session_id' => 'another-session'])->items()->create([
        'item_type' => CartItem::TYPE_PRODUCT,
        'product_id' => $product->id,
        'quantity' => 1,
        'unit_price' => 500,
    ]);

    $this->delete("/cart/items/{$foreignItem->id}")->assertNotFound();
    $this->patch("/cart/items/{$foreignItem->id}", ['quantity' => 9])->assertNotFound();

    expect(CartItem::find($item->id))->not->toBeNull();
});

it('removes an item and clears the whole cart', function () {
    $product = makeProduct(['stock' => 10]);
    $this->post("/cart/products/{$product->slug}", ['quantity' => 1]);
    $item = CartItem::first();

    $this->delete("/cart/items/{$item->id}")->assertRedirect();
    expect(CartItem::count())->toBe(0);

    $this->post("/cart/products/{$product->slug}", ['quantity' => 1]);
    $this->delete('/cart')->assertRedirect();
    expect(CartItem::count())->toBe(0);
});

it('applies the free shipping threshold', function () {
    config(['crafted.shipping.flat_fee' => 150, 'crafted.shipping.free_threshold' => 5000]);

    $cart = Cart::create(['session_id' => 'abc']);

    $cheap = $cart->items()->create([
        'item_type' => CartItem::TYPE_PRODUCT,
        'product_id' => makeProduct(['price' => 400])->id,
        'quantity' => 1,
        'unit_price' => 400,
    ]);

    expect($cart->fresh()->shipping_fee)->toBe(150.0)
        ->and($cart->fresh()->total)->toBe(550.0);

    $cart->items()->create([
        'item_type' => CartItem::TYPE_PRODUCT,
        'product_id' => makeProduct(['price' => 3000])->id,
        'quantity' => 2,
        'unit_price' => 3000,
    ]);

    expect($cart->fresh()->shipping_fee)->toBe(0.0)
        ->and((float) $cart->fresh()->total)->toBe(6400.0);
});

it('carries a guest gift box, including its contents, into the user cart on login', function () {
    $customer = makeCustomer();
    $product = makeProduct(['price' => 300, 'stock' => 10]);
    $size = makeBoxSize(['base_price' => 400, 'capacity' => 3]);
    $style = makeBoxStyle();

    // Build a box as a guest.
    $this->post('/gift-box-builder', [
        'box_size_id' => $size->id,
        'box_style_id' => $style->id,
        'quantity' => 1,
        'recipient_name' => 'Kaka',
        'personalization_text' => 'Happy new year, Kaka!',
        'contents' => [$product->id => 2],
    ]);

    expect(CartItem::with('contents')->first()->contents)->toHaveCount(1);

    // Log in: the guest cart should be merged, not discarded.
    $this->post('/login', [
        'email' => $customer->email,
        'password' => 'password',
    ]);

    $merged = CartItem::with('contents')->first();

    expect($merged)->not->toBeNull()
        ->and($merged->recipient_name)->toBe('Kaka')
        ->and($merged->personalization_text)->toBe('Happy new year, Kaka!')
        ->and($merged->contents)->toHaveCount(1)
        ->and($merged->contents->first()->product_id)->toBe($product->id)
        ->and($merged->contents->first()->quantity)->toBe(2);
});

it('does not merge two gift boxes that differ only by their message', function () {
    $customer = makeCustomer();
    $product = makeProduct(['price' => 300, 'stock' => 20]);
    $size = makeBoxSize(['base_price' => 0, 'capacity' => 3]);
    $style = makeBoxStyle();

    foreach (['For Aama', 'For Kaka'] as $message) {
        $this->post('/gift-box-builder', [
            'box_size_id' => $size->id,
            'box_style_id' => $style->id,
            'quantity' => 1,
            'personalization_text' => $message,
            'contents' => [$product->id => 1],
        ]);
    }

    expect(CartItem::count())->toBe(2);

    $this->post('/login', ['email' => $customer->email, 'password' => 'password']);

    // Both boxes must survive the merge as separate lines.
    expect(CartItem::with('contents')->count())->toBe(2)
        ->and(CartItem::with('contents')->get()->every(fn ($i) => $i->contents->count() === 1))->toBeTrue();
});

it('merges matching plain products by adding the quantities', function () {
    $customer = makeCustomer();
    $product = makeProduct(['price' => 300, 'stock' => 20]);

    $this->post("/cart/products/{$product->slug}", ['quantity' => 2]);
    $this->post("/cart/products/{$product->slug}", ['quantity' => 3]);

    // Adding the same product twice keeps a single line with the summed quantity.
    expect(CartItem::count())->toBe(1)
        ->and(CartItem::first()->quantity)->toBe(5);

    $this->post('/login', ['email' => $customer->email, 'password' => 'password']);

    expect(CartItem::count())->toBe(1)
        ->and(CartItem::first()->quantity)->toBe(5)
        ->and(CartItem::first()->cart->user_id)->toBe($customer->id);
});

it('sums quantities when a guest product already sits in the user cart', function () {
    $customer = makeCustomer();
    $product = makeProduct(['price' => 300, 'stock' => 20]);

    $this->actingAs($customer)->post("/cart/products/{$product->slug}", ['quantity' => 2]);
    $this->post("/cart/products/{$product->slug}", ['quantity' => 3]);
    $this->post('/login', ['email' => $customer->email, 'password' => 'password']);

    expect(CartItem::count())->toBe(1)
        ->and(CartItem::first()->quantity)->toBe(5);
});
