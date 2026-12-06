<?php

namespace Database\Seeders;

use App\Models\PersonalizationOption;
use Illuminate\Database\Seeder;

class PersonalizationOptionSeeder extends Seeder
{
    public function run(): void
    {
        $options = [
            ['name' => 'Handwritten Message Card', 'slug' => 'message-card', 'type' => 'message', 'price' => 50, 'max_length' => 200, 'sort_order' => 1,
                'description' => 'We write your message in ink on a thick kraft card and tuck it inside the box. Up to 200 characters.'],
            ['name' => 'Name Engraving', 'slug' => 'name-engraving', 'type' => 'name', 'price' => 150, 'max_length' => 24, 'sort_order' => 2,
                'description' => 'A name carved or printed onto a wooden tag and tied to the box with cotton string.'],
            ['name' => 'Photo Insert', 'slug' => 'photo-insert', 'type' => 'photo', 'price' => 120, 'max_length' => null, 'sort_order' => 3,
                'description' => 'Send us a photo and we print it on thick card inside a hand-folded sleeve.'],
            ['name' => 'Important Date', 'slug' => 'important-date', 'type' => 'date', 'price' => 80, 'max_length' => 40, 'sort_order' => 4,
                'description' => 'A birthday, wedding or anniversary date stamped neatly on a kraft tag.'],
            ['name' => 'Gift Wrap Upgrade', 'slug' => 'gift-wrap-upgrade', 'type' => 'message', 'price' => 180, 'max_length' => null, 'sort_order' => 5,
                'description' => 'Extra tissue paper, a ribbon and a sealed sticker, for a more finished presentation.'],
        ];

        foreach ($options as $data) {
            PersonalizationOption::updateOrCreate(['slug' => $data['slug']], $data + ['is_active' => true]);
        }
    }
}
