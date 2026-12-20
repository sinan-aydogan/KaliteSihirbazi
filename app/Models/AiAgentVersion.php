<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One state of an AI agent: what it was told and how it ran. Rows are only ever added, never edited,
 * so a suggestion that points at a version can always be explained.
 */
class AiAgentVersion extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'ai_agent_id', 'version', 'system_instructions', 'ai_provider_id', 'model',
        'temperature', 'top_p', 'max_tokens', 'output_schema', 'tools', 'contexts', 'change_note', 'created_by_id',
    ];

    protected $casts = [
        'temperature' => 'float',
        'top_p' => 'float',
        'max_tokens' => 'integer',
        'contexts' => 'array',
        'output_schema' => 'array',
        'tools' => 'array',
    ];

    public function agent(): BelongsTo
    {
        return $this->belongsTo(AiAgent::class, 'ai_agent_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    /**
     * What the version consists of, in one comparable shape (used to tell whether anything changed).
     *
     * @return array<string, mixed>
     */
    public function content(): array
    {
        return AiAgent::versionContent($this->attributesToArray() + ['contexts' => $this->contexts ?? []]);
    }
}
