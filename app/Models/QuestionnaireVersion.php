<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionnaireVersion extends Model
{
    use HasFactory;

    protected $fillable = [
        'questionnaire_id',
        'version_number',
        'status',
        'public_title',
        'introduction',
        'estimated_minutes',
        'published_at',
        'archived_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => \App\Enums\QuestionnaireVersionStatus::class,
            'published_at' => 'datetime',
            'archived_at' => 'datetime',
        ];
    }

    public function questionnaire(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Questionnaire::class);
    }

    public function categories(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(AssetCategory::class);
    }

    public function assetCategories(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(AssetCategory::class);
    }

    public function consentItems(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ConsentItem::class);
    }

    public function generalStatements(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(GeneralStatement::class);
    }

    public function invitations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Invitation::class);
    }

    public function submissions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Submission::class);
    }
}
