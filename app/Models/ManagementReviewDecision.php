<?php

namespace App\Models;

use App\Enums\Quality\ReviewDecisionCategory;
use App\Enums\Quality\ReviewDecisionStatus;
use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A decision or action from a management review (ISO 9001 9.3.3), tracked to completion.
 *
 * @property ReviewDecisionCategory $category
 * @property ReviewDecisionStatus $status
 * @property Carbon|null $due_date
 * @property Carbon|null $completed_at
 */
class ManagementReviewDecision extends Model
{
    use Auditable;

    protected $fillable = [
        'management_review_id', 'category', 'description', 'responsible_id', 'due_date', 'status', 'result', 'completed_at', 'capa_id',
    ];

    protected function casts(): array
    {
        return [
            'category' => ReviewDecisionCategory::class,
            'status' => ReviewDecisionStatus::class,
            'due_date' => 'date',
            'completed_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<ManagementReview, $this> */
    public function review(): BelongsTo
    {
        return $this->belongsTo(ManagementReview::class, 'management_review_id');
    }

    /** @return BelongsTo<User, $this> */
    public function responsible(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_id');
    }

    /** @return BelongsTo<Capa, $this> */
    public function capa(): BelongsTo
    {
        return $this->belongsTo(Capa::class);
    }
}
