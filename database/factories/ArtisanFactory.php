<?php

namespace Database\Factories;

use App\Models\Artisan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ArtisanFactory extends Factory
{
    protected $model = Artisan::class;

    public function definition(): array
    {
        $name = fake()->name();

        return [
            'name' => $name,
            'shop_name' => fake()->randomElement(['Maya', 'Gurung', 'Thapa', 'Lama', 'Rai']).' Handmade',
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(4)),
            'bio' => fake()->paragraph(3),
            'location' => fake()->randomElement(['Lalitpur', 'Bhaktapur', 'Pokhara', 'Dhulikhel', 'Bhadautar']),
            'phone' => '98'.fake()->numerify('########'),
            'photo' => null,
            'years_experience' => fake()->numberBetween(2, 20),
            'is_verified' => fake()->boolean(70),
        ];
    }

    public function verified(): static
    {
        return $this->state(fn () => ['is_verified' => true]);
    }
}
