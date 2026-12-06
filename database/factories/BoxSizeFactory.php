<?php

namespace Database\Factories;

use App\Models\BoxSize;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BoxSizeFactory extends Factory
{
    protected $model = BoxSize::class;

    public function definition(): array
    {
        $name = Str::title(fake()->unique()->word());

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(3)),
            'label' => fake()->numberBetween(2, 10).' items',
            'base_price' => fake()->numberBetween(300, 1800),
            'capacity' => fake()->numberBetween(2, 10),
            'dimensions' => fake()->numberBetween(10, 35).' x '.fake()->numberBetween(10, 35).' x '.fake()->numberBetween(8, 20).' cm',
            'description' => fake()->sentence(10),
            'sort_order' => fake()->numberBetween(0, 10),
            'is_active' => true,
        ];
    }
}
