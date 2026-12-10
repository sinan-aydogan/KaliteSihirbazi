<?php

namespace App\Models\Compliance;

use App\Enums\Compliance\ComplianceStatus;
use App\Enums\Compliance\ManagementSystem;
use App\Models\Concerns\Auditable;
use App\Models\Department;
use App\Models\User;
use App\Traits\HasSequentialCode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $code
 * @property string $title
 * @property ManagementSystem $scope
 * @property string $type
 * @property ?int $owner_id
 * @property ?Carbon $valid_until
 * @property ComplianceStatus $compliance_status
 * @property ?Carbon $last_evaluated_at
 * @property int $evaluation_interval_months
 * @property ?Carbon $next_evaluation_date
 * @property bool $is_active
 */
class LegalRequirement extends Model
{
    use Auditable, HasSequentialCode;

    protected $fillable = [
        'title', 'scope', 'type', 'reference', 'issuer', 'publication_date', 'url', 'requirement', 'applicability',
        'department_id', 'owner_id', 'valid_until', 'compliance_status', 'last_evaluated_at',
        'evaluation_interval_months', 'next_evaluation_date', 'evaluation_note', 'is_active',
    ];

    protected $casts = [
        'scope' => ManagementSystem::class,
        'compliance_status' => ComplianceStatus::class,
        'publication_date' => 'date',
        'valid_until' => 'date',
        'last_evaluated_at' => 'date',
        'next_evaluation_date' => 'date',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $requirement) {
            $requirement->code ??= static::nextSequentialCode('YAS');
        });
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
}
