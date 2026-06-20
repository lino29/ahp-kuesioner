<?php

namespace Database\Factories;

use App\Models\ResearchProject;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuestionnaireFactory extends Factory
{
    public function definition(): array
    {
        return [
            'research_project_id' => ResearchProject::factory(),
            'name' => fake()->words(3, true),
            'description' => fake()->sentence(),
        ];
    }
}
