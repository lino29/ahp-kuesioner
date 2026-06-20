<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AhpGroupRun extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $casts = [
        'filters' => 'array',
    ];

    public function questionnaireVersion(): BelongsTo
    {
        return $this->belongsTo(QuestionnaireVersion::class);
    }

    public function runByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'run_by_user_id');
    }

    public function groupWeights(): HasMany
    {
        return $this->hasMany(AhpGroupWeight::class);
    }
}
