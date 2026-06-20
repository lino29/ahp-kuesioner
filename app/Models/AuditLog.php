<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'research_project_id',
        'action',
        'auditable_type',
        'auditable_id',
        'before_data',
        'after_data',
        'ip_hash',
    ];

    protected function casts(): array
    {
        return [
            'before_data' => 'array',
            'after_data' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(ResearchProject::class, 'research_project_id');
    }

    /**
     * Create an audit log entry.
     */
    public static function record(
        string $action,
        ?Model $auditable = null,
        ?int $userId = null,
        ?int $projectId = null,
        ?array $before = null,
        ?array $after = null,
        ?string $ipHash = null,
    ): self {
        return self::create([
            'user_id' => $userId ?? auth()->id(),
            'research_project_id' => $projectId,
            'action' => $action,
            'auditable_type' => $auditable ? $auditable->getMorphClass() : null,
            'auditable_id' => $auditable?->getKey(),
            'before_data' => $before,
            'after_data' => $after,
            'ip_hash' => $ipHash,
        ]);
    }
}
