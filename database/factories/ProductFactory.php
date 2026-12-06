<?php

namespace Database\Factories;

use App\Models\Artisan;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = Str::title(fake()->unique()->words(3, true));
        $price = fake()->numberBetween(350, 4500);

        return [
            'category_id' => Category::factory(),
            'artisan_id' => Artisan::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(4)),
            'sku' => 'CFY-'.strtoupper(Str::random(8)),
            'short_description' => fake()->sentence(12),
            'description' => fake()->paragraphs(2, true),
            'price' => $price,
            'sale_price' => null,
            'stock' => fake()->numberBetween(0, 40),
            'weight_grams' => fake()->numberBetween(80, 1200),
            'dimensions' => fake()->numberBetween(5, 25).' x '.fake()->numberBetween(5, 25).' x '.fake()->numberBetween(3, 15).' cm',
            'lead_time_days' => fake()->randomElement([1, 2, 3, 5]),
            'image' => null,
            'rating_avg' => fake()->randomFloat(1, 3.5, 5),
            'rating_count' => fake()->numberBetween(0, 60),
            'is_active' => true,
            'is_featured' => false,
        ];
    }

    public function onSale(): static
    {
        return $this->state(function (array $attributes) {
            $price = $attributes['price'] ?? 1000;

            return ['sale_price' => round($price * fake()->numberBetween(65, 90) / 100)];
        });
    }

    public function outOfStock(): static
    {
        return $this->state(fn () => ['stock' => 0]);
    }

    public function featured(): static
    {
        return $this->state(fn () => ['is_featured' => true]);
    }
}
