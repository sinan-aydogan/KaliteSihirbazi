<?php

namespace App\Services\Document;

use App\Enums\Document\DocumentActivityAction;
use App\Enums\Document\DocumentAuthorityRole;
use App\Models\Document\Document;
use App\Models\Document\DocumentAccess;
use App\Models\Document\DocumentActivityLog;
use App\Models\Document\DocumentVersion;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

/**
 * Who may see and edit a single document, the access trail (viewed, downloaded, printed) and the names / closing switch
 * that a document's managers set. The rules of who may do what live in DocumentPolicy; this lists and records them.
 */
class DocumentAccessService
{
    /** Opening the same document again within this many minutes is not written to the trail again */
    public const VIEW_THROTTLE_MINUTES = 10;

    /** Writes an access event; a repeated "viewed" of the same document by the same person is left out. */
    public function record(Document $document, User $user, DocumentActivityAction $action, ?DocumentVersion $version = null, array $meta = []): ?DocumentActivityLog
    {
        // Opening again from the same place within a few minutes (the document screen, a quality form's viewer) is one view
        if ($action === DocumentActivityAction::Viewed && in_array($meta['via'] ?? null, ['screen', 'quality-form'], true)) {
            $recent = DocumentActivityLog::query()
                ->where('document_id', $document->id)
                ->where('user_id', $user->id)
                ->where('action', DocumentActivityAction::Viewed->value)
                ->whereJsonContains('meta->via', $meta['via'])
                ->where('created_at', '>', now()->subMinutes(self::VIEW_THROTTLE_MINUTES))
                ->exists();

            if ($recent) {
                return null;
            }
        }

        return DocumentActivityLog::record($document, $action, $user, $version, $meta);
    }

    public function grant(Document $document, User $person, bool $canEdit, User $by): DocumentAccess
    {
        $access = DocumentAccess::query()->updateOrCreate(
            ['document_id' => $document->id, 'user_id' => $person->id],
            ['can_edit' => $canEdit, 'granted_by' => $by->id],
        );

        DocumentActivityLog::record($document, DocumentActivityAction::AccessGranted, $by, null, [
            'person' => $person->name, 'person_id' => $person->id, 'can_edit' => $canEdit,
        ]);

        return $access;
    }

    public function revoke(DocumentAccess $access, User $by): void
    {
        $person = $access->user;
        $access->delete();

        DocumentActivityLog::record($access->document, DocumentActivityAction::AccessRevoked, $by, null, [
            'person' => $person?->name, 'person_id' => $access->user_id,
        ]);
    }

    public function restrict(Document $document, bool $restricted, User $by): void
    {
        if ($document->access_restricted === $restricted) {
            return;
        }

        $document->update(['access_restricted' => $restricted]);

        DocumentActivityLog::record($document, DocumentActivityAction::AccessRestrictionChanged, $by, null, ['restricted' => $restricted]);
    }

    /**
     * Everyone who can see the document, each with the reasons they can and whether they may edit it. Reasons: made it,
     * administrator role, authority on its type, member of a distribution point, named for the document.
     *
     * @return Collection<int, array{id: int, name: string, reasons: list<string>, can_edit: bool, access_id: int|null, named: bool}>
     */
    public function people(Document $document): Collection
    {
        /** @var array<int, array{user: User, reasons: list<string>, access: ?DocumentAccess}> $found */
        $found = [];
        $add = function (User $user, string $reason, ?DocumentAccess $access = null) use (&$found) {
            $found[$user->id] ??= ['user' => $user, 'reasons' => [], 'access' => null];
            $found[$user->id]['reasons'][] = $reason;
            $found[$user->id]['access'] ??= $access;
        };

        if ($document->creator) {
            $add($document->creator, __('document.access.creator'));
        }

        User::role(['Sistem Yöneticisi', 'Kalite Yöneticisi'])->get()
            ->each(fn (User $user) => $add($user, __('document.access.admin')));

        $document->documentType->authorities()->with('user')->get()
            ->filter(fn ($authority) => $authority->user && (! $document->access_restricted || $authority->role !== DocumentAuthorityRole::Viewer))
            ->each(fn ($authority) => $add($authority->user, __('document.access.authority', ['role' => $authority->role->label()])));

        if (! $document->access_restricted) {
            $document->distributionPoints()->with('users')->get()
                ->each(fn ($point) => $point->users->each(fn (User $user) => $add($user, __('document.access.point', ['name' => $point->name]))));
        }

        $document->accesses()->get()->each(fn (DocumentAccess $access) => $access->user
            && $add($access->user, __($access->can_edit ? 'document.access.named_edit' : 'document.access.named_view'), $access));

        return collect($found)
            ->map(fn (array $row) => [
                'id' => $row['user']->id,
                'name' => $row['user']->name,
                'reasons' => array_values(array_unique($row['reasons'])),
                'can_edit' => Gate::forUser($row['user'])->allows('updateDetails', $document),
                'access_id' => $row['access']?->id,
                'named' => $row['access'] !== null,
            ])
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }
}
