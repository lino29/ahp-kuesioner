<?php

namespace App\Services\AHP;

use App\Models\AssetCategory;
use App\Models\Criterion;
use Illuminate\Support\Collection;

class PairwiseMatrixBuilder
{
    /**
     * Build an NxN matrix from pairwise comparisons
     * 
     * @param Collection $criteria Collection of Criterion models (sorted)
     * @param Collection $comparisons Collection of PairwiseComparison models
     * @return array NxN float matrix
     */
    public function buildMatrix(Collection $criteria, Collection $comparisons): array
    {
        $n = $criteria->count();
        $matrix = array_fill(0, $n, array_fill(0, $n, 1.0));
        
        $criteriaIds = $criteria->pluck('id')->toArray();
        $idToIndex = array_flip($criteriaIds);

        foreach ($comparisons as $comp) {
            $leftIndex = $idToIndex[$comp->left_criterion_id] ?? null;
            $rightIndex = $idToIndex[$comp->right_criterion_id] ?? null;

            if ($leftIndex !== null && $rightIndex !== null) {
                // If numeric_ratio is left relative to right
                $ratio = (float) $comp->numeric_ratio;
                $matrix[$leftIndex][$rightIndex] = $ratio;
                $matrix[$rightIndex][$leftIndex] = 1.0 / $ratio;
            }
        }

        return $matrix;
    }
}
