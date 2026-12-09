<?php

namespace App\Services\Notification;

use App\Enums\Notification\NotificationCategory;
use App\Enums\Notification\NotificationChannel;
use App\Enums\Notification\NotificationDeliveryStatus;
use App\Enums\Notification\NotificationPriority;
use App\Jobs\DeliverNotification;
use App\Models\Notification\NotificationMessage;
use App\Models\Notification\NotificationRecipient;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Single entry point for sending notifications, whether written by a person
 * (announcements) or produced by the system (due dates, form rules, ...).
 *
 * The in-app notification is the recipient row itself; every other channel
 * (e-mail now, SMS/push later) becomes a tracked delivery handled on the queue.
 */
class NotificationService
{
    /**
     * @param  iterable<int|User>  $recipients
     * @param  array{
     *     title: string,
     *     body?: ?string,
     *     category?: NotificationCategory,
     *     priority?: NotificationPriority,
     *     action_url?: ?string,
     *     subject?: ?Model,
     *     dedupe_key?: ?string,
     *     requires_acknowledgement?: bool,
     *     response_options?: ?array<int, array{key: string, label: string}>,
     *     response_deadline?: mixed,
     *     channels?: list<NotificationChannel>,
     * }  $data
     * @return NotificationMessage|null null when a message with the same dedupe_key was already sent
     *                                  or there is nobody to send it to
     */
    public function send(array $data, iterable $recipients, ?User $sender = null): ?NotificationMessage
    {
        $userIds = collect($recipients)
            ->map(fn ($r) => $r instanceof User ? $r->id : (int) $r)
            ->filter()
            ->unique()
            ->values();

        if ($userIds->isEmpty()) {
            return null;
        }

        $dedupeKey = $data['dedupe_key'] ?? null;
        if ($dedupeKey && NotificationMessage::where('dedupe_key', $dedupeKey)->exists()) {
            return null;
        }

        $channels = collect($data['channels'] ?? [NotificationChannel::Database])
            ->push(NotificationChannel::Database)
            ->unique(fn (NotificationChannel $c) => $c->value)
            ->values();

        $responseOptions = $this->normalizeResponseOptions($data['response_options'] ?? null);

        $message = DB::transaction(function () use ($data, $userIds, $sender, $channels, $responseOptions, $dedupeKey) {
            $subject = $data['subject'] ?? null;

            $message = NotificationMessage::create([
                'sender_id' => $sender?->id,
                'category' => $data['category'] ?? NotificationCategory::System,
                'priority' => $data['priority'] ?? NotificationPriority::Normal,
                'title' => $data['title'],
                'body' => $data['body'] ?? null,
                'action_url' => $data['action_url'] ?? null,
                'subject_type' => $subject?->getMorphClass(),
                'subject_id' => $subject?->getKey(),
                'dedupe_key' => $dedupeKey,
                // An answer is also an acknowledgement
                'requires_acknowledgement' => (bool) ($data['requires_acknowledgement'] ?? false) || $responseOptions !== null,
                'response_options' => $responseOptions,
                'response_deadline' => $data['response_deadline'] ?? null,
                'channels' => $channels->map->value->all(),
            ]);

            $extraChannels = $channels->reject(fn (NotificationChannel $c) => $c === NotificationChannel::Database);

            foreach ($userIds as $userId) {
                $recipient = $message->recipients()->create(['user_id' => $userId]);

                foreach ($extraChannels as $channel) {
                    $recipient->deliveries()->create([
                        'channel' => $channel,
                        'status' => NotificationDeliveryStatus::Pending,
                    ]);
                }
            }

            return $message;
        });

        $message->recipients()->with('deliveries')->get()
            ->flatMap->deliveries
            ->each(fn ($delivery) => DeliverNotification::dispatch($delivery->id)->afterCommit());

        return $message;
    }

    public function markRead(NotificationRecipient $recipient): void
    {
        if ($recipient->read_at === null) {
            $recipient->update(['read_at' => now()]);
        }
    }

    public function markAllRead(User $user): int
    {
        return NotificationRecipient::where('user_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    public function acknowledge(NotificationRecipient $recipient): void
    {
        $recipient->update([
            'read_at' => $recipient->read_at ?? now(),
            'acknowledged_at' => $recipient->acknowledged_at ?? now(),
        ]);
    }

    public function respond(NotificationRecipient $recipient, string $responseKey, ?string $note = null): void
    {
        $message = $recipient->message;

        if (! $message->hasResponseOption($responseKey)) {
            throw new InvalidArgumentException('Geçersiz yanıt seçeneği.');
        }

        if ($message->response_deadline && $message->response_deadline->isPast()) {
            throw new InvalidArgumentException('Yanıt süresi doldu.');
        }

        $now = now();
        $recipient->update([
            'read_at' => $recipient->read_at ?? $now,
            'acknowledged_at' => $recipient->acknowledged_at ?? $now,
            'response_key' => $responseKey,
            'response_note' => $note,
            'responded_at' => $now,
        ]);
    }

    /**
     * Read/acknowledge/response summary for a message (sender & admin views).
     *
     * @return array{total: int, read: int, acknowledged: int, responded: int, responses: array<string, int>}
     */
    public function stats(NotificationMessage $message): array
    {
        $recipients = $message->recipients()->get(['read_at', 'acknowledged_at', 'responded_at', 'response_key']);

        $responses = collect($message->response_options ?? [])
            ->mapWithKeys(fn ($o) => [$o['key'] => $recipients->where('response_key', $o['key'])->count()])
            ->all();

        return [
            'total' => $recipients->count(),
            'read' => $recipients->whereNotNull('read_at')->count(),
            'acknowledged' => $recipients->whereNotNull('acknowledged_at')->count(),
            'responded' => $recipients->whereNotNull('responded_at')->count(),
            'responses' => $responses,
        ];
    }

    /**
     * @param  array<int, array{key?: string, label?: string}|string>|null  $options
     * @return list<array{key: string, label: string}>|null
     */
    private function normalizeResponseOptions(?array $options): ?array
    {
        $normalized = collect($options ?? [])
            ->map(function ($option, $index) {
                $label = is_array($option) ? trim((string) ($option['label'] ?? '')) : trim((string) $option);
                $key = is_array($option) && ! empty($option['key']) ? (string) $option['key'] : 'option_'.($index + 1);

                return $label === '' ? null : ['key' => $key, 'label' => $label];
            })
            ->filter()
            ->unique('key')
            ->values()
            ->all();

        return $normalized === [] ? null : $normalized;
    }
}
