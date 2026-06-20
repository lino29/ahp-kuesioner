<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GeneralRating extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    public function generalStatement(): BelongsTo
    {
        return $this->belongsTo(GeneralStatement::class);
    }
}
