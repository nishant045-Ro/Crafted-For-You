<?php

namespace Database\Seeders;

use App\Models\Artisan;
use Illuminate\Database\Seeder;

class ArtisanSeeder extends Seeder
{
    public function run(): void
    {
        $artisans = [
            [
                'name' => 'Sita Gurung',
                'shop_name' => 'Sita Handloom',
                'slug' => 'sita-gurung',
                'bio' => 'Sita has been weaving scarves and table runners on a traditional pit loom in Bhaktapur for over twelve years. Every piece is dyed with natural madder root and walnut hull.',
                'location' => 'Bhaktapur',
                'years_experience' => 12,
                'is_verified' => true,
            ],
            [
                'name' => 'Bikash Thapa',
                'shop_name' => 'Thapa Woodcraft',
                'slug' => 'bikash-thapa',
                'bio' => 'A second-generation woodworker from Bhadautar, Bikash carves serving boards and plaques from locally grown walnut and sal wood, finishing each piece with natural oils.',
                'location' => 'Bhadautar',
                'years_experience' => 18,
                'is_verified' => true,
            ],
            [
                'name' => 'Maya Lama',
                'shop_name' => 'Maya Clay Studio',
                'slug' => 'maya-lama',
                'bio' => 'Maya throws stoneware and terracotta on a manual wheel in her Patan studio. Her muted, earthy glazes are mixed in small batches from minerals collected around the valley.',
                'location' => 'Lalitpur',
                'years_experience' => 9,
                'is_verified' => true,
            ],
            [
                'name' => 'Raj Sherpa',
                'shop_name' => 'Sherpa Apiary',
                'slug' => 'raj-sherpa',
                'bio' => 'Raj keeps small hives in the foothills of Gorkha and harvests wild forest honey without feeding the colonies. He also blends herbal teas with herbs sourced from Mustang.',
                'location' => 'Gorkha',
                'years_experience' => 7,
                'is_verified' => true,
            ],
            [
                'name' => 'Anita Rai',
                'shop_name' => 'Anita Botanicals',
                'slug' => 'anita-rai',
                'bio' => 'Anita makes cold-process soaps and herbal remedies using neem, tulsi and Himalayan salts collected by her family in eastern Nepal.',
                'location' => 'Dhulikhel',
                'years_experience' => 6,
                'is_verified' => true,
            ],
            [
                'name' => 'Dipak Magar',
                'shop_name' => 'Magar Beadcraft',
                'slug' => 'dipak-magar',
                'bio' => 'Dipak shapes terracotta and river-stone beads inspired by the traditional ornaments of his community, working with a cooperative of eleven women in Sunsari.',
                'location' => 'Itahari',
                'years_experience' => 11,
                'is_verified' => false,
            ],
        ];

        foreach ($artisans as $data) {
            Artisan::updateOrCreate(['slug' => $data['slug']], $data + [
                'phone' => '98'.random_int(10000000, 99999999),
                'photo' => 'images/artisans/'.$data['slug'].'.jpg',
            ]);
        }
    }
}
