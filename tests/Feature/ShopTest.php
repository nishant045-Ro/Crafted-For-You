<?php

/*
|--------------------------------------------------------------------------
| Shop browsing
|--------------------------------------------------------------------------
*/

it('filters products by the effective price, not the list price', function () {
    $cheapOnSale = makeProduct(['name' => 'Budget Candle', 'price' => 1000, 'sale_price' => 300]);
    $expensiveOnSale = makeProduct(['name' => 'Premium Candle', 'price' => 2000, 'sale_price' => 1500]);
    $cheap = makeProduct(['name' => 'Plain Candle', 'price' => 400]);

    $this->get('/shop?min_price=1000')
        ->assertOk()
        ->assertSee($expensiveOnSale->name)
        ->assertDontSee($cheapOnSale->name)
        ->assertDontSee($cheap->name);
});

it('only lists active products in the shop', function () {
    $visible = makeProduct(['name' => 'Visible Candle']);
    $hidden = makeProduct(['name' => 'Hidden Candle', 'is_active' => false]);

    $this->get('/shop')
        ->assertOk()
        ->assertSee($visible->name)
        ->assertDontSee($hidden->name);
});
