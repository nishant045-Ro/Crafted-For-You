<?php

use App\Models\BoxSize;
use App\Models\BoxStyle;
use App\Models\Category;
use App\Models\PersonalizationOption;
use App\Models\Product;
use App\Models\User;
use App\Services\GiftBoxService;

/**
 * Shared fixtures for the store tests.
 */
function makeCategory(array $attributes = []): Category
{
    static $counter = 0;
    $counter++;

    return Category::create(array_merge([
        'name' => 'Category '.$counter,
        'description' => 'Hand poured soy candles.',
        'sort_order' => $counter,
        'is_active' => true,
    ], $attributes));
}

function makeProduct(array $attributes = []): Product
{
    static $counter = 0;
    $counter++;
    $category = $attributes['category'] ?? makeCategory();

    return Product::create(array_merge([
        'category_id' => $category->id,
        'name' => 'Test Candle '.$counter,
        'sku' => 'TEST-'.$counter,
        'price' => 500,
        'stock' => 20,
        'lead_time_days' => 2,
        'is_active' => true,
        'is_featured' => false,
    ], array_diff_key($attributes, ['category' => true])));
}

function makeBoxSize(array $attributes = []): BoxSize
{
    static $counter = 0;
    $counter++;

    return BoxSize::create(array_merge([
        'name' => 'Petite '.$counter,
        'label' => '2 items',
        'base_price' => 400,
        'capacity' => 2,
        'sort_order' => $counter,
        'is_active' => true,
    ], $attributes));
}

function makeBoxStyle(array $attributes = []): BoxStyle
{
    static $counter = 0;
    $counter++;

    return BoxStyle::create(array_merge([
        'name' => 'Kraft '.$counter,
        'price_adjustment' => 0,
        'sort_order' => $counter,
        'is_active' => true,
    ], $attributes));
}

function makePersonalization(array $attributes = []): PersonalizationOption
{
    static $counter = 0;
    $counter++;

    return PersonalizationOption::create(array_merge([
        'name' => 'Message card '.$counter,
        'type' => 'message',
        'price' => 50,
        'max_length' => 120,
        'sort_order' => $counter,
        'is_active' => true,
    ], $attributes));
}

function makeCustomer(): User
{
    return User::factory()->create(['role' => 'customer']);
}

function makeAdmin(): User
{
    return User::factory()->create(['role' => 'admin']);
}
