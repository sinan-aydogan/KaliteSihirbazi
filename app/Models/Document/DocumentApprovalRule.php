<?php

namespace App\Models\Document;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A rule set that decides what happens to a document version once it is scored: only show the score to the
 * human reviewer ("suggest"), or approve it by itself when every condition holds ("auto_approve").
 */
class DocumentApprovalRule extends Model
{
    use Auditable, SoftDeletes;

    public const SUGGEST = 'suggest';

    public const AUTO_APPROVE = 'auto_approve';

    public const MODES = [self::SUGGEST, self::AUTO_APPROVE];

    protected $fillable = [
        'name', 'description', 'document_type_id', 'document_criteria_set_id', 'mode', 'min_score', 'return_below', 'max_critical_findings',
        'require_mandatory', 'only_revisions', 'max_change_percent', 'min_human_approvals', 'priority', 'is_active', 'created_by',
    ];

    protected $casts = [
        'min_score' => 'integer',
        'return_below' => 'integer',
        'max_critical_findings' => 'integer',
        'require_mandatory' => 'boolean',
        'only_revisions' => 'boolean',
        'max_change_percent' => 'integer',
        'min_human_approvals' => 'integer',
        'priority' => 'integer',
        'is_active' => 'boolean',
    ];

    public function documentType(): BelongsTo
    {
        return $this->belongsTo(DocumentType::class);
    }

    public function criteriaSet(): BelongsTo
    {
        return $this->belongsTo(DocumentCriteriaSet::class, 'document_criteria_set_id');
    }

    /** The active rule sets that apply to the type: its own first, then the general ones; within those by priority. */
    public function scopeFor(Builder $query, ?int $documentTypeId): Builder
    {
        return $query->where('is_active', true)
            ->where(fn (Builder $q) => $q->whereNull('document_type_id')->when($documentTypeId, fn (Builder $q) => $q->orWhere('document_type_id', $documentTypeId)))
            ->orderByRaw('document_type_id IS NULL')
            ->orderByDesc('priority')
            ->orderBy('id');
    }

    public function autoApproves(): bool
    {
        return $this->mode === self::AUTO_APPROVE;
    }
}
