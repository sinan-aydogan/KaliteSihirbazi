<?php

namespace App\Http\Controllers\HumanResources\JobApplication;

use App\Models\HumanResources\JobApplication\JobApplicationSource;

class JobApplicationSourceController extends JobApplicationLookupController
{
    protected function model(): string
    {
        return JobApplicationSource::class;
    }

    protected function routeBase(): string
    {
        return 'job-application-source';
    }

    protected function title(): string
    {
        return 'Başvuru Kaynakları';
    }
}
