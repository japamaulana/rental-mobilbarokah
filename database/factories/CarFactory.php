<?php

namespace Database\Factories;

use App\Models\Car;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Car>
 */
class CarFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Avanza', 'Xenia', 'Innova', 'Xpander', 'Brio']).' '.fake()->unique()->numberBetween(1, 99999),
            'year' => fake()->numberBetween(2010, (int) date('Y')),
            'transmission' => fake()->randomElement(['Manual', 'Matik']),
            'price_per_day' => fake()->numberBetween(25, 80) * 10_000,
            'image' => null,
        ];
    }
}
