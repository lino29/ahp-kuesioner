<?php

namespace App\Services\AHP;

use App\Models\Submission;
use App\Models\AssetCategory;
use App\Models\AhpIndividualWeight;
use App\Models\AhpConsistencyResult;

class AhpResultService
{
    protected $matrixBuilder;
    protected $weightCalculator;
    protected $consistencyCalculator;

    public function __construct(
        PairwiseMatrixBuilder $matrixBuilder,
        GeometricMeanPriorityCalculator $weightCalculator,
        ConsistencyCalculator $consistencyCalculator
    ) {
        $this->matrixBuilder = $matrixBuilder;
        $this->weightCalculator = $weightCalculator;
        $this->consistencyCalculator = $consistencyCalculator;
    }

    /**
     * Calculate and store AHP results for a single submission
     */
    public function processSubmission(Submission $submission)
    {
        $submission->load(['questionnaireVersion.assetCategories.criteria', 'pairwiseComparisons']);
        
        $crThreshold = $submission->questionnaireVersion->questionnaire->project->cr_threshold ?? 0.1;

        foreach ($submission->questionnaireVersion->assetCategories as $category) {
            $criteria = $category->criteria->sortBy('display_order')->values();
            $comparisons = $submission->pairwiseComparisons->where('asset_category_id', $category->id);

            if ($criteria->isEmpty()) continue;

            $matrix = $this->matrixBuilder->buildMatrix($criteria, $comparisons);
            $weights = $this->weightCalculator->calculateWeights($matrix);
            $consistency = $this->consistencyCalculator->calculateConsistency($matrix, $weights);

            // Store weights
            foreach ($criteria as $index => $criterion) {
                AhpIndividualWeight::updateOrCreate(
                    ['submission_id' => $submission->id, 'criterion_id' => $criterion->id],
                    ['weight' => $weights[$index]]
                );
            }

            // Store consistency
            AhpConsistencyResult::updateOrCreate(
                ['submission_id' => $submission->id, 'asset_category_id' => $category->id],
                [
                    'lambda_max' => $consistency['lambda_max'],
                    'ci' => $consistency['ci'],
                    'ri' => $consistency['ri'],
                    'cr' => $consistency['cr'],
                    'is_consistent' => $consistency['cr'] <= $crThreshold,
                ]
            );
        }
    }
}
