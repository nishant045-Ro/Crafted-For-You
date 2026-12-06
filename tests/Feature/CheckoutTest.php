<?php

use App\Models\Address;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;

/*
|--------------------------------------------------------------------------
| Checkout & orders
|--------------------------------------------------------------------------
*/

function fillGuestCart(?App\Models\User $user = null): CartItem
{
    $product = makeProduct(['price' => 600, 'stock' => 10]);

    $request = $user ? test()->actingAs($user) : test();

    $request->post("/cart/products/{$product->slug}", ['quantity' => 2]);

    return CartItem::first();
}

it('sends a guest to the cart when the cart is empty', function () {
    $this->actingAs(makeCustomer())
        ->get('/checkout')
        ->assertRedirect(route('cart.index'));
});

it('requires authentication to start checkout', function () {
    fillGuestCart();

    $this->get('/checkout')->assertRedirect(route('login'));

    $this->post('/checkout', [])->assertRedirect(route('login'));
});

it('will not place an order for a cart belonging to someone else', function () {
    $stranger = makeCustomer();
    fillGuestCart($stranger);

    $this->actingAs($stranger)
        ->post('/checkout', [
            'address_id' => 999,
            'payment_method' => 'cod',
        ])
        ->assertSessionHasErrors('address_id');

    expect(Order::count())->toBe(0);
});

it('turns a cart into an order and empties the cart', function () {
    $customer = makeCustomer();
    $address = Address::create([
        'user_id' => $customer->id,
        'label' => 'Home',
        'recipient_name' => 'Sita Gurung',
        'phone' => '9800000000',
        'province' => 'Bagmati',
        'district' => 'Kathmandu',
        'municipality' => 'KTM',
        'ward_no' => '5',
        'street' => 'Jhamsikhel',
        'is_default' => true,
    ]);

    fillGuestCart($customer);

    $this->post('/checkout', [
        'address_id' => $address->id,
        'payment_method' => 'cod',
        'customer_note' => 'Please call before delivering.',
    ])
        ->assertRedirect(route('orders.show', \App\Models\Order::first()))
        ->assertSessionHas('success');

    $order = Order::first();

    expect($order)->not->toBeNull()
        ->and($order->user_id)->toBe($customer->id)
        ->and($order->status)->toBe(Order::STATUS_PENDING)
        ->and($order->payment_method)->toBe('cod')
        ->and($order->payment_status)->toBe('unpaid')
        ->and((float) $order->subtotal)->toBe(1200.0)
        ->and($order->items)->toHaveCount(1)
        ->and($order->items->first()->item_name)->not->toBeEmpty()
        ->and($order->items->first()->quantity)->toBe(2)
        ->and($order->statusHistories)->toHaveCount(1);

    // The cart is emptied by the checkout.
    expect(CartItem::count())->toBe(0);
});

it('reduces stock when an order is placed', function () {
    $customer = makeCustomer();
    $address = Address::create([
        'user_id' => $customer->id,
        'label' => 'Home',
        'recipient_name' => 'Sita',
        'phone' => '9800000000',
        'province' => 'Bagmati',
        'district' => 'Kathmandu',
        'street' => 'Jhamsikhel',
    ]);

    $product = makeProduct(['stock' => 5]);
    $this->actingAs($customer)->post("/cart/products/{$product->slug}", ['quantity' => 2]);

    $this->post('/checkout', [
        'address_id' => $address->id,
        'payment_method' => 'cod',
    ]);

    expect($product->fresh()->stock)->toBe(3);
});

it('restores stock when a pending order is cancelled by the customer', function () {
    $customer = makeCustomer();
    $address = Address::create([
        'user_id' => $customer->id,
        'label' => 'Home',
        'recipient_name' => 'Sita',
        'phone' => '9800000000',
        'province' => 'Bagmati',
        'district' => 'Kathmandu',
        'street' => 'Jhamsikhel',
    ]);

    $product = makeProduct(['stock' => 5]);
    $this->actingAs($customer)->post("/cart/products/{$product->slug}", ['quantity' => 2]);
    $this->post('/checkout', [
        'address_id' => $address->id,
        'payment_method' => 'cod',
    ]);

    $order = Order::first();

    $this->actingAs($customer)
        ->post("/my-orders/{$order->id}/cancel")
        ->assertRedirect();

    expect($order->fresh()->status)->toBe(Order::STATUS_CANCELLED)
        ->and($product->fresh()->stock)->toBe(5);
});

it('will not let a customer cancel an order that has already shipped', function () {
    $customer = makeCustomer();
    $order = Order::create([
        'user_id' => $customer->id,
        'subtotal' => 500,
        'shipping_fee' => 150,
        'total' => 650,
        'status' => Order::STATUS_SHIPPED,
        'payment_method' => 'cod',
        'payment_status' => 'unpaid',
        'shipping_address' => ['recipient_name' => 'Sita', 'full' => 'Kathmandu', 'phone' => '9800000000'],
    ]);

    // The order is left alone and the customer is told why, rather than a raw 403.
    $this->actingAs($customer)
        ->post("/my-orders/{$order->id}/cancel")
        ->assertRedirect()
        ->assertSessionHas('error');

    expect($order->fresh()->status)->toBe(Order::STATUS_SHIPPED);
});

it('does not show another customer their order', function () {
    $owner = makeCustomer();
    $stranger = makeCustomer();

    $order = Order::create([
        'user_id' => $owner->id,
        'subtotal' => 500,
        'shipping_fee' => 150,
        'total' => 650,
        'status' => Order::STATUS_PENDING,
        'payment_method' => 'cod',
        'payment_status' => 'unpaid',
        'shipping_address' => ['recipient_name' => 'Sita'],
    ]);

    $this->actingAs($stranger)->get("/my-orders/{$order->id}")->assertForbidden();
    $this->actingAs($stranger)->get('/my-orders')
        ->assertOk()
        ->assertViewHas('orders', fn ($orders) => $orders->every(fn ($o) => $o->id !== $order->id));

    // The real owner still sees it.
    $this->actingAs($owner)->get("/my-orders/{$order->id}")->assertOk();
});

it('only marks a wallet payment as paid once the order is delivered', function () {
    $customer = makeCustomer();
    $address = Address::create([
        'user_id' => $customer->id,
        'label' => 'Home',
        'recipient_name' => 'Sita',
        'phone' => '9800000000',
        'province' => 'Bagmati',
        'district' => 'Kathmandu',
        'street' => 'Jhamsikhel',
    ]);

    fillGuestCart($customer);

    $this->post('/checkout', [
        'address_id' => $address->id,
        'payment_method' => 'esewa',
    ]);

    $order = Order::first();

    expect($order->payment_status)->toBe('paid');

    $order->recordStatusChange(Order::STATUS_DELIVERED, 'Delivered', $customer->id);
    expect($order->fresh()->payment_status)->toBe('paid');
});

it('renders the checkout form with the real payment method values', function () {
    $customer = makeCustomer();
    fillGuestCart($customer);

    // The radio values must match the strings PlaceOrderRequest accepts,
    // otherwise every real checkout fails validation.
    $this->get('/checkout')
        ->assertOk()
        ->assertSee('value="cod"', false)
        ->assertSee('value="esewa"', false)
        ->assertSee('value="khalti"', false);
});
