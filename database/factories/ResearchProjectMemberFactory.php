<?php

namespace Database\Factories;

use App\Enums\ProjectRole;
use App\Models\ResearchProject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ResearchProjectMember>
 */
class ResearchProjectMemberFactory extends Factory
{
    public function definition(): array
    {
        return [
            'research_project_id' => ResearchProject::factory(),
            'user_id' => User::factory(),
            'role' => ProjectRole::Viewer,
        ];
    }

    public function owner(): static
    {
        return $this->state(fn () => ['role' => ProjectRole::Owner]);
    }

    public function researcher(): static
    {
        return $this->state(fn () => ['role' => ProjectRole::Researcher]);
    }
}
