<?php

namespace App\Services\AHP;

class ConsistencyCalculator
{
    /**
     * Standard Random Index (RI) values based on Saaty (1-15 criteria)
     */
    private const RI_VALUES = [
        1 => 0.00, 2 => 0.00, 3 => 0.58, 4 => 0.90, 5 => 1.12, 
        6 => 1.24, 7 => 1.32, 8 => 1.41, 9 => 1.45, 10 => 1.49,
        11 => 1.51, 12 => 1.48, 13 => 1.56, 14 => 1.57, 15 => 1.59
    ];

    /**
     * Calculate Consistency Ratio (CR)
     * 
     * @param array $matrix NxN matrix
     * @param array $weights Array of priority weights
     * @return array [lambda_max, ci, ri, cr]
     */
    public function calculateConsistency(array $matrix, array $weights): array
    {
        $n = count($matrix);
        if ($n <= 2) {
            return [
                'lambda_max' => (float)$n,
                'ci' => 0.0,
                'ri' => 0.0,
                'cr' => 0.0,
            ];
        }

        // Multiply matrix by weights vector
        $weightedSum = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $weightedSum[$i] += $matrix[$i][$j] * $weights[$j];
            }
        }

        // Calculate lambda max
        $lambdaMax = 0.0;
        for ($i = 0; $i < $n; $i++) {
            $lambdaMax += $weightedSum[$i] / $weights[$i];
        }
        $lambdaMax /= $n;

        // Calculate CI
        $ci = ($lambdaMax - $n) / ($n - 1);

        // Get RI
        $ri = self::RI_VALUES[$n] ?? 1.59; // Fallback for very large N

        // Calculate CR
        $cr = $ri == 0 ? 0 : $ci / $ri;

        return [
            'lambda_max' => $lambdaMax,
            'ci' => $ci,
            'ri' => $ri,
            'cr' => $cr,
        ];
    }
}
