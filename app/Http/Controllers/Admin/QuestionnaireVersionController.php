<?php

namespace App\Http\Controllers\Admin;

use App\Enums\QuestionnaireVersionStatus;
use App\Http\Controllers\Controller;
use App\Models\Questionnaire;
use App\Models\QuestionnaireVersion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class QuestionnaireVersionController extends Controller
{
    public function store(Questionnaire $questionnaire): RedirectResponse
    {
        $this->authorize('update', $questionnaire->project);

        $latestVersion = $questionnaire->versions()->latest('version_number')->first();
        $newVersionNumber = $latestVersion ? $latestVersion->version_number + 1 : 1;

        $newVersion = DB::transaction(function () use ($questionnaire, $latestVersion, $newVersionNumber) {
            $newVersion = $questionnaire->versions()->create([
                'version_number' => $newVersionNumber,
                'status' => QuestionnaireVersionStatus::Draft,
                'public_title' => $latestVersion ? $latestVersion->public_title : $questionnaire->name,
                'introduction' => $latestVersion?->introduction,
                'estimated_minutes' => $latestVersion ? $latestVersion->estimated_minutes : 15,
            ]);

            if ($latestVersion) {
                // Copy consent items
                foreach ($latestVersion->consentItems as $consent) {
                    $newVersion->consentItems()->create($consent->only(['statement', 'display_order', 'is_required']));
                }
                // Copy general statements
                foreach ($latestVersion->generalStatements as $statement) {
                    $newVersion->generalStatements()->create($statement->only(['statement', 'display_order', 'is_required']));
                }
                // Copy categories and criteria
                foreach ($latestVersion->categories as $category) {
                    $newCategory = $newVersion->categories()->create($category->only(['code', 'name', 'display_order', 'is_active']));
                    foreach ($category->criteria as $criterion) {
                        $newCategory->criteria()->create($criterion->only(['code', 'name', 'definition', 'display_order', 'is_active']));
                    }
                }
            }

            return $newVersion;
        });

        return redirect()->route('admin.versions.builder.edit', $newVersion)
            ->with('success', 'Versi baru berhasil dibuat.');
    }

    public function publish(QuestionnaireVersion $version): RedirectResponse
    {
        $this->authorize('update', $version->questionnaire->project);

        if ($version->status !== QuestionnaireVersionStatus::Draft) {
            return back()->with('error', 'Hanya draf yang bisa dipublikasikan.');
        }

        $version->update([
            'status' => QuestionnaireVersionStatus::Published,
            'published_at' => now(),
        ]);

        return back()->with('success', 'Kuesioner versi ' . $version->version_number . ' berhasil dipublikasikan.');
    }
}
