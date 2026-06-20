<?php

namespace App\Services\AHP;

use Illuminate\Support\Collection;

class PairGeneratorService
{
    /**
     * Generate all unique pairwise combinations for a given set of items.
     * 
     * @param Collection|array $items
     * @return Collection
     */
    public function generate(Collection|array $items): Collection
    {
        $items = collect($items);
        $pairs = collect();
        $count = $items->count();

        if ($count < 2) {
            return $pairs;
        }

        // Generate combinations (n choose 2)
        for ($i = 0; $i < $count - 1; $i++) {
            for ($j = $i + 1; $j < $count; $j++) {
                $pairs->push([
                    'left' => $items[$i],
                    'right' => $items[$j],
                ]);
            }
        }

        return $pairs;
    }
    public function generatePairsForCategory(\App\Models\AssetCategory $category): array
    {
        $items = $category->criteria;
        $count = $items->count();
        $pairs = [];

        if ($count < 2) {
            return $pairs;
        }

        for ($i = 0; $i < $count - 1; $i++) {
            for ($j = $i + 1; $j < $count; $j++) {
                $pairs[] = [$items[$i], $items[$j]];
            }
        }

        return $pairs;
    }
}
