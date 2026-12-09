<?php

namespace App\Models;

use App\Enums\Quality\ManagementReviewStatus;
use App\Models\Concerns\Auditable;
use App\Traits\HasSequentialCode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * A management review meeting (ISO 9001 9.3): collected inputs, comments, decisions.
 *
 * @property Carbon $review_date
 * @property Carbon $period_start
 * @property Carbon $period_end
 * @property ManagementReviewStatus $status
 * @property array<string, mixed>|null $inputs
 * @property array<string, string>|null $input_notes
 * @property Carbon|null $inputs_collected_at
 * @property Carbon|null $completed_at
 */
class ManagementReview extends Model
{
    use Auditable, HasSequentialCode;

    protected $fillable = [
        'code', 'title', 'review_date', 'period_start', 'period_end', 'chair_id', 'status',
        'inputs', 'inputs_collected_at', 'input_notes', 'conclusion', 'completed_at', 'completed_by_id',
    ];

    protected function casts(): array
    {
        return [
            'review_date' => 'date',
            'period_start' => 'date',
            'period_end' => 'date',
            'status' => ManagementReviewStatus::class,
            'inputs' => 'array',
            'inputs_collected_at' => 'datetime',
            'input_notes' => 'array',
            'completed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (ManagementReview $review) {
            $review->code ??= static::nextSequentialCode('YGG');
        });
    }

    public function isCompleted(): bool
    {
        return $this->status === ManagementReviewStatus::Completed;
    }

    /** @return BelongsTo<User, $this> */
    public function chair(): BelongsTo
    {
        return $this->belongsTo(User::class, 'chair_id');
    }

    /** @return BelongsTo<User, $this> */
    public function completedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by_id');
    }

    /** @return BelongsToMany<User, $this> */
    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'management_review_participants');
    }

    /** @return HasMany<ManagementReviewDecision, $this> */
    public function decisions(): HasMany
    {
        return $this->hasMany(ManagementReviewDecision::class);
    }
}
