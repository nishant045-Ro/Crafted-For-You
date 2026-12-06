<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ArtisanSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            BoxSizeSeeder::class,
            BoxStyleSeeder::class,
            PersonalizationOptionSeeder::class,
            UserSeeder::class,
            DemoOrderSeeder::class,
        ]);
    }
}
