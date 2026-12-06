<?php

use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Admin area
|--------------------------------------------------------------------------
*/

it('keeps non admins out of the admin area', function () {
    $this->get('/admin')->assertRedirect(route('login'));

    $this->actingAs(makeCustomer())
        ->get('/admin')
        ->assertForbidden();

    $this->actingAs(makeAdmin())
        ->get('/admin')
        ->assertOk();
});

it('renders every admin index page for an admin', function () {
    $admin = makeAdmin();

    foreach ([
        '/admin/products',
        '/admin/categories',
        '/admin/box-sizes',
        '/admin/box-styles',
        '/admin/personalizations',
        '/admin/artisans',
        '/admin/orders',
    ] as $url) {
        $this->actingAs($admin)->get($url)->assertOk();
    }
});

it('renders every admin create and edit form', function () {
    $admin = makeAdmin();
    $size = makeBoxSize();
    $style = makeBoxStyle();
    $option = makePersonalization();
    $category = makeCategory();
    $artisan = \App\Models\Artisan::create([
        'name' => 'Sita Gurung',
        'shop_name' => 'Sita Wool Shop',
        'bio' => 'A weaver from Bhaktapur.',
        'location' => 'Bhaktapur',
        'years_experience' => 12,
    ]);
    $product = makeProduct();

    $this->actingAs($admin)->get('/admin/products/create')->assertOk();
    $this->actingAs($admin)->get("/admin/products/{$product->slug}/edit")->assertOk();
    $this->actingAs($admin)->get('/admin/categories/create')->assertOk();
    $this->actingAs($admin)->get("/admin/categories/{$category->id}/edit")->assertOk();
    $this->actingAs($admin)->get('/admin/box-sizes/create')->assertOk();
    $this->actingAs($admin)->get("/admin/box-sizes/{$size->id}/edit")->assertOk();
    $this->actingAs($admin)->get('/admin/box-styles/create')->assertOk();
    $this->actingAs($admin)->get("/admin/box-styles/{$style->id}/edit")->assertOk();
    $this->actingAs($admin)->get('/admin/personalizations/create')->assertOk();
    $this->actingAs($admin)->get("/admin/personalizations/{$option->id}/edit")->assertOk();
    $this->actingAs($admin)->get('/admin/artisans/create')->assertOk();
    $this->actingAs($admin)->get("/admin/artisans/{$artisan->slug}/edit")->assertOk();
});

it('creates a product through the admin form', function () {
    $admin = makeAdmin();
    $category = makeCategory();

    $this->actingAs($admin)->post('/admin/products', [
        'name' => 'Lavender Soy Candle',
        'sku' => 'CFY-CAN-9001',
        'category_id' => $category->id,
        'price' => 850,
        'stock' => 12,
        'lead_time_days' => 2,
        'is_active' => 1,
    ])->assertSessionHasNoErrors();

    $product = \App\Models\Product::where('sku', 'CFY-CAN-9001')->first();

    expect($product)->not->toBeNull()
        ->and($product->slug)->toBe('lavender-soy-candle')
        ->and($product->is_active)->toBeTrue();
});

it('rejects a sale price that is not lower than the price', function () {
    $admin = makeAdmin();
    $category = makeCategory();

    $this->actingAs($admin)->post('/admin/products', [
        'name' => 'Bad Candle',
        'sku' => 'CFY-CAN-9002',
        'category_id' => $category->id,
        'price' => 500,
        'sale_price' => 900,
        'stock' => 1,
        'lead_time_days' => 1,
    ])->assertSessionHasErrors('sale_price');
});

it('soft deletes a product and can restore it', function () {
    $admin = makeAdmin();
    $product = makeProduct();

    $this->actingAs($admin)->delete("/admin/products/{$product->slug}")->assertRedirect();

    // A soft deleted row is hidden from normal queries but still recoverable.
    expect(\App\Models\Product::find($product->id))->toBeNull()
        ->and(\App\Models\Product::withTrashed()->find($product->id))->not->toBeNull();

    $this->actingAs($admin)
        ->post("/admin/products/restore/{$product->id}")
        ->assertRedirect();

    expect(\App\Models\Product::find($product->id))->not->toBeNull();
});

