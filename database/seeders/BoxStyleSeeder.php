<?php

namespace Database\Seeders;

use App\Models\BoxStyle;
use Illuminate\Database\Seeder;

class BoxStyleSeeder extends Seeder
{
    public function run(): void
    {
        $styles = [
            ['name' => 'Rustic Kraft', 'slug' => 'rustic-kraft', 'material' => 'Recycled kraft board', 'price_adjustment' => 0, 'sort_order' => 1,
                'description' => 'Unbleached kraft paper with a natural twine bow. Simple, warm and our most requested style.'],
            ['name' => 'Luxury Rigid', 'slug' => 'luxury-rigid', 'material' => 'Rigid greyboard, magnetic lid', 'price_adjustment' => 350, 'sort_order' => 2,
                'description' => 'A sturdy double-walled box with a magnetic lid that opens and closes properly. The most premium look.'],
            ['name' => 'Vintage Linen', 'slug' => 'vintage-linen', 'material' => 'Linen-textured wrap', 'price_adjustment' => 200, 'sort_order' => 3,
                'description' => 'Wrapped in a linen-textured paper with a sage ribbon and a pressed flower on the lid.'],
            ['name' => 'Minimal White', 'slug' => 'minimal-white', 'material' => 'Smooth white card', 'price_adjustment' => 100, 'sort_order' => 4,
                'description' => 'Clean white card with a single kraft belly band. A quiet, modern presentation.'],
            ['name' => 'Festive Red', 'slug' => 'festive-red', 'material' => 'Red foil card, gold trim', 'price_adjustment' => 250, 'sort_order' => 5,
                'description' => 'Deep red with gold trim and a printed seal. Made for Dashain, Tihar and wedding season.'],
        ];

        foreach ($styles as $data) {
            BoxStyle::updateOrCreate(['slug' => $data['slug']], $data + [
                'image' => 'images/box-styles/'.$data['slug'].'.svg',
                'is_active' => true,
            ]);
        }
    }
}
