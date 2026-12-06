<?php

namespace Database\Factories;

use App\Models\PersonalizationOption;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PersonalizationOptionFactory extends Factory
{
    protected $model = PersonalizationOption::class;

    public function definition(): array
    {
        $name = Str::title(fake()->unique()->words(2, true));

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(3)),
            'description' => fake()->sentence(10),
            'type' => fake()->randomElement(['message', 'name', 'photo', 'date']),
            'price' => fake()->randomElement([50, 80, 100, 120, 150]),
            'max_length' => fake()->randomElement([50, 100, 150]),
            'sort_order' => fake()->numberBetween(0, 10),
            'is_active' => true,
        ];
    }
}
