<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PairwiseComparison extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $casts = [
        'intensity' => 'integer',
        'numeric_ratio' => 'decimal:5',
    ];

    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    public function assetCategory(): BelongsTo
    {
        return $this->belongsTo(AssetCategory::class);
    }

    public function leftCriterion(): BelongsTo
    {
        return $this->belongsTo(Criterion::class, 'left_criterion_id');
    }

    public function rightCriterion(): BelongsTo
    {
        return $this->belongsTo(Criterion::class, 'right_criterion_id');
    }

    public function preferredCriterion(): BelongsTo
    {
        return $this->belongsTo(Criterion::class, 'preferred_criterion_id');
    }
}
