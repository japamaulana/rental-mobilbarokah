<?php

namespace Database\Factories;

use App\Models\Car;
use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    public function definition(): array
    {
        return [
            'car_id' => Car::factory(),
            'name' => fake()->name(),
            'rating' => fake()->numberBetween(1, 5),
            'comment' => fake()->sentence(),
            'approved' => true,
        ];
    }

    public function pending(): static
    {
        return $this->state(['approved' => false]);
    }
}
