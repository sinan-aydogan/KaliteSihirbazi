<?php

namespace App\Http\Controllers\HumanResources\JobApplication;

use App\Models\HumanResources\JobApplication\InterviewInvitationMethod;

class InterviewInvitationMethodController extends JobApplicationLookupController
{
    protected function model(): string
    {
        return InterviewInvitationMethod::class;
    }

    protected function routeBase(): string
    {
        return 'interview-invitation-method';
    }

    protected function title(): string
    {
        return 'Görüşmeye Çağırma Yöntemleri';
    }

    protected function extraRules(): array
    {
        return ['channel' => ['nullable', 'in:mail,sms']];
    }
}
