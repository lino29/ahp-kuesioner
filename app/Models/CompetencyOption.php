<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompetencyOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
    ];

    public function experts(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Expert::class, 'expert_competencies')
                    ->withPivot('other_text')
                    ->withTimestamps();
    }
}
