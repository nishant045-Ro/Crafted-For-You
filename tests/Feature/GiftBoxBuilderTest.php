<?php

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Services\GiftBoxService;

/*
|--------------------------------------------------------------------------
| Gift box builder
|--------------------------------------------------------------------------
*/

it('shows the builder with box options and products', function () {
    makeBoxSize();
    makeBoxStyle();
    makePersonalization();
    makeProduct();

    $this->get('/gift-box-builder')
        ->assertOk()
        ->assertViewIs('giftbox.builder')
        ->assertViewHas('boxSizes', fn ($sizes) => $sizes->count() === 1)
        ->assertViewHas('boxStyles', fn ($styles) => $styles->count() === 1)
        ->assertViewHas('personalizations', fn ($options) => $options->count() === 1)
        ->assertViewHas('products', fn ($products) => $products->count() === 1);
});

it('adds a personalised gift box to a guest cart with its contents', function () {
    $size = makeBoxSize(['base_price' => 400, 'capacity' => 3]);
    $style = makeBoxStyle(['price_adjustment' => 100]);
    $option = makePersonalization(['price' => 50]);
    $product = makeProduct(['price' => 500, 'stock' => 10]);

    $response = $this->post('/gift-box-builder', [
        'box_size_id' => $size->id,
        'box_style_id' => $style->id,
        'quantity' => 1,
        'recipient_name' => 'Aama',
        'personalization_id' => $option->id,
        'personalization_text' => 'Happy birthday, Aama!',
        'gift_message' => 'Please leave it at the front desk.',
        'contents' => [$product->id => 2],
    ]);

    $response->assertRedirect()->assertSessionHas('success');

    $item = CartItem::first();

    expect($item)->not->toBeNull()
        ->and($item->item_type)->toBe(CartItem::TYPE_GIFT_BOX)
        ->and($item->box_size_id)->toBe($size->id)
        ->and($item->box_style_id)->toBe($style->id)
        ->and($item->personalization_option_id)->toBe($option->id)
        ->and($item->recipient_name)->toBe('Aama')
        ->and($item->personalization_text)->toBe('Happy birthday, Aama!')
        ->and($item->quantity)->toBe(1)
        // 400 base + 100 style + 50 personalization + (500 x 2) contents
        ->and((float) $item->unit_price)->toBe(1550.0)
        ->and($item->contents)->toHaveCount(1)
        ->and($item->contents->first()->product_id)->toBe($product->id)
        ->and($item->contents->first()->quantity)->toBe(2);
});

it('rejects a box that is filled beyond its capacity', function () {
    $size = makeBoxSize(['capacity' => 1]);
    $style = makeBoxStyle();
    $product = makeProduct(['stock' => 10]);

    $this->post('/gift-box-builder', [
        'box_size_id' => $size->id,
        'box_style_id' => $style->id,
        'quantity' => 1,
        'contents' => [$product->id => 3],
    ])->assertSessionHasErrors('contents');

    expect(CartItem::count())->toBe(0);
});

it('rejects a box that has no products in it', function () {
    $size = makeBoxSize();
    $style = makeBoxStyle();

    $this->post('/gift-box-builder', [
        'box_size_id' => $size->id,
        'box_style_id' => $style->id,
        'quantity' => 1,
        'contents' => [],
    ])->assertSessionHasErrors('contents');
});

it('ignores hidden and inactive products when pricing a box', function () {
    $size = makeBoxSize(['base_price' => 0, 'capacity' => 5]);
    $style = makeBoxStyle(['price_adjustment' => 0]);
    $inactive = makeProduct(['is_active' => false, 'price' => 999]);
    $hidden = makeProduct();
    $hidden->delete();

    $this->post('/gift-box-builder', [
        'box_size_id' => $size->id,
        'box_style_id' => $style->id,
        'quantity' => 1,
        'contents' => [$inactive->id => 1, $hidden->id => 1],
    ])->assertSessionHasErrors('contents');
});

it('rejects personalization text longer than the option allows', function () {
    $size = makeBoxSize(['capacity' => 3]);
    $style = makeBoxStyle();
    $option = makePersonalization(['max_length' => 10]);
    $product = makeProduct(['stock' => 5]);

    $this->post('/gift-box-builder', [
        'box_size_id' => $size->id,
        'box_style_id' => $style->id,
        'quantity' => 1,
        'personalization_id' => $option->id,
        'personalization_text' => 'This message is definitely far too long for the card.',
        'contents' => [$product->id => 1],
    ])->assertSessionHasErrors('personalization_text');
});

it('calculates the summary server side and never trusts posted prices', function () {
    $size = makeBoxSize(['base_price' => 400, 'capacity' => 4]);
    $style = makeBoxStyle(['price_adjustment' => 0]);
    $product = makeProduct(['price' => 250, 'stock' => 10]);

    $summary = app(GiftBoxService::class)->build(
        $size->id,
        $style->id,
        null,
        [$product->id => 3],
    );

    expect($summary['item_count'])->toBe(3)
        ->and($summary['contents'])->toHaveCount(1)
        ->and($summary['contents_total'])->toBe(750.0)
        ->and($summary['extras_total'])->toBe(400.0)
        ->and($summary['capacity'])->toBe(4)
        ->and($summary['fits'])->toBeTrue()
        ->and($summary['overflow'])->toBe(0)
        ->and($summary['unit_price'])->toBe(1150.0);
});

it('clamps a requested quantity to the available stock', function () {
    $size = makeBoxSize(['base_price' => 0, 'capacity' => 10]);
    $style = makeBoxStyle(['price_adjustment' => 0]);
    $product = makeProduct(['price' => 100, 'stock' => 2]);

    $summary = app(GiftBoxService::class)->build(
        $size->id,
        $style->id,
        null,
        [$product->id => 5],
    );

    expect($summary['item_count'])->toBe(2)
        ->and($summary['contents_total'])->toBe(200.0);
});
