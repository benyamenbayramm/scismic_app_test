<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Posting>
 */
class PostingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->jobTitle(),
            'company' => fake()->company(),
            'location' => fake()->city(),
            'type' => fake()->randomElement(['full-time', 'part-time', 'contract', 'internship']),
            'salary_min' => fake()->optional()->numberBetween(40000, 90000),
            'salary_max' => fake()->optional()->numberBetween(90000, 150000),
            'description' => fake()->paragraph(),
            'is_active' => true,
        ];
    }
}
