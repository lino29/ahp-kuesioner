<?php

namespace App\Http\Controllers\Respondent;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use App\Models\SubmissionConsent;
use App\Models\CriterionValidation;
use App\Models\PairwiseComparison;
use App\Models\GeneralRating;
use App\Models\SubmissionSignature;
use App\Models\QuestionnaireVersion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SubmissionController extends Controller
{
    public function autosave(Request $request)
    {
        $versionId = $request->session()->get('respondent_version_id');
        $expertId = $request->session()->get('respondent_expert_id');
        $invitationId = $request->session()->get('respondent_invitation_id');

        if (!$versionId || !$expertId) {
            return response()->json(['error' => 'Sesi tidak valid.'], 403);
        }

        $data = $request->input('state');
        $currentStep = $request->input('currentStep');
        $progress = $request->input('progressPercent');
        $clientLockVersion = $request->input('lockVersion', 1);

        try {
            DB::beginTransaction();

            $submission = Submission::firstOrCreate(
                [
                    'questionnaire_version_id' => $versionId,
                    'expert_id' => $expertId,
                ],
                [
                    'invitation_id' => $invitationId,
                    'status' => 'Draft',
                    'current_step' => $currentStep,
                    'progress_percent' => $progress,
                    'lock_version' => 1,
                    'started_at' => now(),
                    'last_saved_at' => now(),
                ]
            );

            // Optimistic Locking check
            if (!$submission->wasRecentlyCreated && $submission->lock_version > $clientLockVersion) {
                DB::rollBack();
                return response()->json([
                    'error' => 'Konflik versi: Data di server lebih baru. Harap muat ulang halaman.',
                    'conflict' => true
                ], 409);
            }

            // Update submission metadata
            $submission->update([
                'current_step' => $currentStep,
                'progress_percent' => $progress,
                'last_saved_at' => now(),
                'lock_version' => $submission->lock_version + 1,
            ]);

            // Update Expert Profile
            if (isset($data['profil'])) {
                $expert = \App\Models\Expert::find($expertId);
                if ($expert) {
                    $expert->update([
                        'full_name' => $data['profil']['nama'] ?? $expert->full_name,
                        'institution' => $data['profil']['instansi'] ?? $expert->institution,
                        'position' => $data['profil']['jabatan'] ?? $expert->position,
                        'education' => $data['profil']['pendidikan'] ?? $expert->education,
                        'expertise_field' => $data['profil']['bidang'] ?? $expert->expertise_field,
                        'experience_years' => $data['profil']['lama'] ?? $expert->experience_years,
                        'experience_summary' => $data['profil']['pengalaman'] ?? $expert->experience_summary,
                    ]);
                }
            }

            // Save Consents
            if (isset($data['persetujuan']['checks'])) {
                $version = QuestionnaireVersion::with('consentItems')->find($versionId);
                foreach ($version->consentItems as $index => $item) {
                    $accepted = $data['persetujuan']['checks'][$index] ?? false;
                    SubmissionConsent::updateOrCreate(
                        ['submission_id' => $submission->id, 'consent_item_id' => $item->id],
                        ['accepted' => $accepted]
                    );
                }
            }

            // Save Validations
            if (isset($data['validasi'])) {
                foreach ($data['validasi'] as $catCode => $catData) {
                    foreach ($catData['items'] as $critCode => $valData) {
                        if (!empty($valData['rel'])) {
                            // Find criterion id by code. For simplicity, we assume we can fetch it, 
                            // but in a real app we'd map codes to IDs.
                            // Let's rely on the DB to have the correct criteria codes.
                            $criterion = DB::table('criteria')
                                ->join('asset_categories', 'criteria.asset_category_id', '=', 'asset_categories.id')
                                ->where('asset_categories.questionnaire_version_id', $versionId)
                                ->where('criteria.code', $critCode)
                                ->select('criteria.id')
                                ->first();

                            if ($criterion) {
                                CriterionValidation::updateOrCreate(
                                    ['submission_id' => $submission->id, 'criterion_id' => $criterion->id],
                                    [
                                        'relevance_code' => $valData['rel'],
                                        'suggestion' => $valData['saran'] ?? null
                                    ]
                                );
                            }
                        }
                    }
                }
            }

            // Save Pairwise Comparisons
            if (isset($data['perbandingan'])) {
                foreach ($data['perbandingan'] as $catCode => $catData) {
                    $catId = DB::table('asset_categories')
                        ->where('questionnaire_version_id', $versionId)
                        ->where('code', $catCode)
                        ->value('id');

                    if (!$catId) continue;

                    foreach ($catData['pairs'] as $pairKey => $sliderValue) {
                        if ($sliderValue === null) continue;

                        list($leftCode, $rightCode) = explode('__', $pairKey);
                        
                        $leftId = DB::table('criteria')->where('asset_category_id', $catId)->where('code', $leftCode)->value('id');
                        $rightId = DB::table('criteria')->where('asset_category_id', $catId)->where('code', $rightCode)->value('id');

                        if (!$leftId || !$rightId) continue;

                        // AHP Logic: 
                        // sliderValue is -8 to 8
                        // 0 = Equal (1)
                        // < 0 = Left preferred (intensity = abs(sliderValue) + 1)
                        // > 0 = Right preferred (intensity = abs(sliderValue) + 1)
                        $intensity = abs($sliderValue) + 1;
                        $preferredId = null;
                        $numericRatio = 1.0;

                        if ($sliderValue < 0) {
                            $preferredId = $leftId;
                            $numericRatio = (float)$intensity;
                        } elseif ($sliderValue > 0) {
                            $preferredId = $rightId;
                            $numericRatio = 1.0 / (float)$intensity;
                        }

                        PairwiseComparison::updateOrCreate(
                            [
                                'submission_id' => $submission->id,
                                'asset_category_id' => $catId,
                                'left_criterion_id' => $leftId,
                                'right_criterion_id' => $rightId,
                            ],
                            [
                                'preferred_criterion_id' => $preferredId,
                                'intensity' => $intensity,
                                'numeric_ratio' => $numericRatio,
                                'note' => null, // Optional note could be added
                            ]
                        );
                    }
                }
            }

            // Save General Ratings
            if (isset($data['umum']['items'])) {
                foreach ($data['umum']['items'] as $stmtId => $rating) {
                    if ($rating !== null) {
                        GeneralRating::updateOrCreate(
                            ['submission_id' => $submission->id, 'general_statement_id' => $stmtId],
                            ['rating' => $rating]
                        );
                    }
                }
            }

            // Save Signature
            if (isset($data['persetujuan']['ttd']) || isset($data['konfirmasi']['ttd']) || isset($data['persetujuan']['ttd_base64']) || isset($data['konfirmasi']['ttd_base64'])) {
                // For simplicity, just combining them into one signature record
                $name = $data['konfirmasi']['nama'] ?: ($data['persetujuan']['nama'] ?? '');
                $ttd = $data['konfirmasi']['ttd'] ?: ($data['persetujuan']['ttd'] ?? '');
                $ttdBase64 = $data['konfirmasi']['ttd_base64'] ?? ($data['persetujuan']['ttd_base64'] ?? null);
                
                if (!empty($name) && (!empty($ttd) || !empty($ttdBase64))) {
                    SubmissionSignature::updateOrCreate(
                        ['submission_id' => $submission->id],
                        [
                            'signer_name' => $name,
                            'place_text' => $data['konfirmasi']['tempatTanggal'] ?? null,
                            'signed_date' => now()->toDateString(),
                            'signature_type' => !empty($ttdBase64) ? 'digital' : 'text',
                            'signature_image_base64' => $ttdBase64,
                            'consent_version_hash' => !empty($ttd) ? hash('sha256', $ttd) : null,
                        ]
                    );
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'lock_version' => $submission->lock_version,
                'saved_at' => $submission->last_saved_at->toIso8601String()
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Gagal menyimpan draf.', 'msg' => $e->getMessage()], 500);
        }
    }

    public function submit(Request $request, \App\Services\AHP\AhpResultService $ahpService)
    {
        $versionId = $request->session()->get('respondent_version_id');
        $expertId = $request->session()->get('respondent_expert_id');

        $submission = Submission::where('questionnaire_version_id', $versionId)
            ->where('expert_id', $expertId)
            ->first();

        if (!$submission) {
            return response()->json(['error' => 'Data tidak ditemukan.'], 404);
        }

        if ($submission->status === 'Submitted') {
            return response()->json(['message' => 'Sudah disubmit sebelumnya.']);
        }

        try {
            DB::beginTransaction();

            // Calculate AHP
            $ahpService->processSubmission($submission);

            // Generate checksum from related data (simplified)
            $checksum = hash('sha256', $submission->id . $submission->last_saved_at);

            $submission->update([
                'status' => 'Submitted',
                'submitted_at' => now(),
                'final_checksum' => $checksum,
            ]);

            DB::commit();
            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Gagal memproses final submit.', 'msg' => $e->getMessage()], 500);
        }
    }
}
