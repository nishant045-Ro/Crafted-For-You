<?php

namespace Database\Seeders;

use App\Models\BoxSize;
use Illuminate\Database\Seeder;

class BoxSizeSeeder extends Seeder
{
    public function run(): void
    {
        $sizes = [
            ['name' => 'Petite', 'slug' => 'petite', 'label' => 'Up to 3 items', 'base_price' => 450, 'capacity' => 3, 'dimensions' => '20 x 15 x 10 cm', 'sort_order' => 1,
                'description' => 'A small kraft box, perfect for a couple of items or a single hero piece with a message.'],
            ['name' => 'Classic', 'slug' => 'classic', 'label' => 'Up to 5 items', 'base_price' => 750, 'capacity' => 5, 'dimensions' => '28 x 20 x 12 cm', 'sort_order' => 2,
                'description' => 'Our most popular size. Roomy enough for five small handmade pieces plus a handwritten card.'],
            ['name' => 'Generous', 'slug' => 'generous', 'label' => 'Up to 8 items', 'base_price' => 1100, 'capacity' => 8, 'dimensions' => '35 x 25 x 14 cm', 'sort_order' => 3,
                'description' => 'For bigger gestures. Fits eight items comfortably with room for tissue paper and a full message card.'],
            ['name' => 'Grand', 'slug' => 'grand', 'label' => 'Up to 12 items', 'base_price' => 1650, 'capacity' => 12, 'dimensions' => '42 x 30 x 16 cm', 'sort_order' => 4,
                'description' => 'Our largest size for festivals, weddings and corporate gifting. Holds up to twelve handmade pieces.'],
        ];

        foreach ($sizes as $data) {
            BoxSize::updateOrCreate(['slug' => $data['slug']], $data + ['is_active' => true]);
        }
    }
}
