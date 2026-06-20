<?php

namespace App\Http\Controllers\Respondent;

use App\Http\Controllers\Controller;
use App\Models\QuestionnaireVersion;
use App\Models\Expert;
use App\Services\AHP\PairGeneratorService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FormController extends Controller
{
    public function intro(Request $request): Response
    {
        $versionId = $request->session()->get('respondent_version_id');
        $expertId = $request->session()->get('respondent_expert_id');

        $version = QuestionnaireVersion::with('questionnaire.project')->findOrFail($versionId);
        $expert = Expert::findOrFail($expertId);

        $fullName = $expert->full_name;
        if ($fullName === 'Responden') {
            $fullName = '';
        }

        return Inertia::render('Respondent/Intro', [
            'project' => $version->questionnaire->project,
            'version' => [
                'id' => $version->id,
                'public_title' => $version->public_title,
                'introduction' => $version->introduction,
                'estimated_minutes' => $version->estimated_minutes,
            ],
            'expert' => [
                'full_name' => $fullName,
            ],
        ]);
    }

    public function show(Request $request, PairGeneratorService $pairGenerator): Response
    {
        $versionId = $request->session()->get('respondent_version_id');
        $expertId = $request->session()->get('respondent_expert_id');

        $version = QuestionnaireVersion::with([
            'questionnaire.project',
            'assetCategories' => function ($q) {
                $q->orderBy('display_order');
            },
            'assetCategories.criteria' => function ($q) {
                $q->orderBy('display_order');
            },
            'consentItems' => function ($q) {
                $q->orderBy('display_order');
            },
            'generalStatements' => function ($q) {
                $q->orderBy('display_order');
            }
        ])->findOrFail($versionId);
        
        $expert = Expert::with('competencyOptions')->findOrFail($expertId);

        // Mask dummy values from PublicFormController so they appear blank in the form
        if ($expert->full_name === 'Responden') $expert->full_name = '';
        if ($expert->institution === '-') $expert->institution = '';
        if ($expert->position === '-') $expert->position = '';
        if ($expert->education === '-') $expert->education = '';
        if ($expert->expertise_field === '-') $expert->expertise_field = '';
        if ($expert->experience_years === 0) $expert->experience_years = null;

        $ahpPairs = [];
        foreach ($version->assetCategories as $category) {
            $ahpPairs[$category->code] = $pairGenerator->generatePairsForCategory($category);
        }

        $draft = \App\Models\Submission::with([
            'consents',
            'criterionValidations.criterion.assetCategory',
            'pairwiseComparisons.leftCriterion',
            'pairwiseComparisons.rightCriterion',
            'pairwiseComparisons.assetCategory',
            'generalRatings',
            'signature'
        ])->where('questionnaire_version_id', $versionId)
          ->where('expert_id', $expertId)
          ->first();

        return Inertia::render('Respondent/Form', [
            'project' => $version->questionnaire->project,
            'version' => $version,
            'expert' => $expert,
            'ahpPairs' => $ahpPairs,
            'draft' => $draft,
        ]);
    }
}
