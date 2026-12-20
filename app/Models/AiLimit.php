<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A monthly ceiling on AI use (requests, tokens and/or estimated cost) for the whole system, one service,
 * one agent or one user. Usage is counted from the usage records of the current calendar month.
 */
class AiLimit extends Model
{
    use Auditable;

    public const SCOPES = ['global', 'provider', 'agent', 'user'];

    protected $fillable = [
        'scope', 'scope_id', 'max_requests', 'max_tokens', 'max_cost', 'warn_percent', 'block_at_limit',
        'boost_percent', 'boost_until', 'note', 'is_active', 'created_by_id',
    ];

    protected $casts = [
        'max_cost' => 'float',
        'block_at_limit' => 'boolean',
        'is_active' => 'boolean',
        'boost_until' => 'datetime',
    ];

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function boosted(): bool
    {
        return $this->boost_percent && $this->boost_until && $this->boost_until->isFuture();
    }

    /** The ceiling in force: the set one, raised while a temporary boost lasts. */
    public function effective(string $metric): int|float|null
    {
        $max = $this->{"max_{$metric}"};

        if ($max === null) {
            return null;
        }

        return $this->boosted() ? $max * (100 + $this->boost_percent) / 100 : $max;
    }

    /** What this month's records add up to for the limit's scope. @return array{requests: int, tokens: int, cost: float} */
    public function used(): array
    {
        $query = AiUsageEvent::where('status', 'success')->where('created_at', '>=', now()->startOfMonth());

        match ($this->scope) {
            'provider' => $query->where('ai_provider_id', $this->scope_id),
            'agent' => $query->where('ai_agent_id', $this->scope_id),
            'user' => $query->where('user_id', $this->scope_id),
            default => null,
        };

        $row = $query->selectRaw('count(*) as requests, coalesce(sum(coalesce(prompt_tokens,0) + coalesce(completion_tokens,0)),0) as tokens, coalesce(sum(estimated_cost),0) as cost')->first();

        return ['requests' => (int) $row->requests, 'tokens' => (int) $row->tokens, 'cost' => (float) $row->cost];
    }

    /**
     * How far along the limit is: the highest used/ceiling ratio among the metrics that are set (1.0 = reached).
     *
     * @param  array{requests: int, tokens: int, cost: float}|null  $used
     */
    public function ratio(?array $used = null): float
    {
        $used ??= $this->used();
        $ratios = [];

        foreach (['requests', 'tokens', 'cost'] as $metric) {
            $max = $this->effective($metric);

            if ($max !== null && $max > 0) {
                $ratios[] = $used[$metric] / $max;
            } elseif ($max !== null) {
                $ratios[] = 1.0; // a ceiling of zero is always reached
            }
        }

        return $ratios === [] ? 0.0 : max($ratios);
    }

    /** Where the limit stands: ok, warn (past the warning point), full (reached). */
    public function state(?array $used = null): string
    {
        $ratio = $this->ratio($used);

        return $ratio >= 1 ? 'full' : ($ratio >= $this->warn_percent / 100 ? 'warn' : 'ok');
    }

    /** A short name for who or what the limit applies to. */
    public function targetLabel(): string
    {
        return match ($this->scope) {
            'provider' => AiProvider::find($this->scope_id)?->name ?? "#{$this->scope_id}",
            'agent' => AiAgent::find($this->scope_id)?->name ?? "#{$this->scope_id}",
            'user' => User::find($this->scope_id)?->name ?? "#{$this->scope_id}",
            default => 'Tüm sistem',
        };
    }
}
