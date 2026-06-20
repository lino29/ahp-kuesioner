<?php

namespace App\Models;

use App\Enums\InvitationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'questionnaire_version_id',
        'expert_id',
        'token_hash',
        'assigned_category_ids',
        'status',
        'sent_at',
        'expires_at',
        'opened_at',
        'revoked_at',
    ];

    protected function casts(): array
    {
        return [
            'assigned_category_ids' => 'array',
            'status' => InvitationStatus::class,
            'sent_at' => 'datetime',
            'expires_at' => 'datetime',
            'opened_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function expert(): BelongsTo
    {
        return $this->belongsTo(Expert::class);
    }

    public function questionnaireVersion(): BelongsTo
    {
        return $this->belongsTo(QuestionnaireVersion::class);
    }
}
