<?php

namespace App\Models\Ohs;

use App\Models\Department;
use App\Models\RegisterRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $activity
 * @property string $hazard
 * @property float $score
 * @property string $level
 * @property ?float $residual_score
 * @property ?string $residual_level
 * @property string $status
 * @property ?int $responsible_id
 * @property ?Carbon $due_date
 * @property ?Carbon $review_date
 */
class OhsRiskAssessment extends RegisterRecord
{
    protected $table = 'ohs_risk_assessments';

    protected static ?string $codePrefix = 'RDG';

    protected $casts = [
        'due_date' => 'date',
        'review_date' => 'date',
        'probability' => 'float',
        'frequency' => 'float',
        'severity' => 'float',
        'score' => 'float',
        'residual_probability' => 'float',
        'residual_frequency' => 'float',
        'residual_severity' => 'float',
        'residual_score' => 'float',
    ];

    /** @return BelongsTo<Department, $this> */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    /** @return BelongsTo<User, $this> */
    public function responsible(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_id');
    }
}
