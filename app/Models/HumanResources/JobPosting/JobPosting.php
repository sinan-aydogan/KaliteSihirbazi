<?php

namespace App\Models\HumanResources\JobPosting;

use App\Enums\JobPostingStatus;
use App\Models\Concerns\Auditable;
use App\Models\Department;
use App\Models\HumanResources\JobApplication\JobApplication;
use App\Models\HumanResources\JobDescription\JobDescription;
use App\Models\User;
use App\Traits\HasSequentialCode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * A job posting: one opening for a position. The position's requirements,
 * working hours/conditions, travel and pay live in its job description; the
 * posting adds what is specific to it (extra requirements, headcount, dates,
 * location, an optional pay range) so the same position can be advertised
 * several times with different demands.
 *
 * @property int $id
 * @property string $code
 * @property string $title
 * @property int $job_description_id
 * @property JobPostingStatus $status
 * @property int $headcount
 * @property Carbon|null $opens_at
 * @property Carbon|null $closes_at
 * @property list<string>|null $extra_requirements
 * @property float|null $salary_min
 * @property float|null $salary_max
 */
class JobPosting extends Model
{
    use Auditable, HasFactory, HasSequentialCode, SoftDeletes;

    protected $fillable = [
        'code', 'title', 'job_description_id', 'department_id', 'status', 'headcount', 'opens_at', 'closes_at',
        'work_location', 'description', 'extra_requirements', 'salary_min', 'salary_max', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => JobPostingStatus::class,
            'opens_at' => 'date',
            'closes_at' => 'date',
            'headcount' => 'integer',
            'extra_requirements' => 'array',
            'salary_min' => 'float',
            'salary_max' => 'float',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $posting) {
            $posting->code ??= static::nextSequentialCode('ILN');
            $posting->status ??= JobPostingStatus::Draft;
        });
    }

    /**
     * Pay range that applies: the posting's own when it set one, the job description's otherwise.
     *
     * @return array{min: ?float, max: ?float}
     */
    public function salaryRange(): array
    {
        $own = $this->salary_min !== null || $this->salary_max !== null;
        $source = $own ? $this : $this->jobDescription;

        return ['min' => $source?->salary_min, 'max' => $source?->salary_max];
    }

    public function isOpen(): bool
    {
        return $this->status === JobPostingStatus::Open;
    }

    /** @return BelongsTo<JobDescription, $this> */
    public function jobDescription(): BelongsTo
    {
        return $this->belongsTo(JobDescription::class);
    }

    /** @return BelongsTo<Department, $this> */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /** @return BelongsTo<User, $this> */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** @return HasMany<JobApplication, $this> */
    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }
}
