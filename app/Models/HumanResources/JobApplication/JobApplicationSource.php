<?php

namespace App\Models\HumanResources\JobApplication;

class JobApplicationSource extends JobApplicationLookup
{
    protected $table = 'job_application_sources';

    public function isInUse(): bool
    {
        return JobApplication::withTrashed()->where('source_id', $this->id)->exists();
    }
}
