<?php

namespace App\Models\HumanResources\JobApplication;

class InterviewOutcomeReason extends JobApplicationLookup
{
    protected $table = 'interview_outcome_reasons';

    public function isInUse(): bool
    {
        return Interview::withTrashed()->where('outcome_reason_id', $this->id)->exists();
    }
}
