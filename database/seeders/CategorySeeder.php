<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Scented Candles', 'slug' => 'candles', 'sort_order' => 1, 'description' => 'Hand-poured soy and beeswax candles scented with essential oils from the Himalayan foothills.'],
            ['name' => 'Clay & Pottery', 'slug' => 'pottery', 'sort_order' => 2, 'description' => 'Wheel-thrown stoneware, terracotta mugs, planters and vases finished in small-batch mineral glazes.'],
            ['name' => 'Textiles & Fabric', 'slug' => 'textiles', 'sort_order' => 3, 'description' => 'Handloom scarves, block-printed cotton and felted wool accessories woven on traditional looms.'],
            ['name' => 'Wooden Crafts', 'slug' => 'woodwork', 'sort_order' => 4, 'description' => 'Carved walnut and sal wood boards, plaques and key rings, finished only with natural oils.'],
            ['name' => 'Natural Wellness', 'slug' => 'wellness', 'sort_order' => 5, 'description' => 'Cold-process neem, lavender and Himalayan salt soaps made with botanical oils.'],
            ['name' => 'Tea & Pantry', 'slug' => 'pantry', 'sort_order' => 6, 'description' => 'Single-origin Himalayan herbs, wild forest honey and hand-blended masala chai.'],
            ['name' => 'Jewelry & Beads', 'slug' => 'jewelry', 'sort_order' => 7, 'description' => 'Terracotta and river-stone jewellery inspired by traditional community ornaments.'],
            ['name' => 'Paper & Stationery', 'slug' => 'stationery', 'sort_order' => 8, 'description' => 'Lokta paper journals, stitched notebooks and pressed flower greeting cards.'],
            ['name' => 'Home Decor', 'slug' => 'home-decor', 'sort_order' => 9, 'description' => 'Woven baskets, macrame plant holders and resin art coasters for warmer corners.'],
        ];

        foreach ($categories as $data) {
            Category::updateOrCreate(['slug' => $data['slug']], $data + [
                'image' => 'images/categories/'.$data['slug'].'.jpg',
                'is_active' => true,
            ]);
        }
    }
}
