<?php

namespace App\Models\HumanResources\JobApplication;

class InterviewType extends JobApplicationLookup
{
    protected $table = 'interview_types';

    public function isInUse(): bool
    {
        return Interview::where('interview_type_id', $this->id)->exists();
    }
}
