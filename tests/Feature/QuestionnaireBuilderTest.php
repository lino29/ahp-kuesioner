<?php

use App\Models\User;
use App\Models\ResearchProject;
use App\Models\Questionnaire;
use App\Models\QuestionnaireVersion;
use App\Enums\QuestionnaireVersionStatus;

test('user can create questionnaire and auto-generate draft version 1', function () {
    $user = User::factory()->create();
    $project = ResearchProject::factory()->create(['created_by' => $user->id]);
    $project->members()->create([
        'user_id' => $user->id,
        'role' => \App\Enums\ProjectRole::Owner,
    ]);
    
    $this->actingAs($user)->post(route('admin.projects.questionnaires.store', $project), [
        'name' => 'Kuesioner AHP',
    ])->assertRedirect();
    
    $questionnaire = Questionnaire::first();
    expect($questionnaire->name)->toBe('Kuesioner AHP');
    expect($questionnaire->versions)->toHaveCount(1);
    expect($questionnaire->versions[0]->version_number)->toBe(1);
    expect($questionnaire->versions[0]->status)->toBe(QuestionnaireVersionStatus::Draft);
});

test('user can save builder draft data', function () {
    $user = User::factory()->create();
    $project = ResearchProject::factory()->create(['created_by' => $user->id]);
    $project->members()->create([
        'user_id' => $user->id,
        'role' => \App\Enums\ProjectRole::Owner,
    ]);
    $questionnaire = Questionnaire::factory()->create(['research_project_id' => $project->id]);
    $version = QuestionnaireVersion::factory()->create([
        'questionnaire_id' => $questionnaire->id,
        'status' => 'draft',
    ]);
    
    $payload = [
        'public_title' => 'Title',
        'estimated_minutes' => 10,
        'categories' => [
            [
                'code' => 'C1',
                'name' => 'Kualitas',
                'display_order' => 1,
                'criteria' => [
                    ['code' => 'K1', 'name' => 'Mudah', 'display_order' => 1],
                ]
            ]
        ],
    ];
    
    $this->actingAs($user)->put(route('admin.versions.builder.update', $version), $payload)
         ->assertRedirect();
         
    expect($version->fresh()->categories)->toHaveCount(1);
    expect($version->fresh()->categories[0]->criteria)->toHaveCount(1);
});
