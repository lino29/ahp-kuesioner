<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AhpGroupWeight extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $casts = [
        'weight' => 'decimal:5',
        'rank' => 'integer',
    ];

    public function groupRun(): BelongsTo
    {
        return $this->belongsTo(AhpGroupRun::class, 'ahp_group_run_id');
    }

    public function criterion(): BelongsTo
    {
        return $this->belongsTo(Criterion::class);
    }
}
