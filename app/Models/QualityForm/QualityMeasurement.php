<?php

namespace App\Models\QualityForm;

use App\Enums\QualityForm\MeasurementStatus;
use App\Models\Concerns\Auditable;
use App\Models\Problem;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * One filled-in form. Values are stored against the exact form version, so a
 * later redesign never changes what a past record meant.
 *
 * @property ?string $lot_number
 * @property Carbon $measured_at
 * @property MeasurementStatus $status
 * @property array<string, mixed> $values
 * @property array<string, array<string, mixed>>|null $evaluations
 * @property list<array<string, mixed>>|null $triggered_rules
 */
class QualityMeasurement extends Model
{
    use Auditable;

    protected $fillable = [
        'quality_point_id',
        'quality_form_id',
        'quality_form_version_id',
        'user_id',
        'values',
        'evaluations',
        'triggered_rules',
        'status',
        'note',
        'lot_number',
        'measured_at',
    ];

    protected function casts(): array
    {
        return [
            'values' => 'array',
            'evaluations' => 'array',
            'triggered_rules' => 'array',
            'status' => MeasurementStatus::class,
            'measured_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<QualityPoint, $this> */
    public function qualityPoint(): BelongsTo
    {
        return $this->belongsTo(QualityPoint::class);
    }

    /** @return BelongsTo<QualityForm, $this> */
    public function form(): BelongsTo
    {
        return $this->belongsTo(QualityForm::class, 'quality_form_id');
    }

    /** @return BelongsTo<QualityFormVersion, $this> */
    public function version(): BelongsTo
    {
        return $this->belongsTo(QualityFormVersion::class, 'quality_form_version_id');
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<Problem, $this> nonconformity records opened from this measurement */
    public function problems(): HasMany
    {
        return $this->hasMany(Problem::class);
    }
}
