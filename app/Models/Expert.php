<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Expert extends Model
{
    use HasFactory;

    protected $fillable = [
        'expert_code',
        'full_name',
        'email',
        'institution',
        'position',
        'education',
        'expertise_field',
        'experience_years',
        'experience_summary',
    ];

    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class);
    }

    public function competencyOptions(): BelongsToMany
    {
        return $this->belongsToMany(CompetencyOption::class, 'expert_competencies')
                    ->withPivot('other_text')
                    ->withTimestamps();
    }
}
