<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** One scenario an agent is checked with: an input and what its answer must and must not contain. */
class AiAgentEvalCase extends Model
{
    protected $fillable = [
        'ai_agent_id', 'title', 'record_id', 'context_text', 'instruction_note', 'must_include', 'must_not_include', 'max_chars', 'judge_criteria', 'is_active',
    ];

    protected $casts = [
        'must_include' => 'array',
        'must_not_include' => 'array',
        'max_chars' => 'integer',
        'is_active' => 'boolean',
    ];

    public function agent(): BelongsTo
    {
        return $this->belongsTo(AiAgent::class, 'ai_agent_id');
    }
}
