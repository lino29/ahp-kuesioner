<?php

use App\Models\User;
use App\Models\ResearchProject;
use App\Models\Questionnaire;
use App\Models\QuestionnaireVersion;
use App\Models\Expert;
use App\Models\Invitation;
use App\Enums\InvitationStatus;
use App\Mail\InvitationMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin can invite expert and email is sent', function () {
    Mail::fake();

    $user = User::factory()->create();
    $project = ResearchProject::factory()->create(['created_by' => $user->id]);
    $project->members()->create([
        'user_id' => $user->id,
        'role' => \App\Enums\ProjectRole::Owner,
    ]);
    $questionnaire = Questionnaire::factory()->create(['research_project_id' => $project->id]);
    $version = QuestionnaireVersion::factory()->create([
        'questionnaire_id' => $questionnaire->id,
    ]);
    
    $expert = Expert::factory()->create();

    $this->actingAs($user)->post(route('admin.versions.invitations.store', $version), [
        'expert_id' => $expert->id,
    ])->assertRedirect();

    $this->assertDatabaseHas('invitations', [
        'questionnaire_version_id' => $version->id,
        'expert_id' => $expert->id,
        'status' => InvitationStatus::Pending,
    ]);

    Mail::assertQueued(InvitationMail::class, function ($mail) use ($expert) {
        return $mail->hasTo($expert->email);
    });
});

test('expert can access public verify link with valid token', function () {
    $expert = Expert::factory()->create();
    $version = QuestionnaireVersion::factory()->create();
    
    $plainToken = 'random_secure_token_123';
    $invitation = Invitation::create([
        'questionnaire_version_id' => $version->id,
        'expert_id' => $expert->id,
        'token_hash' => hash('sha256', $plainToken),
        'status' => InvitationStatus::Pending,
        'expires_at' => now()->addDays(7),
    ]);

    $this->get(route('invitation.verify', ['token' => $plainToken]))
        ->assertRedirect(route('respondent.intro'))
        ->assertSessionHas('respondent_invitation_id', $invitation->id);
        
    expect($invitation->fresh()->status)->toBe(InvitationStatus::Opened);
});

test('expert cannot access with invalid or revoked token', function () {
    $expert = Expert::factory()->create();
    $version = QuestionnaireVersion::factory()->create();
    
    $plainToken = 'random_secure_token_123';
    $invitation = Invitation::create([
        'questionnaire_version_id' => $version->id,
        'expert_id' => $expert->id,
        'token_hash' => hash('sha256', $plainToken),
        'status' => InvitationStatus::Revoked,
        'expires_at' => now()->addDays(7),
    ]);

    $response = $this->get(route('invitation.verify', ['token' => $plainToken]));
    // Should render inertia error
    $response->assertOk(); 
});
