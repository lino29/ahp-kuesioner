<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Submission extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $casts = [
        'started_at' => 'datetime',
        'last_saved_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    public function questionnaireVersion(): BelongsTo
    {
        return $this->belongsTo(QuestionnaireVersion::class);
    }

    public function expert(): BelongsTo
    {
        return $this->belongsTo(Expert::class);
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    public function consents(): HasMany
    {
        return $this->hasMany(SubmissionConsent::class);
    }

    public function criterionValidations(): HasMany
    {
        return $this->hasMany(CriterionValidation::class);
    }

    public function pairwiseComparisons(): HasMany
    {
        return $this->hasMany(PairwiseComparison::class);
    }

    public function generalRatings(): HasMany
    {
        return $this->hasMany(GeneralRating::class);
    }

    public function signature(): HasOne
    {
        return $this->hasOne(SubmissionSignature::class);
    }

    public function consistencyResults(): HasMany
    {
        return $this->hasMany(AhpConsistencyResult::class);
    }

    public function individualWeights(): HasMany
    {
        return $this->hasMany(AhpIndividualWeight::class);
    }
}
