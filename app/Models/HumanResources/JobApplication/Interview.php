<?php

namespace App\Models\HumanResources\JobApplication;

use App\Enums\InterviewOutcome;
use App\Enums\InterviewStatus;
use App\Models\Concerns\Auditable;
use App\Models\HumanResources\Employee\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $job_application_id
 * @property InterviewStatus $status
 * @property InterviewOutcome|null $outcome
 * @property Carbon|null $scheduled_at
 * @property-read JobApplication $application
 */
class Interview extends Model
{
    use Auditable, HasFactory, SoftDeletes;

    protected $table = 'job_application_interviews';

    protected $fillable = [
        'job_application_id', 'interview_type_id', 'invitation_method_id', 'scheduled_at', 'location',
        'status', 'invitation_delivery', 'notes', 'rating', 'outcome', 'outcome_reason_id', 'outcome_note',
        'concluded_at', 'concluded_by', 'invited_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => InterviewStatus::class,
            'outcome' => InterviewOutcome::class,
            'scheduled_at' => 'datetime',
            'concluded_at' => 'datetime',
            'rating' => 'integer',
        ];
    }

    public function isConcluded(): bool
    {
        return $this->outcome !== null;
    }

    /** @return BelongsTo<JobApplication, $this> */
    public function application(): BelongsTo
    {
        return $this->belongsTo(JobApplication::class, 'job_application_id');
    }

    /** @return BelongsTo<InterviewType, $this> */
    public function type(): BelongsTo
    {
        return $this->belongsTo(InterviewType::class, 'interview_type_id');
    }

    /** @return BelongsTo<InterviewInvitationMethod, $this> */
    public function invitationMethod(): BelongsTo
    {
        return $this->belongsTo(InterviewInvitationMethod::class, 'invitation_method_id');
    }

    /** @return BelongsTo<InterviewOutcomeReason, $this> */
    public function outcomeReason(): BelongsTo
    {
        return $this->belongsTo(InterviewOutcomeReason::class, 'outcome_reason_id');
    }

    /** @return BelongsToMany<Employee, $this> */
    public function interviewers(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'job_application_interview_interviewers', 'job_application_interview_id', 'employee_id');
    }

    /** @return BelongsTo<User, $this> */
    public function invitedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invited_by');
    }

    /** @return BelongsTo<User, $this> */
    public function concludedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'concluded_by');
    }
}
