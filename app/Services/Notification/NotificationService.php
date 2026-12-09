<?php

namespace App\Services\Notification;

use App\Enums\Notification\NotificationCategory;
use App\Enums\Notification\NotificationChannel;
use App\Enums\Notification\NotificationDeliveryStatus;
use App\Enums\Notification\NotificationDispatchStatus;
use App\Enums\Notification\NotificationPriority;
use App\Jobs\DeliverNotification;
use App\Models\Notification\NotificationDelivery;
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
 * (e-mail, SMS; push later) becomes a tracked delivery handled on the queue.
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
     *     audience?: ?array<string, mixed>,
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

            $extraChannels = $channels->reject(fn (NotificationChannel $c) => $c === NotificationChannel::Database);
            $queued = $extraChannels->isNotEmpty();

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
                'audience' => $data['audience'] ?? null,
                // In-app delivery is immediate; e-mail / SMS wait on the queue
                'dispatch_status' => $queued ? NotificationDispatchStatus::Queued : NotificationDispatchStatus::Completed,
                'dispatch_started_at' => $queued ? null : now(),
                'dispatch_finished_at' => $queued ? null : now(),
            ]);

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

    public function markDispatchStarted(NotificationMessage $message): void
    {
        NotificationMessage::whereKey($message->id)
            ->whereNull('dispatch_started_at')
            ->update(['dispatch_started_at' => now(), 'dispatch_status' => NotificationDispatchStatus::Processing]);
    }

    /** Derive the message's dispatch status from its deliveries. */
    public function refreshDispatchStatus(NotificationMessage $message): void
    {
        $counts = $this->deliveryCounts($message);
        $open = $counts['pending'] + $counts['processing'];

        $status = match (true) {
            $open > 0 => $counts['total'] === $counts['pending'] ? NotificationDispatchStatus::Queued : NotificationDispatchStatus::Processing,
            $counts['failed'] > 0 && $counts['sent'] === 0 => NotificationDispatchStatus::Failed,
            $counts['failed'] > 0 => NotificationDispatchStatus::Partial,
            default => NotificationDispatchStatus::Completed,
        };

        $message->forceFill([
            'dispatch_status' => $status,
            'dispatch_finished_at' => $status->isFinished() ? now() : null,
        ])->save();
    }

    /**
     * Delivery counts of a message, overall and per channel.
     *
     * @return array{total: int, pending: int, processing: int, sent: int, failed: int, skipped: int, channels: array<string, array<string, int|string>>}
     */
    public function deliveryCounts(NotificationMessage $message): array
    {
        $rows = NotificationDelivery::query()
            ->whereIn('notification_recipient_id', $message->recipients()->select('id'))
            ->selectRaw('channel, status, count(*) as aggregate')
            ->groupBy('channel', 'status')
            ->get();

        $empty = ['pending' => 0, 'processing' => 0, 'sent' => 0, 'failed' => 0, 'skipped' => 0];
        $totals = $empty + ['total' => 0];
        $channels = [];

        foreach ($rows as $row) {
            $channel = $row->channel;
            $status = $row->status->value;
            $count = (int) $row->getAttribute('aggregate');

            $channels[$channel->value] ??= $empty + ['total' => 0, 'label' => $channel->label()];
            $channels[$channel->value][$status] += $count;
            $channels[$channel->value]['total'] += $count;
            $totals[$status] += $count;
            $totals['total'] += $count;
        }

        return $totals + ['channels' => $channels];
    }

    /**
     * Queue again the deliveries that failed or were skipped (and any stuck
     * ones left open). Returns how many were queued.
     */
    public function resend(NotificationMessage $message): int
    {
        $deliveries = NotificationDelivery::query()
            ->whereIn('notification_recipient_id', $message->recipients()->select('id'))
            ->whereIn('status', [
                NotificationDeliveryStatus::Failed,
                NotificationDeliveryStatus::Skipped,
                NotificationDeliveryStatus::Pending,
                NotificationDeliveryStatus::Processing,
            ])
            ->get();

        if ($deliveries->isEmpty()) {
            return 0;
        }

        NotificationDelivery::whereKey($deliveries->modelKeys())->update([
            'status' => NotificationDeliveryStatus::Pending,
            'error' => null,
            'failed_at' => null,
        ]);

        $message->forceFill([
            'dispatch_status' => NotificationDispatchStatus::Queued,
            'dispatch_started_at' => null,
            'dispatch_finished_at' => null,
        ])->save();

        $deliveries->each(fn (NotificationDelivery $d) => DeliverNotification::dispatch($d->id));

        return $deliveries->count();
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
