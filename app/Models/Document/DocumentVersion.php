<?php

namespace App\Models\Document;

use App\Enums\Document\DocumentVersionStatus;
use App\Models\Concerns\Auditable;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

class DocumentVersion extends Model
{
    use Auditable, HasFactory;

    protected $fillable = [
        'document_id',
        'revised_by',
        'reviewed_by',
        'approved_by',
        'version',
        'revision_reason',
        'revision_detail',
        'ai_origin',
        'ai_decision',
        'ai_decision_meta',
        'ai_change_summary',
        'status',
        'reviewed_at',
        'published_at',
        'obsoleted_at',
    ];

    protected $casts = [
        'version' => 'integer',
        'ai_decision_meta' => 'array',
        'status' => DocumentVersionStatus::class,
        'reviewed_at' => 'datetime',
        'published_at' => 'datetime',
        'obsoleted_at' => 'datetime',
    ];

    /** End of the retention of a superseded revision, by its document type */
    public function retentionUntil(): ?Carbon
    {
        $years = $this->document->documentType->retention_years ?? null;

        return $years && $this->obsoleted_at ? $this->obsoleted_at->copy()->addYears($years) : null;
    }

    /** @return BelongsTo<Document, $this> */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function revisedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'revised_by');
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function vectors(): HasMany
    {
        return $this->hasMany(DocumentVersionVector::class);
    }

    public function scorecards(): HasMany
    {
        return $this->hasMany(DocumentScorecard::class)->latest('id');
    }

    /** The newest scorecard that actually scored the version. */
    public function latestScorecard(): HasOne
    {
        return $this->hasOne(DocumentScorecard::class)->where('status', DocumentScorecard::SCORED)->latestOfMany();
    }

    public function readAcknowledgments(): HasMany
    {
        return $this->hasMany(DocumentReadAcknowledgment::class);
    }
}
