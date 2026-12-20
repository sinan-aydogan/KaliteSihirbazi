<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiAgentContext extends Model
{
    use HasFactory;

    protected $fillable = [
        'ai_agent_id',
        'type',
        'title',
        'content',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        // memory and knowledge are part of what an agent is, so changing them makes a new agent version
        $record = fn (AiAgentContext $context) => $context->agent?->snapshot();
        static::saved($record);
        static::deleted($record);

        // the audit trail notes that memory/knowledge changed (which entry, never its content)
        $audit = fn (string $change) => fn (AiAgentContext $context) => $context->agent && AuditLog::record($context->agent, 'context_changed', null, ['change' => $change, 'type' => $context->type, 'title' => $context->title]);
        static::created($audit('created'));
        static::updated($audit('updated'));
        static::deleted($audit('deleted'));
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(AiAgent::class, 'ai_agent_id');
    }
}
