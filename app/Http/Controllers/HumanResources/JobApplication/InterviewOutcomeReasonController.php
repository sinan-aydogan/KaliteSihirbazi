<?php

namespace App\Http\Controllers\HumanResources\JobApplication;

use App\Models\HumanResources\JobApplication\InterviewOutcomeReason;

class InterviewOutcomeReasonController extends JobApplicationLookupController
{
    protected function model(): string
    {
        return InterviewOutcomeReason::class;
    }

    protected function routeBase(): string
    {
        return 'interview-outcome-reason';
    }

    protected function title(): string
    {
        return 'Olumsuz Sonuç Nedenleri';
    }
}
