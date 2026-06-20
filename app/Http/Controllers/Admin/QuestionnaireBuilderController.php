<?php

namespace App\Http\Controllers\Admin;

use App\Enums\QuestionnaireVersionStatus;
use App\Http\Controllers\Controller;
use App\Models\QuestionnaireVersion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class QuestionnaireBuilderController extends Controller
{
    public function edit(QuestionnaireVersion $version): Response
    {
        $this->authorize('update', $version->questionnaire->project);

        $version->load([
            'questionnaire',
            'categories.criteria',
            'consentItems',
            'generalStatements',
        ]);

        return Inertia::render('Admin/Questionnaires/Versions/Builder', [
            'project' => $version->questionnaire->project,
            'version' => $version,
        ]);
    }

    public function update(Request $request, QuestionnaireVersion $version): RedirectResponse
    {
        $this->authorize('update', $version->questionnaire->project);

        if ($version->status !== QuestionnaireVersionStatus::Draft) {
            return back()->with('error', 'Hanya draf yang bisa diedit.');
        }

        $validated = $request->validate([
            'public_title' => 'required|string|max:255',
            'introduction' => 'nullable|string',
            'estimated_minutes' => 'required|integer|min:1',
            'categories' => 'array',
            'categories.*.id' => 'nullable|integer',
            'categories.*.code' => 'required|string|max:50',
            'categories.*.name' => 'required|string|max:255',
            'categories.*.display_order' => 'required|integer',
            'categories.*.criteria' => 'array',
            'categories.*.criteria.*.id' => 'nullable|integer',
            'categories.*.criteria.*.code' => 'required|string|max:50',
            'categories.*.criteria.*.name' => 'required|string|max:255',
            'categories.*.criteria.*.definition' => 'nullable|string',
            'categories.*.criteria.*.display_order' => 'required|integer',
            'consent_items' => 'array',
            'consent_items.*.id' => 'nullable|integer',
            'consent_items.*.statement' => 'required|string',
            'consent_items.*.is_required' => 'boolean',
            'consent_items.*.display_order' => 'required|integer',
            'general_statements' => 'array',
            'general_statements.*.id' => 'nullable|integer',
            'general_statements.*.statement' => 'required|string',
            'general_statements.*.is_required' => 'boolean',
            'general_statements.*.display_order' => 'required|integer',
        ]);

        DB::transaction(function () use ($version, $validated) {
            $version->update([
                'public_title' => $validated['public_title'],
                'introduction' => $validated['introduction'] ?? null,
                'estimated_minutes' => $validated['estimated_minutes'],
            ]);

            // Sync Categories
            $existingCategoryIds = $version->categories()->pluck('id')->toArray();
            $requestCategoryIds = collect($validated['categories'] ?? [])->pluck('id')->filter()->toArray();
            $categoriesToDelete = array_diff($existingCategoryIds, $requestCategoryIds);
            $version->categories()->whereIn('id', $categoriesToDelete)->delete();

            foreach ($validated['categories'] ?? [] as $categoryData) {
                $category = $version->categories()->updateOrCreate(
                    ['id' => $categoryData['id'] ?? null],
                    [
                        'code' => $categoryData['code'],
                        'name' => $categoryData['name'],
                        'display_order' => $categoryData['display_order'],
                    ]
                );

                // Sync Criteria for this category
                $existingCriteriaIds = $category->criteria()->pluck('id')->toArray();
                $requestCriteriaIds = collect($categoryData['criteria'] ?? [])->pluck('id')->filter()->toArray();
                $criteriaToDelete = array_diff($existingCriteriaIds, $requestCriteriaIds);
                $category->criteria()->whereIn('id', $criteriaToDelete)->delete();

                foreach ($categoryData['criteria'] ?? [] as $criterionData) {
                    $category->criteria()->updateOrCreate(
                        ['id' => $criterionData['id'] ?? null],
                        [
                            'code' => $criterionData['code'],
                            'name' => $criterionData['name'],
                            'definition' => $criterionData['definition'] ?? null,
                            'display_order' => $criterionData['display_order'],
                        ]
                    );
                }
            }

            // Sync Consent Items
            $existingConsentIds = $version->consentItems()->pluck('id')->toArray();
            $requestConsentIds = collect($validated['consent_items'] ?? [])->pluck('id')->filter()->toArray();
            $consentsToDelete = array_diff($existingConsentIds, $requestConsentIds);
            $version->consentItems()->whereIn('id', $consentsToDelete)->delete();

            foreach ($validated['consent_items'] ?? [] as $consentData) {
                $version->consentItems()->updateOrCreate(
                    ['id' => $consentData['id'] ?? null],
                    [
                        'statement' => $consentData['statement'],
                        'is_required' => $consentData['is_required'] ?? true,
                        'display_order' => $consentData['display_order'],
                    ]
                );
            }

            // Sync General Statements
            $existingStmtIds = $version->generalStatements()->pluck('id')->toArray();
            $requestStmtIds = collect($validated['general_statements'] ?? [])->pluck('id')->filter()->toArray();
            $stmtsToDelete = array_diff($existingStmtIds, $requestStmtIds);
            $version->generalStatements()->whereIn('id', $stmtsToDelete)->delete();

            foreach ($validated['general_statements'] ?? [] as $stmtData) {
                $version->generalStatements()->updateOrCreate(
                    ['id' => $stmtData['id'] ?? null],
                    [
                        'statement' => $stmtData['statement'],
                        'is_required' => $stmtData['is_required'] ?? false,
                        'display_order' => $stmtData['display_order'],
                    ]
                );
            }
        });

        return back()->with('success', 'Draf berhasil disimpan.');
    }
}
