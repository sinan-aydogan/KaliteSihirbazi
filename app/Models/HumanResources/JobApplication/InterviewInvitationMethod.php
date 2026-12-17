<?php

namespace App\Models\HumanResources\JobApplication;

/**
 * @property string|null $channel mail | sms | null (only recorded, nothing is sent)
 */
class InterviewInvitationMethod extends JobApplicationLookup
{
    protected $table = 'interview_invitation_methods';

    protected $fillable = ['key', 'name', 'channel', 'is_protected', 'sort_order'];

    public function isInUse(): bool
    {
        return Interview::where('invitation_method_id', $this->id)->exists();
    }
}
