<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Store Identity
    |--------------------------------------------------------------------------
    */

    'name' => env('APP_NAME', 'Crafted For You'),

    'tagline' => 'Local Handmade Personalized Gift Box E-Commerce System',

    'description' => 'Handmade gifts crafted by local artisans, packed and personalized just for you.',

    'currency' => env('CRAFT_STORE_CURRENCY', 'NPR'),

    'currency_symbol' => 'Rs',

    'contact_email' => 'nishant@craftedforyou@gmail.com',

    'contact_phone' => '+977 9827661338',

    'address' => 'Nawalpur, Gandaki, Nepal',

    /*
    |--------------------------------------------------------------------------
    | Shipping Rules
    |--------------------------------------------------------------------------
    */

    'shipping' => [
        'flat_fee' => (float) env('CRAFT_STORE_SHIPPING_FLAT', 150),
        'free_threshold' => (float) env('CRAFT_STORE_FREE_SHIPPING_THRESHOLD', 5000),
        'inside_valley_days' => 2,
        'outside_valley_days' => 5,
    ],

    /*
    |--------------------------------------------------------------------------
    | Order Status Flow
    |--------------------------------------------------------------------------
    */

    'order_statuses' => [
        'pending' => 'Order Placed',
        'crafting' => 'Being Crafted',
        'packed' => 'Packed & Ready',
        'shipped' => 'Out for Delivery',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
    ],

    'status_colors' => [
        'pending' => 'amber',
        'crafting' => 'orange',
        'packed' => 'sky',
        'shipped' => 'indigo',
        'delivered' => 'emerald',
        'cancelled' => 'rose',
    ],

];
