<?php

use App\Enums\ProjectRole;
use App\Enums\ProjectStatus;
use App\Models\ResearchProject;
use App\Models\ResearchProjectMember;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

describe('Project Index', function () {
    it('shows only projects where user is a member', function () {
        // Project the user is a member of
        $project = ResearchProject::factory()->create(['created_by' => $this->user->id]);
        ResearchProjectMember::factory()->owner()->create([
            'research_project_id' => $project->id,
            'user_id' => $this->user->id,
        ]);

        // Project the user is NOT a member of
        $otherProject = ResearchProject::factory()->create();

        $response = $this->get(route('admin.projects.index'));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Projects/Index')
            ->has('projects.data', 1)
            ->where('projects.data.0.id', $project->id)
        );
    });
});

describe('Project Create', function () {
    it('renders the create form', function () {
        $response = $this->get(route('admin.projects.create'));
        $response->assertOk();
        $response->assertInertia(fn ($page) => $page->component('Admin/Projects/Create'));
    });

    it('stores a new project with owner membership', function () {
        $response = $this->post(route('admin.projects.store'), [
            'code' => 'AHP-TEST',
            'title' => 'Test Research',
            'researcher_name' => 'Dr. Test',
            'institution' => 'Universitas Test',
            'contact_email' => 'test@example.com',
        ]);

        $response->assertRedirect();

        $project = ResearchProject::where('code', 'AHP-TEST')->first();
        expect($project)->not->toBeNull();
        expect($project->created_by)->toBe($this->user->id);

        // Check owner membership was created
        $member = ResearchProjectMember::where([
            'research_project_id' => $project->id,
            'user_id' => $this->user->id,
        ])->first();

        expect($member)->not->toBeNull();
        expect($member->role)->toBe(ProjectRole::Owner);
    });

    it('validates required fields', function () {
        $response = $this->post(route('admin.projects.store'), []);
        $response->assertSessionHasErrors(['code', 'title', 'researcher_name']);
    });

    it('validates unique code', function () {
        ResearchProject::factory()->create(['code' => 'AHP-DUP', 'created_by' => $this->user->id]);

        $response = $this->post(route('admin.projects.store'), [
            'code' => 'AHP-DUP',
            'title' => 'Another Project',
            'researcher_name' => 'Dr. Dup',
        ]);

        $response->assertSessionHasErrors(['code']);
    });
});

describe('Project Show', function () {
    it('shows project detail for members', function () {
        $project = ResearchProject::factory()->create(['created_by' => $this->user->id]);
        ResearchProjectMember::factory()->owner()->create([
            'research_project_id' => $project->id,
            'user_id' => $this->user->id,
        ]);

        $response = $this->get(route('admin.projects.show', $project));
        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Projects/Show')
            ->where('project.id', $project->id)
        );
    });

    it('denies access for non-members', function () {
        $project = ResearchProject::factory()->create();

        $response = $this->get(route('admin.projects.show', $project));
        $response->assertForbidden();
    });
});

describe('Project Update', function () {
    it('updates project for owner', function () {
        $project = ResearchProject::factory()->create(['created_by' => $this->user->id]);
        ResearchProjectMember::factory()->owner()->create([
            'research_project_id' => $project->id,
            'user_id' => $this->user->id,
        ]);

        $response = $this->put(route('admin.projects.update', $project), [
            'code' => $project->code,
            'title' => 'Updated Title',
            'researcher_name' => 'Updated Researcher',
        ]);

        $response->assertRedirect();
        expect($project->fresh()->title)->toBe('Updated Title');
    });

    it('denies update for viewers', function () {
        $project = ResearchProject::factory()->create();
        ResearchProjectMember::factory()->create([
            'research_project_id' => $project->id,
            'user_id' => $this->user->id,
            'role' => ProjectRole::Viewer,
        ]);

        $response = $this->put(route('admin.projects.update', $project), [
            'code' => $project->code,
            'title' => 'Hacked Title',
            'researcher_name' => 'Hacker',
        ]);

        $response->assertForbidden();
    });
});

describe('Project Archive', function () {
    it('archives project for owner', function () {
        $project = ResearchProject::factory()->create(['created_by' => $this->user->id]);
        ResearchProjectMember::factory()->owner()->create([
            'research_project_id' => $project->id,
            'user_id' => $this->user->id,
        ]);

        $response = $this->delete(route('admin.projects.destroy', $project));

        $response->assertRedirect();
        expect($project->fresh()->status)->toBe(ProjectStatus::Archived);
    });

    it('denies archive for non-owners', function () {
        $project = ResearchProject::factory()->create();
        ResearchProjectMember::factory()->researcher()->create([
            'research_project_id' => $project->id,
            'user_id' => $this->user->id,
        ]);

        $response = $this->delete(route('admin.projects.destroy', $project));
        $response->assertForbidden();
    });
});
