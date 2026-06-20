<?php

use App\Http\Controllers\Admin\ResearchProjectController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    $publishedVersion = \App\Models\QuestionnaireVersion::where('status', 'published')->latest()->first();

    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
        'publishedVersionId' => $publishedVersion ? $publishedVersion->id : null,
    ]);
});

Route::get('/dashboard', function () {
    $publishedVersion = \App\Models\QuestionnaireVersion::where('status', 'published')->latest()->first();
    return Inertia::render('Dashboard', [
        'publishedVersionId' => $publishedVersion ? $publishedVersion->id : null,
        'publishedVersionTitle' => $publishedVersion ? $publishedVersion->public_title : null,
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ── Admin Routes ──
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('projects', ResearchProjectController::class);

    // Questionnaires
    Route::resource('projects.questionnaires', \App\Http\Controllers\Admin\QuestionnaireController::class);
        
    // Versions
    Route::post('questionnaires/{questionnaire}/versions', [\App\Http\Controllers\Admin\QuestionnaireVersionController::class, 'store'])
        ->name('questionnaires.versions.store');
    Route::post('versions/{version}/publish', [\App\Http\Controllers\Admin\QuestionnaireVersionController::class, 'publish'])
        ->name('versions.publish');
        
    // Builder
    Route::get('versions/{version}/builder', [\App\Http\Controllers\Admin\QuestionnaireBuilderController::class, 'edit'])
        ->name('versions.builder.edit');
    Route::put('versions/{version}/builder', [\App\Http\Controllers\Admin\QuestionnaireBuilderController::class, 'update'])
        ->name('versions.builder.update');

    // Dashboard (M7 & M8)
    Route::get('versions/{version}/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'show'])
        ->name('versions.dashboard.show');
    Route::post('versions/{version}/dashboard/aggregate', [\App\Http\Controllers\Admin\DashboardController::class, 'runAggregation'])
        ->name('versions.dashboard.aggregate');
    Route::get('versions/{version}/dashboard/submissions/{submission}', [\App\Http\Controllers\Admin\DashboardController::class, 'showSubmission'])
        ->name('versions.dashboard.submission');
    
    // M8 Data Management
    Route::delete('versions/{version}/dashboard/reset', [\App\Http\Controllers\Admin\DashboardController::class, 'resetData'])
        ->name('versions.dashboard.reset');
    Route::get('versions/{version}/dashboard/backup', [\App\Http\Controllers\Admin\DashboardController::class, 'backupData'])
        ->name('versions.dashboard.backup');
    Route::post('versions/{version}/dashboard/restore', [\App\Http\Controllers\Admin\DashboardController::class, 'restoreData'])
        ->name('versions.dashboard.restore');

    // Experts
    Route::resource('experts', \App\Http\Controllers\Admin\ExpertController::class)->except(['create', 'show', 'edit']);

    // Invitations
    Route::get('versions/{version}/invitations', [\App\Http\Controllers\Admin\InvitationController::class, 'index'])
        ->name('versions.invitations.index');
    Route::post('versions/{version}/invitations', [\App\Http\Controllers\Admin\InvitationController::class, 'store'])
        ->name('versions.invitations.store');
    Route::post('versions/{version}/invitations/{invitation}/revoke', [\App\Http\Controllers\Admin\InvitationController::class, 'revoke'])
        ->name('versions.invitations.revoke');
});

// ── Respondent / Public Routes ──
Route::get('kuesioner/{version_id}', [\App\Http\Controllers\Respondent\PublicFormController::class, 'start'])
    ->name('public.kuesioner.start');

Route::get('respond/invitations/{token}', [\App\Http\Controllers\Respondent\InvitationController::class, 'verify'])
    ->name('invitation.verify');


Route::middleware('respondent')->group(function () {
    Route::get('respond/intro', [\App\Http\Controllers\Respondent\FormController::class, 'intro'])
        ->name('respondent.intro');
    Route::get('respond/form', [\App\Http\Controllers\Respondent\FormController::class, 'show'])
        ->name('respondent.form');
        
    Route::post('respond/submissions/autosave', [\App\Http\Controllers\Respondent\SubmissionController::class, 'autosave'])
        ->name('respondent.submissions.autosave');
    Route::post('respond/submissions/submit', [\App\Http\Controllers\Respondent\SubmissionController::class, 'submit'])
        ->name('respondent.submissions.submit');
});

require __DIR__.'/auth.php';
