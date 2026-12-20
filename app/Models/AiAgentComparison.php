<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One side-by-side trial of an agent (two instruction versions, a draft, or two models) and the winner a
 * person picked. Together these are the agent's preference data: which setup people judge better.
 */
class AiAgentComparison extends Model
{
    protected $fillable = ['ai_agent_id', 'user_id', 'record_id', 'side_a', 'side_b', 'winner', 'reason'];

    protected $casts = ['side_a' => 'array', 'side_b' => 'array'];

    public function agent(): BelongsTo
    {
        return $this->belongsTo(AiAgent::class, 'ai_agent_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
