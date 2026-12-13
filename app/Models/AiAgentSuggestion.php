<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AiAgentSuggestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'ai_agent_id',
        'suggestable_type',
        'suggestable_id',
        'requested_by_id',
        'instruction_note',
        'target_fields',
        'applied_fields',
        'response_text',
        'conversation_id',
        'prompt_tokens',
        'completion_tokens',
        'estimated_cost',
        'feedback',
    ];

    protected $casts = [
        'target_fields' => 'array',
        'applied_fields' => 'array',
        'prompt_tokens' => 'integer',
        'completion_tokens' => 'integer',
        'estimated_cost' => 'decimal:4',
    ];

    public function agent(): BelongsTo
    {
        return $this->belongsTo(AiAgent::class, 'ai_agent_id');
    }

    public function suggestable(): MorphTo
    {
        return $this->morphTo();
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by_id');
    }
}
