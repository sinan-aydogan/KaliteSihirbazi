<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * An AI request running in the background. queued -> running -> succeeded | failed | cancelled.
 */
class AiRun extends Model
{
    public const QUEUED = 'queued';

    public const RUNNING = 'running';

    public const SUCCEEDED = 'succeeded';

    public const FAILED = 'failed';

    public const CANCELLED = 'cancelled';

    /** A running job that has not shown a sign of life for this long is considered lost. */
    public const LOST_AFTER_MINUTES = 15;

    protected $fillable = [
        'kind', 'ai_agent_id', 'subject_type', 'subject_id', 'requested_by_id', 'params', 'status',
        'ai_agent_suggestion_id', 'error', 'error_detail', 'cancel_requested_at', 'started_at', 'heartbeat_at', 'finished_at',
    ];

    protected $casts = [
        'params' => 'encrypted:array',
        'error_detail' => 'encrypted',
        'cancel_requested_at' => 'datetime',
        'started_at' => 'datetime',
        'heartbeat_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function isActive(): bool
    {
        return in_array($this->status, [self::QUEUED, self::RUNNING], true);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', [self::QUEUED, self::RUNNING]);
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(AiAgent::class, 'ai_agent_id');
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by_id');
    }

    public function suggestion(): BelongsTo
    {
        return $this->belongsTo(AiAgentSuggestion::class, 'ai_agent_suggestion_id');
    }

    /** Whether the person has asked to stop this run. */
    public function cancelRequested(): bool
    {
        return self::whereKey($this->id)->whereNotNull('cancel_requested_at')->exists();
    }

    public function heartbeat(): void
    {
        self::whereKey($this->id)->update(['heartbeat_at' => now()]);
    }

    /** Ends the run with a failure the person can read; $detail is the service's own error text. */
    public function fail(string $message, ?string $detail = null): void
    {
        $this->update(['status' => self::FAILED, 'error' => mb_substr($message, 0, 250), 'error_detail' => $detail, 'finished_at' => now()]);
    }

    /**
     * Runs that were running but stopped showing signs of life (the server restarted, the worker was
     * killed) can never finish: they become failures instead of "running" forever. Queued runs that
     * nobody picked up for a long time are not touched: the worker may just be busy.
     *
     * @param  bool  $all  close every running run, without waiting (the whole application just started)
     * @return int how many runs were closed
     */
    public static function closeLost(bool $all = false): int
    {
        $lost = self::where('status', self::RUNNING)
            ->when(! $all, fn ($q) => $q->where(fn ($q) => $q->where('heartbeat_at', '<', now()->subMinutes(self::LOST_AFTER_MINUTES))
                ->orWhere(fn ($q) => $q->whereNull('heartbeat_at')->where('started_at', '<', now()->subMinutes(self::LOST_AFTER_MINUTES)))))
            ->get();

        foreach ($lost as $run) {
            $run->fail('Çalışma yarıda kesildi (sunucu yeniden başlatılmış olabilir). Yeniden başlatın.');
        }

        return $lost->count();
    }
}
