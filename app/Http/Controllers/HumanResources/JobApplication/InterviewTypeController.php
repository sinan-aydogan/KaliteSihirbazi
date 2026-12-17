<?php

namespace App\Http\Controllers\HumanResources\JobApplication;

use App\Models\HumanResources\JobApplication\InterviewType;

class InterviewTypeController extends JobApplicationLookupController
{
    protected function model(): string
    {
        return InterviewType::class;
    }

    protected function routeBase(): string
    {
        return 'interview-type';
    }

    protected function title(): string
    {
        return 'Görüşme Türleri';
    }
}
