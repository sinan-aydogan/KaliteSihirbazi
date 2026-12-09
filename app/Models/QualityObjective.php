<?php

namespace App\Models;

use App\Enums\Quality\ObjectiveFrequency;
use App\Enums\Quality\ObjectiveStatus;
use App\Enums\Quality\QualityIndicator;
use App\Models\Concerns\Auditable;
use App\Traits\HasSequentialCode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * A measurable quality objective (ISO 9001 6.2) with a target and periodic measurements.
 *
 * @property QualityIndicator $indicator
 * @property ObjectiveFrequency $frequency
 * @property ObjectiveStatus $status
 * @property string $direction
 * @property string|null $baseline
 * @property string $target
 * @property Carbon $start_date
 * @property Carbon $end_date
 */
class QualityObjective extends Model
{
    use Auditable, HasSequentialCode;

    protected $fillable = [
        'code', 'title', 'description', 'department_id', 'owner_id', 'indicator', 'unit', 'direction',
        'baseline', 'target', 'frequency', 'start_date', 'end_date', 'plan', 'status',
    ];

    protected function casts(): array
    {
        return [
            'indicator' => QualityIndicator::class,
            'frequency' => ObjectiveFrequency::class,
            'status' => ObjectiveStatus::class,
            'baseline' => 'decimal:3',
            'target' => 'decimal:3',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (QualityObjective $objective) {
            $objective->code ??= static::nextSequentialCode('HDF');
        });
    }

    /** Whether a measured value meets the target, given the objective's direction. */
    public function meets(float $value): bool
    {
        return $this->direction === 'lower' ? $value <= (float) $this->target : $value >= (float) $this->target;
    }

    /** @return BelongsTo<Department, $this> */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /** @return BelongsTo<User, $this> */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /** @return HasMany<QualityObjectiveMeasurement, $this> */
    public function measurements(): HasMany
    {
        return $this->hasMany(QualityObjectiveMeasurement::class)->orderBy('period_start');
    }
}
