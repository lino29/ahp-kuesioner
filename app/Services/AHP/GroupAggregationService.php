<?php

namespace App\Services\AHP;

use App\Models\QuestionnaireVersion;
use App\Models\AhpGroupRun;
use App\Models\AhpGroupWeight;
use Illuminate\Support\Facades\DB;

class GroupAggregationService
{
    protected $weightCalculator;
    protected $consistencyCalculator;

    public function __construct(
        GeometricMeanPriorityCalculator $weightCalculator,
        ConsistencyCalculator $consistencyCalculator
    ) {
        $this->weightCalculator = $weightCalculator;
        $this->consistencyCalculator = $consistencyCalculator;
    }

    public function runAggregation(QuestionnaireVersion $version, int $userId)
    {
        $submissions = $version->submissions()->where('status', 'Submitted')->get();
        if ($submissions->isEmpty()) return null;

        $run = AhpGroupRun::create([
            'questionnaire_version_id' => $version->id,
            'run_by_user_id' => $userId,
            'method' => 'AIJ',
            'algorithm_version' => '1.0'
        ]);

        foreach ($version->assetCategories as $category) {
            $criteria = $category->criteria->sortBy('display_order')->values();
            $n = $criteria->count();
            if ($n === 0) continue;

            $criteriaIds = $criteria->pluck('id')->toArray();
            $idToIndex = array_flip($criteriaIds);

            // Fetch consistent submissions for this category
            $consistentSubmissionIds = DB::table('ahp_consistency_results')
                ->where('asset_category_id', $category->id)
                ->where('is_consistent', true)
                ->whereIn('submission_id', $submissions->pluck('id'))
                ->pluck('submission_id');

            if ($consistentSubmissionIds->isEmpty()) continue;

            // AIJ: Aggregate pairwise matrices using Geometric Mean
            $comparisons = DB::table('pairwise_comparisons')
                ->where('asset_category_id', $category->id)
                ->whereIn('submission_id', $consistentSubmissionIds)
                ->get();

            $groupedComps = [];
            foreach ($comparisons as $comp) {
                $pairKey = $comp->left_criterion_id . '_' . $comp->right_criterion_id;
                $groupedComps[$pairKey][] = (float) $comp->numeric_ratio;
            }

            $aijMatrix = array_fill(0, $n, array_fill(0, $n, 1.0));
            foreach ($groupedComps as $pairKey => $ratios) {
                list($leftId, $rightId) = explode('_', $pairKey);
                $leftIndex = $idToIndex[$leftId] ?? null;
                $rightIndex = $idToIndex[$rightId] ?? null;

                if ($leftIndex !== null && $rightIndex !== null) {
                    $k = count($ratios);
                    $product = array_product($ratios);
                    $aijRatio = pow($product, 1.0 / $k);

                    $aijMatrix[$leftIndex][$rightIndex] = $aijRatio;
                    $aijMatrix[$rightIndex][$leftIndex] = 1.0 / $aijRatio;
                }
            }

            $groupWeights = $this->weightCalculator->calculateWeights($aijMatrix);
            
            $weightsWithKeys = [];
            foreach ($criteria as $index => $criterion) {
                $weightsWithKeys[] = ['id' => $criterion->id, 'weight' => $groupWeights[$index]];
            }
            usort($weightsWithKeys, fn($a, $b) => $b['weight'] <=> $a['weight']);

            $rankMap = [];
            foreach ($weightsWithKeys as $rank => $item) {
                $rankMap[$item['id']] = $rank + 1;
            }

            foreach ($criteria as $index => $criterion) {
                AhpGroupWeight::create([
                    'ahp_group_run_id' => $run->id,
                    'criterion_id' => $criterion->id,
                    'weight' => $groupWeights[$index],
                    'rank' => $rankMap[$criterion->id],
                ]);
            }
        }

        return $run;
    }
}
