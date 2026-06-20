<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ExpertFactory extends Factory
{
    public function definition(): array
    {
        return [
            'expert_code' => strtoupper(Str::random(6)),
            'full_name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'institution' => fake()->company(),
            'position' => fake()->jobTitle(),
            'education' => 'S2',
            'expertise_field' => fake()->word(),
            'experience_years' => fake()->numberBetween(1, 20),
            'experience_summary' => fake()->sentence(),
        ];
    }
}
