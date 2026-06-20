<?php

namespace App\Services\AHP;

class GeometricMeanPriorityCalculator
{
    /**
     * Calculate geometric mean for each row and normalize them to get priority weights.
     * 
     * @param array $matrix NxN matrix
     * @return array Array of weights corresponding to the criteria order
     */
    public function calculateWeights(array $matrix): array
    {
        $n = count($matrix);
        if ($n === 0) return [];
        if ($n === 1) return [1.0];

        $geometricMeans = [];
        $sumOfMeans = 0.0;

        for ($i = 0; $i < $n; $i++) {
            $product = 1.0;
            for ($j = 0; $j < $n; $j++) {
                $product *= $matrix[$i][$j];
            }
            $geometricMean = pow($product, 1.0 / $n);
            $geometricMeans[] = $geometricMean;
            $sumOfMeans += $geometricMean;
        }

        $weights = [];
        for ($i = 0; $i < $n; $i++) {
            $weights[] = $geometricMeans[$i] / $sumOfMeans;
        }

        return $weights;
    }
}
