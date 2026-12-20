<?php

namespace App\Services\Document;

use App\Enums\Document\DocumentAuthorityRole;
use App\Enums\Notification\NotificationCategory;
use App\Enums\Notification\NotificationChannel;
use App\Enums\Notification\NotificationPriority;
use App\Models\Document\DocumentVersion;
use App\Models\User;
use App\Services\Notification\NotificationService;
use Illuminate\Support\Collection;
use Throwable;

/**
 * Tells the people a document version is waiting on, or that it concerns, what just happened to it:
 * the type's reviewers when it is submitted, its approvers once it is reviewed, its author when it is approved, returned or
 * (for an AI approval) revoked. The one who acted is never told about their own action.
 *
 * A notification is a courtesy, never a step of the workflow: a failure to send is reported and swallowed, so it can
 * neither undo nor block the approval it announces. Whoever decided is named ("Yapay Zeka Onay Ajanı" for the AI), and the
 * message links to the document.
 */
class DocumentNotifier
{
    public function __construct(private readonly NotificationService $notifications) {}

    public function submitted(DocumentVersion $version, ?User $actor): void
    {
        $this->send(
            $version,
            $this->holders($version, DocumentAuthorityRole::Reviewer),
            'İnceleme bekleyen revizyon: ',
            $this->describe($version).' incelemenizi bekliyor.',
            $actor,
        );
    }

    /** Reviewed: forwards to the approvers when it passed review, tells the author when it was returned. */
    public function reviewed(DocumentVersion $version, ?User $actor, bool $approved, ?string $note): void
    {
        if ($approved) {
            $this->send($version, $this->holders($version, DocumentAuthorityRole::Approver), 'Onay bekleyen revizyon: ', $this->describe($version).' incelendi, onayınızı bekliyor.', $actor);

            return;
        }

        $this->returned($version, $actor, $note);
    }

    public function approved(DocumentVersion $version, ?User $actor): void
    {
        $this->send($version, $this->author($version), 'Revizyon onaylandı: ', $this->describe($version).' '.$this->by($actor).' onaylandı ve yayınlandı.', $actor);
    }

    public function returned(DocumentVersion $version, ?User $actor, ?string $reason): void
    {
        $this->send(
            $version,
            $this->author($version),
            'Revizyon reddedildi: ',
            $this->describe($version).' '.$this->by($actor).' reddedildi.'.($reason ? " Gerekçe: {$reason}" : ''),
            $actor,
            NotificationPriority::High,
        );
    }

    public function revoked(DocumentVersion $version, User $actor, string $reason): void
    {
        $this->send(
            $version,
            $this->author($version),
            'Yapay zeka onayı geri alındı: ',
            $this->describe($version)." için sistemin verdiği onay {$actor->name} tarafından geri alındı. Gerekçe: {$reason}",
            $actor,
            NotificationPriority::High,
        );
    }

    /** @param  iterable<int>  $recipientIds */
    private function send(DocumentVersion $version, iterable $recipientIds, string $titlePrefix, string $body, ?User $actor, NotificationPriority $priority = NotificationPriority::Normal): void
    {
        try {
            $document = $version->document;
            $ids = collect($recipientIds)->reject(fn ($id) => $actor && (int) $id === $actor->id)->unique()->values();

            if ($ids->isEmpty()) {
                return;
            }

            $this->notifications->send([
                'title' => $titlePrefix.$document->code,
                'body' => $body,
                'category' => NotificationCategory::Document,
                'priority' => $priority,
                'action_url' => route('document.show', $document->id, false),
                'subject' => $version,
                'channels' => [NotificationChannel::Database, NotificationChannel::Mail],
            ], $ids, $actor);
        } catch (Throwable $e) {
            report($e);
        }
    }

    /** @return Collection<int, int> */
    private function holders(DocumentVersion $version, DocumentAuthorityRole $role): Collection
    {
        return $version->document->documentType?->authoritiesOfRole($role)->pluck('user_id') ?? collect();
    }

    /** @return Collection<int, int> */
    private function author(DocumentVersion $version): Collection
    {
        return collect([$version->revised_by])->filter();
    }

    private function describe(DocumentVersion $version): string
    {
        return "\"{$version->document->name}\" belgesinin {$version->version}. revizyonu";
    }

    private function by(?User $actor): string
    {
        return $actor ? "{$actor->name} tarafından" : '"Yapay Zeka Onay Ajanı" tarafından';
    }
}
