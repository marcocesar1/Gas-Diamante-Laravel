<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Income>
 */
class IncomeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        
        return [
            'concept' => fake()->sentence(3),
            'description' => fake()->paragraph(1),
            'amount' => fake()->numberBetween(10000, 100000),
            'date' => fake()->date(),
        ];
    }
}
