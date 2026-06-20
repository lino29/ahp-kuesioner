<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuestionnaireVersion;
use App\Models\AhpGroupRun;
use App\Models\Submission;
use App\Services\AHP\GroupAggregationService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function show(QuestionnaireVersion $version)
    {
        $version->load('questionnaire.project', 'assetCategories.criteria');

        // Respondent Stats
        $totalSubmissions = Submission::where('questionnaire_version_id', $version->id)->count();
        $submittedCount = Submission::where('questionnaire_version_id', $version->id)->where('status', 'Submitted')->count();
        $draftCount = $totalSubmissions - $submittedCount;

        // Fetch latest AhpGroupRun
        $latestRun = AhpGroupRun::with('groupWeights.criterion.assetCategory')
            ->where('questionnaire_version_id', $version->id)
            ->latest()
            ->first();

        $groupWeights = [];
        if ($latestRun) {
            foreach ($latestRun->groupWeights as $gw) {
                $catId = $gw->criterion->asset_category_id;
                $groupWeights[$catId][] = [
                    'criterion_name' => $gw->criterion->name,
                    'criterion_code' => $gw->criterion->code,
                    'weight' => (float) $gw->weight,
                    'rank' => $gw->rank,
                ];
            }
        }

        // Just sorting the internal arrays by rank
        foreach ($groupWeights as $catId => &$items) {
            usort($items, fn($a, $b) => $a['rank'] <=> $b['rank']);
        }

        // Fetch respondents to show signatures
        $submissionsList = Submission::with('expert', 'signature')
            ->where('questionnaire_version_id', $version->id)
            ->get()
            ->map(function ($s) {
                return [
                    'id' => $s->id,
                    'name' => $s->expert->full_name,
                    'status' => $s->status,
                    'signature_image' => $s->signature ? $s->signature->signature_image_base64 : null,
                ];
            });

        return Inertia::render('Admin/Questionnaires/Versions/Dashboard', [
            'project' => $version->questionnaire->project,
            'questionnaire' => $version->questionnaire,
            'version' => [
                'id' => $version->id,
                'version_number' => $version->version_number,
                'status' => $version->status,
            ],
            'stats' => [
                'total' => $totalSubmissions,
                'submitted' => $submittedCount,
                'draft' => $draftCount,
            ],
            'latestRun' => $latestRun ? [
                'id' => $latestRun->id,
                'created_at' => $latestRun->created_at->format('Y-m-d H:i:s'),
                'method' => $latestRun->method,
            ] : null,
            'groupWeights' => $groupWeights,
            'assetCategories' => $version->assetCategories,
            'respondents' => $submissionsList,
        ]);
    }

    public function runAggregation(Request $request, QuestionnaireVersion $version, GroupAggregationService $aggregationService)
    {
        $run = $aggregationService->runAggregation($version, $request->user()->id);

        if (!$run) {
            return back()->with('error', 'Tidak ada data kuesioner yang disubmit untuk diagregasi.');
        }

        return back()->with('success', 'Agregasi AIJ berhasil dijalankan.');
    }

    public function showSubmission(QuestionnaireVersion $version, Submission $submission)
    {
        if ($submission->questionnaire_version_id !== $version->id) {
            abort(404);
        }

        $submission->load([
            'expert', 
            'signature', 
            'consistencyResults.assetCategory', 
            'individualWeights.criterion.assetCategory'
        ]);

        $individualWeights = [];
        foreach ($submission->individualWeights as $iw) {
            $catId = $iw->criterion->asset_category_id;
            $individualWeights[$catId][] = [
                'criterion_name' => $iw->criterion->name,
                'criterion_code' => $iw->criterion->code,
                'weight' => (float) $iw->weight,
                'rank' => $iw->rank,
            ];
        }

        foreach ($individualWeights as $catId => &$items) {
            usort($items, fn($a, $b) => $a['rank'] <=> $b['rank']);
        }

        return Inertia::render('Admin/Questionnaires/Versions/SubmissionResult', [
            'version' => [
                'id' => $version->id,
                'version_number' => $version->version_number,
                'public_title' => $version->public_title,
            ],
            'submission' => [
                'id' => $submission->id,
                'status' => $submission->status,
                'submitted_at' => $submission->submitted_at ? $submission->submitted_at->format('Y-m-d H:i:s') : null,
                'expert' => [
                    'name' => $submission->expert->full_name,
                    'institution' => $submission->expert->institution,
                    'position' => $submission->expert->position,
                ],
                'signature_image' => $submission->signature ? $submission->signature->signature_image_base64 : null,
            ],
            'consistencyResults' => $submission->consistencyResults->map(function ($cr) {
                return [
                    'category_name' => $cr->assetCategory->name,
                    'cr' => (float) $cr->cr,
                    'is_consistent' => $cr->is_consistent,
                ];
            }),
            'individualWeights' => $individualWeights,
            'assetCategories' => $version->assetCategories,
        ]);
    }
}
