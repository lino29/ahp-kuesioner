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

    public function resetData(QuestionnaireVersion $version)
    {
        DB::transaction(function () use ($version) {
            Submission::where('questionnaire_version_id', $version->id)->delete();
            AhpGroupRun::where('questionnaire_version_id', $version->id)->delete();
        });

        return back()->with('success', 'Seluruh data responden untuk versi ini telah dihapus beserta hasil agregasinya.');
    }

    public function backupData(QuestionnaireVersion $version)
    {
        $submissions = Submission::with([
            'expert', 
            'consents', 
            'criterionValidations', 
            'pairwiseComparisons', 
            'generalRatings', 
            'signature',
            'consistencyResults',
            'individualWeights'
        ])->where('questionnaire_version_id', $version->id)->get();

        $backup = [
            'version_number' => $version->version_number,
            'questionnaire_version_id' => $version->id,
            'timestamp' => now()->toIso8601String(),
            'submissions' => $submissions->toArray()
        ];

        $filename = 'backup_kuesioner_v' . $version->version_number . '_' . date('Ymd_His') . '.json';
        
        return response()->streamDownload(function () use ($backup) {
            echo json_encode($backup, JSON_PRETTY_PRINT);
        }, $filename, ['Content-Type' => 'application/json']);
    }

    public function restoreData(Request $request, QuestionnaireVersion $version)
    {
        $request->validate([
            'backup_file' => 'required|file'
        ]);

        $json = file_get_contents($request->file('backup_file')->getRealPath());
        $data = json_decode($json, true);

        if (!isset($data['submissions']) || !is_array($data['submissions'])) {
            return back()->with('error', 'Format file backup tidak valid.');
        }

        DB::transaction(function () use ($data, $version) {
            foreach ($data['submissions'] as $subData) {
                // Cari atau buat Expert
                $expertData = $subData['expert'];
                $expert = \App\Models\Expert::firstOrCreate(
                    ['email' => $expertData['email']],
                    \Illuminate\Support\Arr::except($expertData, ['id', 'created_at', 'updated_at'])
                );

                // Buat Submission
                $submission = new Submission(\Illuminate\Support\Arr::except($subData, [
                    'id', 'expert_id', 'questionnaire_version_id', 'expert', 
                    'consents', 'criterion_validations', 'pairwise_comparisons', 
                    'general_ratings', 'signature', 'consistency_results', 'individual_weights'
                ]));
                $submission->expert_id = $expert->id;
                $submission->questionnaire_version_id = $version->id;
                $submission->save();

                // Restore Relasi
                if (isset($subData['consents'])) {
                    foreach ($subData['consents'] as $rel) {
                        $submission->consents()->create(\Illuminate\Support\Arr::except($rel, ['id', 'submission_id', 'created_at', 'updated_at']));
                    }
                }
                if (isset($subData['criterion_validations'])) {
                    foreach ($subData['criterion_validations'] as $rel) {
                        $submission->criterionValidations()->create(\Illuminate\Support\Arr::except($rel, ['id', 'submission_id', 'created_at', 'updated_at']));
                    }
                }
                if (isset($subData['pairwise_comparisons'])) {
                    foreach ($subData['pairwise_comparisons'] as $rel) {
                        $submission->pairwiseComparisons()->create(\Illuminate\Support\Arr::except($rel, ['id', 'submission_id', 'created_at', 'updated_at']));
                    }
                }
                if (isset($subData['general_ratings'])) {
                    foreach ($subData['general_ratings'] as $rel) {
                        $submission->generalRatings()->create(\Illuminate\Support\Arr::except($rel, ['id', 'submission_id', 'created_at', 'updated_at']));
                    }
                }
                if (isset($subData['signature']) && $subData['signature']) {
                    $submission->signature()->create(\Illuminate\Support\Arr::except($subData['signature'], ['id', 'submission_id', 'created_at', 'updated_at']));
                }
                if (isset($subData['consistency_results'])) {
                    foreach ($subData['consistency_results'] as $rel) {
                        $submission->consistencyResults()->create(\Illuminate\Support\Arr::except($rel, ['id', 'submission_id', 'created_at', 'updated_at']));
                    }
                }
                if (isset($subData['individual_weights'])) {
                    foreach ($subData['individual_weights'] as $rel) {
                        $submission->individualWeights()->create(\Illuminate\Support\Arr::except($rel, ['id', 'submission_id', 'created_at', 'updated_at']));
                    }
                }
            }
        });

        return back()->with('success', 'Data kuesioner berhasil direstore.');
    }
}
