<?php

namespace App\Policies;

use App\Enums\ProjectRole;
use App\Models\ResearchProject;
use App\Models\User;

class ResearchProjectPolicy
{
    /**
     * Anyone authenticated can view the list (filtered by membership).
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Members can view the project.
     */
    public function view(User $user, ResearchProject $project): bool
    {
        return $project->hasMember($user);
    }

    /**
     * Any authenticated user can create a project.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Only owners and researchers can update.
     */
    public function update(User $user, ResearchProject $project): bool
    {
        $role = $project->getMemberRole($user);

        return in_array($role, [ProjectRole::Owner, ProjectRole::Researcher], true);
    }

    /**
     * Only the owner can delete/archive.
     */
    public function delete(User $user, ResearchProject $project): bool
    {
        return $project->getMemberRole($user) === ProjectRole::Owner;
    }
}
