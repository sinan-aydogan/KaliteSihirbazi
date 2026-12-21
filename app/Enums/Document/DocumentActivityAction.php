<?php

namespace App\Enums\Document;

enum DocumentActivityAction: string
{
    case Created = 'created';
    case Updated = 'updated';
    case Deleted = 'deleted';
    case VersionCreated = 'version_created';
    case SubmittedForReview = 'submitted_for_review';
    case Reviewed = 'reviewed';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Obsoleted = 'obsoleted';
    case Acknowledged = 'acknowledged';
    case AuthorityGranted = 'authority_granted';
    case AuthorityRevoked = 'authority_revoked';
    case RevisionRequested = 'revision_requested';
    case RevisionRequestAccepted = 'revision_request_accepted';
    case RevisionRequestRejected = 'revision_request_rejected';
    case Cancelled = 'cancelled';
    case AiApprovalRevoked = 'ai_approval_revoked';
    case Viewed = 'viewed';
    case Downloaded = 'downloaded';
    case Printed = 'printed';
    case AccessGranted = 'access_granted';
    case AccessRevoked = 'access_revoked';
    case AccessRestrictionChanged = 'access_restriction_changed';

    public function label(): string
    {
        return __('document.activity.'.$this->value);
    }
}
