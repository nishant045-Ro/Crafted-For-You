<?php

namespace Database\Factories;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class AddressFactory extends Factory
{
    protected $model = Address::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'label' => fake()->randomElement(['Home', 'Work', 'Parents']),
            'recipient_name' => fake()->name(),
            'phone' => '98'.fake()->numerify('########'),
            'province' => fake()->randomElement(['Bagmati', 'Gandaki', 'Lumbini', 'Koshi']),
            'district' => fake()->randomElement(['Lalitpur', 'Kaski', 'Rupandehi', 'Sunsari']),
            'municipality' => fake()->randomElement(['Lalitpur Metropolitan', 'Pokhara Metropolitan', 'Butwal']),
            'ward_no' => (string) fake()->numberBetween(1, 20),
            'street' => Str::title(fake()->words(3, true)),
            'postal_code' => (string) fake()->numberBetween(44600, 44700),
            'is_default' => false,
        ];
    }

    public function default(): static
    {
        return $this->state(fn () => ['is_default' => true]);
    }
}
