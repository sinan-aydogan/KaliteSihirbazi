<?php

namespace App\Policies;

use App\Enums\Document\DocumentAuthorityRole;
use App\Enums\Document\DocumentVersionStatus;
use App\Models\Document\Document;
use App\Models\Document\DocumentAccess;
use App\Models\Document\DocumentType;
use App\Models\Document\DocumentVersion;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class DocumentPolicy
{
    use HandlesAuthorization;

    /** Abilities that depend on the state of the document or version: an administrator is not let past these, only past the authority part. */
    public const STATE_GATED = ['update', 'cancel', 'submitNewVersion', 'submitForReview', 'review', 'approve', 'reject', 'revokeAiApproval', 'acknowledge', 'print'];

    /**
     * Global admins bypass the authority checks below, but not the state of the workflow: the approval flow is sequential for
     * everyone, so "approve" is offered on a version waiting for approval and on no other.
     */
    public function before(User $user, string $ability): ?bool
    {
        return $this->isAdmin($user) && ! in_array($ability, self::STATE_GATED, true) ? true : null;
    }

    private function isAdmin(User $user): bool
    {
        return $user->hasRole(['Sistem Yöneticisi', 'Kalite Yöneticisi']);
    }

    /** Holds the role on the type, or is an administrator (used by the state-gated abilities, which before() leaves to the methods). */
    private function holds(User $user, DocumentType $type, DocumentAuthorityRole $role): bool
    {
        return $this->isAdmin($user) || $user->hasDocumentAuthority($type, $role);
    }

    /** A person named for this document, and whether they were allowed to edit it too */
    private function grantFor(User $user, Document $document): ?DocumentAccess
    {
        return $document->accesses()->where('user_id', $user->id)->first();
    }

    /** Edits as a person named for the document (not through the authority on its type) */
    private function isNamedEditor(User $user, Document $document): bool
    {
        return (bool) $this->grantFor($user, $document)?->can_edit;
    }

    /** Authors of the type, and the people named as editors of this one document */
    private function authors(User $user, Document $document): bool
    {
        return $this->holds($user, $document->documentType, DocumentAuthorityRole::Author) || $this->isNamedEditor($user, $document);
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Who may see a document: its maker, the people named for it, and (unless it is closed to everyone else) the authorities
     * of its type and the members of the points it is distributed to. On a closed document only the people working on it
     * (author, reviewer, approver) count among the authorities, and the distribution points do not open it.
     */
    public function view(User $user, Document $document): bool
    {
        if ($document->creator_id === $user->id || $this->grantFor($user, $document)) {
            return true;
        }

        $authorities = $user->documentTypeAuthorities()->where('document_type_id', $document->document_type_id);
        if ($document->access_restricted) {
            return $authorities->where('role', '!=', DocumentAuthorityRole::Viewer->value)->exists();
        }

        if ($authorities->exists()) {
            return true;
        }

        $distributionPointIds = $document->distributionPoints()->pluck('distribution_points.id');

        return $distributionPointIds->isNotEmpty()
            && $user->distributionPoints()->whereIn('distribution_points.id', $distributionPointIds)->exists();
    }

    /**
     * Which file of the document the user is given: the one in force to everyone who sees the document; the one waiting for a
     * decision to the people who send, review or approve it; every earlier revision's to the people who maintain the document.
     */
    public function viewFile(User $user, Document $document, ?DocumentVersion $version = null): bool
    {
        if (! $this->view($user, $document)) {
            return false;
        }

        $version ??= $document->publishedVersion();
        if (! $version || $version->document_id !== $document->id) {
            return false;
        }

        if ($version->status === DocumentVersionStatus::Approved && $document->publishedVersion()?->id === $version->id) {
            return true;
        }

        if ($user->can('submitNewVersion', $document) || $user->can('manageAuthorities', [Document::class, $document->documentType])) {
            return true;
        }

        $latest = $document->versions()->latest('version')->first();

        return $latest?->id === $version->id && $version->status !== DocumentVersionStatus::Approved
            && ($user->can('review', $version) || $user->can('approve', $version) || $user->can('submitForReview', $version));
    }

    /** A printed copy is stamped as controlled: only the revision in force of a document still in use is printed */
    public function print(User $user, Document $document): bool
    {
        return ! $document->isCancelled()
            && $document->publishedVersion() !== null
            && ($this->isAdmin($user) || $this->view($user, $document));
    }

    /** Naming people for a document and closing it to everyone else */
    public function manageAccess(User $user, Document $document): bool
    {
        return $document->creator_id === $user->id
            || $user->hasDocumentAuthority($document->documentType, DocumentAuthorityRole::Approver);
    }

    /** The list of who has access and why: for the people who manage or edit the document */
    public function viewAccessList(User $user, Document $document): bool
    {
        return $this->manageAccess($user, $document) || $this->updateDetails($user, $document);
    }

    /**
     * Can the user create a document of the given type? Called explicitly as
     * `$user->can('createDocumentOfType', [Document::class, $documentType])`
     * since document creation is scoped by type, not by an existing instance.
     */
    public function createDocumentOfType(User $user, DocumentType $documentType): bool
    {
        return $user->hasDocumentAuthority($documentType, DocumentAuthorityRole::Author);
    }

    /**
     * Editing what describes a document (name, department, description, distribution points, tags). Unlike update() this is
     * allowed on a published document too: the file and its approval are not touched, those go through revisions.
     */
    public function updateDetails(User $user, Document $document): bool
    {
        return $user->hasDocumentAuthority($document->documentType, DocumentAuthorityRole::Author) || $this->isNamedEditor($user, $document);
    }

    public function update(User $user, Document $document): bool
    {
        if (! $this->authors($user, $document)) {
            return false;
        }

        $latest = $document->versions()->latest('version')->first();

        return ! $latest || in_array($latest->status, DocumentVersionStatus::submittableStatuses(), true);
    }

    public function delete(User $user, Document $document): bool
    {
        return $user->hasDocumentAuthority($document->documentType, DocumentAuthorityRole::Approver);
    }

    /**
     * Anyone who can view the document may ask for it to be revised, even
     * without author rights.
     */
    public function requestRevision(User $user, Document $document): bool
    {
        return $this->view($user, $document);
    }

    /**
     * Accepting/rejecting a revision request is an authoring or approval
     * decision, so either role on the document's type qualifies.
     */
    public function resolveRevisionRequest(User $user, Document $document): bool
    {
        return $user->hasDocumentAuthority($document->documentType, DocumentAuthorityRole::Author)
            || $user->hasDocumentAuthority($document->documentType, DocumentAuthorityRole::Approver);
    }

    public function submitNewVersion(User $user, Document $document): bool
    {
        return ! $document->isCancelled()
            && $this->authors($user, $document);
    }

    public function cancel(User $user, Document $document): bool
    {
        return ! $document->isCancelled()
            && $this->holds($user, $document->documentType, DocumentAuthorityRole::Approver);
    }

    public function submitForReview(User $user, DocumentVersion $version): bool
    {
        return $this->holds($user, $version->document->documentType, DocumentAuthorityRole::Author)
            && in_array($version->status, DocumentVersionStatus::submittableStatuses(), true);
    }

    public function review(User $user, DocumentVersion $version): bool
    {
        return $this->holds($user, $version->document->documentType, DocumentAuthorityRole::Reviewer)
            && $version->status === DocumentVersionStatus::InReview;
    }

    public function approve(User $user, DocumentVersion $version): bool
    {
        return $this->holds($user, $version->document->documentType, DocumentAuthorityRole::Approver)
            && $version->status === DocumentVersionStatus::PendingApproval;
    }

    public function reject(User $user, DocumentVersion $version): bool
    {
        $documentType = $version->document->documentType;

        if ($version->status === DocumentVersionStatus::InReview) {
            return $this->holds($user, $documentType, DocumentAuthorityRole::Reviewer);
        }

        if ($version->status === DocumentVersionStatus::PendingApproval) {
            return $this->holds($user, $documentType, DocumentAuthorityRole::Approver);
        }

        return false;
    }

    /** Asking the AI review agent to score a version, and taking back one the system approved: people with a say on the type. */
    public function scoreWithAi(User $user, DocumentVersion $version): bool
    {
        $type = $version->document->documentType;

        return $user->hasDocumentAuthority($type, DocumentAuthorityRole::Author)
            || $user->hasDocumentAuthority($type, DocumentAuthorityRole::Reviewer)
            || $user->hasDocumentAuthority($type, DocumentAuthorityRole::Approver);
    }

    public function revokeAiApproval(User $user, DocumentVersion $version): bool
    {
        return $version->ai_decision === 'auto_approved'
            && $version->status === DocumentVersionStatus::Approved
            && $this->holds($user, $version->document->documentType, DocumentAuthorityRole::Approver);
    }

    public function acknowledge(User $user, DocumentVersion $version): bool
    {
        return $version->readAcknowledgments()->where('user_id', $user->id)->exists();
    }

    public function manageAuthorities(User $user, DocumentType $documentType): bool
    {
        return $user->hasDocumentAuthority($documentType, DocumentAuthorityRole::Approver);
    }
}
