<?php

namespace Database\Factories;

use App\Models\Questionnaire;
use App\Enums\QuestionnaireVersionStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuestionnaireVersionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'questionnaire_id' => Questionnaire::factory(),
            'version_number' => 1,
            'status' => QuestionnaireVersionStatus::Draft,
            'public_title' => fake()->sentence(),
            'introduction' => fake()->paragraph(),
            'estimated_minutes' => 15,
        ];
    }
}
