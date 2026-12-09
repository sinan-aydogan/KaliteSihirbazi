<?php

namespace App\Jobs;

use App\Enums\Notification\NotificationChannel;
use App\Enums\Notification\NotificationDeliveryStatus;
use App\Models\Notification\NotificationDelivery;
use App\Notifications\NotificationMessageMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

/**
 * Sends one recipient's copy of a notification over one extra channel and
 * records the outcome on the delivery row (the evidence an admin sees).
 */
class DeliverNotification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [60, 300];

    public function __construct(public int $deliveryId) {}

    public function handle(): void
    {
        $delivery = NotificationDelivery::with('recipient.user', 'recipient.message')->find($this->deliveryId);

        if (! $delivery || $delivery->status === NotificationDeliveryStatus::Sent) {
            return;
        }

        $user = $delivery->recipient->user;
        $delivery->increment('attempts');

        if ($delivery->channel !== NotificationChannel::Mail || ! $user?->email) {
            // SMS/push drivers are not installed yet; a user without an e-mail can't be mailed
            $delivery->update([
                'status' => NotificationDeliveryStatus::Skipped,
                'error' => $user?->email ? 'Kanal henüz desteklenmiyor.' : 'Kullanıcının e-posta adresi yok.',
            ]);

            return;
        }

        try {
            $user->notifyNow(new NotificationMessageMail($delivery->recipient));
        } catch (Throwable $e) {
            $delivery->update(['status' => NotificationDeliveryStatus::Failed, 'error' => mb_substr($e->getMessage(), 0, 1000)]);

            throw $e;
        }

        $delivery->update(['status' => NotificationDeliveryStatus::Sent, 'sent_at' => now(), 'error' => null]);
    }
}
