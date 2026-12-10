<?php

namespace App\Models\Environment;

use App\Models\Compliance\LegalRequirement;
use App\Models\Department;
use App\Models\RegisterRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $activity
 * @property string $aspect
 * @property int $score
 * @property bool $significant
 * @property string $status
 * @property ?int $responsible_id
 * @property ?Carbon $due_date
 * @property ?Carbon $review_date
 */
class EnvironmentalAspect extends RegisterRecord
{
    protected $table = 'environmental_aspects';

    protected static ?string $codePrefix = 'CEV';

    protected $casts = [
        'due_date' => 'date',
        'review_date' => 'date',
        'significant' => 'boolean',
        'severity' => 'integer',
        'probability' => 'integer',
        'frequency' => 'integer',
        'score' => 'integer',
    ];

    /** @return BelongsTo<Department, $this> */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    /** @return BelongsTo<LegalRequirement, $this> */
    public function legalRequirement(): BelongsTo
    {
        return $this->belongsTo(LegalRequirement::class, 'legal_requirement_id');
    }

    /** @return BelongsTo<User, $this> */
    public function responsible(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_id');
    }
}
