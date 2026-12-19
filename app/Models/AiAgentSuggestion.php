<?php

namespace App\Models;

use App\Casts\EncryptedText;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AiAgentSuggestion extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'ai_agent_id',
        'suggestable_type',
        'suggestable_id',
        'requested_by_id',
        'instruction_note',
        'target_fields',
        'applied_fields',
        'meta',
        'response_text',
        'conversation_id',
        'prompt_tokens',
        'completion_tokens',
        'estimated_cost',
        'feedback',
    ];

    protected $casts = [
        // May carry candidate data (KVKK): unreadable if the database leaks without the app key
        'response_text' => EncryptedText::class,
        'instruction_note' => EncryptedText::class,
        'target_fields' => 'array',
        'applied_fields' => 'array',
        'meta' => 'array',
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
