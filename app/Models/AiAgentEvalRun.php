<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** One go through an agent's scenarios: against the live agent or its draft, with the totals. */
class AiAgentEvalRun extends Model
{
    public const QUEUED = 'queued';

    public const RUNNING = 'running';

    public const COMPLETED = 'completed';

    public const FAILED = 'failed';

    /** A run with no sign of life for this long is taken as lost. */
    public const LOST_AFTER_MINUTES = 90;

    protected $fillable = [
        'ai_agent_id', 'ai_agent_version_id', 'target', 'draft_hash', 'use_judge', 'status', 'total', 'passed', 'score', 'error', 'started_by_id', 'finished_at',
    ];

    protected $casts = [
        'use_judge' => 'boolean',
        'score' => 'float',
        'finished_at' => 'datetime',
    ];

    public function agent(): BelongsTo
    {
        return $this->belongsTo(AiAgent::class, 'ai_agent_id');
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(AiAgentVersion::class, 'ai_agent_version_id');
    }

    public function startedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'started_by_id');
    }

    public function results(): HasMany
    {
        return $this->hasMany(AiAgentEvalResult::class)->orderBy('id');
    }

    public function isActive(): bool
    {
        return in_array($this->status, [self::QUEUED, self::RUNNING], true);
    }

    /** Marks runs that stopped without finishing (a worker that died) as failed. */
    public static function closeLost(): void
    {
        static::whereIn('status', [self::QUEUED, self::RUNNING])->where('updated_at', '<', now()->subMinutes(self::LOST_AFTER_MINUTES))
            ->update(['status' => self::FAILED, 'error' => 'Değerlendirme beklenmedik bir nedenle durdu.', 'finished_at' => now()]);
    }
}
