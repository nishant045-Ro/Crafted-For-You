<?php

namespace Database\Factories;

use App\Models\BoxStyle;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BoxStyleFactory extends Factory
{
    protected $model = BoxStyle::class;

    public function definition(): array
    {
        $name = Str::title(fake()->unique()->words(2, true));

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(3)),
            'description' => fake()->sentence(10),
            'material' => fake()->randomElement(['Kraft paper', 'Rigid board', 'Linen cloth', 'Recycled card']),
            'image' => null,
            'price_adjustment' => fake()->randomElement([0, 100, 150, 250]),
            'sort_order' => fake()->numberBetween(0, 10),
            'is_active' => true,
        ];
    }
}