it('toggles product visibility and the featured flag', function () {
    $admin = makeAdmin();
    $product = makeProduct(['is_active' => true, 'is_featured' => false]);

    $this->actingAs($admin)->post("/admin/products/{$product->slug}/toggle");
    expect($product->fresh()->is_active)->toBeFalse();

    $this->actingAs($admin)->post("/admin/products/{$product->slug}/feature");
    expect($product->fresh()->is_featured)->toBeTrue();
});

it('moves an order forward and records who changed it', function () {
    $admin = makeAdmin();
    $order = Order::create([
        'user_id' => makeCustomer()->id,
        'subtotal' => 1000,
        'shipping_fee' => 150,
        'total' => 1150,
        'status' => Order::STATUS_PENDING,
        'payment_method' => 'cod',
        'payment_status' => 'unpaid',
        'shipping_address' => ['recipient_name' => 'Sita'],
    ]);

    $this->actingAs($admin)->patch("/admin/orders/{$order->id}/status", [
        'status' => Order::STATUS_CRAFTING,
        'note' => 'We started the wax melt.',
    ])->assertRedirect()->assertSessionHas('success');

    $order->refresh();

    expect($order->status)->toBe(Order::STATUS_CRAFTING);

    $history = OrderStatusHistory::first();

    expect($history->from_status)->toBe(Order::STATUS_PENDING)
        ->and($history->to_status)->toBe(Order::STATUS_CRAFTING)
        ->and($history->note)->toBe('We started the wax melt.')
        ->and($history->changed_by)->toBe($admin->id);
});

it('rejects an illegal status jump', function () {
    $admin = makeAdmin();
    $order = Order::create([
        'user_id' => makeCustomer()->id,
        'subtotal' => 1000,
        'shipping_fee' => 0,
        'total' => 1000,
        'status' => Order::STATUS_PENDING,
        'payment_method' => 'cod',
        'payment_status' => 'unpaid',
        'shipping_address' => ['recipient_name' => 'Sita'],
    ]);

    $this->actingAs($admin)->patch("/admin/orders/{$order->id}/status", [
        'status' => Order::STATUS_DELIVERED,
    ])->assertSessionHasErrors('status');

    expect($order->fresh()->status)->toBe(Order::STATUS_PENDING);
});

it('refuses to delete a box size that customers already used', function () {
    $admin = makeAdmin();
    $size = makeBoxSize();
    $product = makeProduct();

    $cart = \App\Models\Cart::create(['session_id' => 'x']);
    $cart->items()->create([
        'item_type' => \App\Models\CartItem::TYPE_GIFT_BOX,
        'box_size_id' => $size->id,
        'quantity' => 1,
        'unit_price' => 400,
    ]);

    $this->actingAs($admin)
        ->delete("/admin/box-sizes/{$size->id}")
        ->assertRedirect()
        ->assertSessionHas('error');

    expect(\App\Models\BoxSize::find($size->id))->not->toBeNull();
});

it('marks an artisan as verified', function () {
    $admin = makeAdmin();
    $artisan = \App\Models\Artisan::create([
        'name' => 'Kali Thapa',
        'shop_name' => 'Thapa Clay',
        'years_experience' => 6,
        'is_verified' => false,
    ]);

    $this->actingAs($admin)->post("/admin/artisans/{$artisan->slug}/verify");

    expect($artisan->fresh()->is_verified)->toBeTrue();
});

it('restores stock when an admin cancels an order', function () {
    $admin = makeAdmin();
    $customer = makeCustomer();
    $product = makeProduct(['stock' => 7]);

    $order = Order::create([
        'user_id' => $customer->id,
        'subtotal' => 1500,
        'shipping_fee' => 0,
        'total' => 1500,
        'status' => Order::STATUS_PENDING,
        'payment_method' => 'cod',
        'payment_status' => 'unpaid',
        'shipping_address' => ['recipient_name' => 'Sita'],
    ]);

    $order->items()->create([
        'item_type' => \App\Models\CartItem::TYPE_PRODUCT,
        'product_id' => $product->id,
        'item_name' => $product->name,
        'quantity' => 3,
        'unit_price' => 500,
        'line_total' => 1500,
    ]);

    $this->actingAs($admin)
        ->patch("/admin/orders/{$order->id}/status", [
            'status' => Order::STATUS_CANCELLED,
            'note' => 'Cancelled by the shop.',
        ])
        ->assertRedirect();

    expect($order->fresh()->status)->toBe(Order::STATUS_CANCELLED)
        ->and($product->fresh()->stock)->toBe(10);
});
