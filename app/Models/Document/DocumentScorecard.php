<?php

namespace App\Models\Document;

use App\Models\AiAgent;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** What the review agent made of one document version, as a snapshot of the criteria it was scored against. */
class DocumentScorecard extends Model
{
    public const PENDING = 'pending';

    public const SCORED = 'scored';

    public const FAILED = 'failed';

    protected $fillable = [
        'document_version_id', 'document_criteria_set_id', 'set_version', 'pass_score', 'criteria', 'scores', 'total_score', 'passed',
        'failed_mandatory', 'critical_findings', 'summary', 'text_truncated', 'change_percent', 'similar_documents', 'status', 'error', 'ai_agent_id', 'ai_agent_suggestion_id',
        'provider', 'model', 'requested_by',
    ];

    protected $casts = [
        'criteria' => 'array',
        'scores' => 'array',
        'failed_mandatory' => 'array',
        'critical_findings' => 'array',
        'total_score' => 'float',
        'passed' => 'boolean',
        'text_truncated' => 'boolean',
        'similar_documents' => 'array',
        'change_percent' => 'integer',
        'set_version' => 'integer',
        'pass_score' => 'integer',
    ];

    public function version(): BelongsTo
    {
        return $this->belongsTo(DocumentVersion::class, 'document_version_id');
    }

    public function criteriaSet(): BelongsTo
    {
        return $this->belongsTo(DocumentCriteriaSet::class, 'document_criteria_set_id');
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(AiAgent::class, 'ai_agent_id');
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function isScored(): bool
    {
        return $this->status === self::SCORED;
    }
}
