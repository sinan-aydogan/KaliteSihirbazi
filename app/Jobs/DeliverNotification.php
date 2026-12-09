<?php

namespace App\Jobs;

use App\Enums\Notification\NotificationChannel;
use App\Enums\Notification\NotificationDeliveryStatus;
use App\Models\Notification\NotificationDelivery;
use App\Notifications\NotificationMessageMail;
use App\Services\Notification\NotificationService;
use App\Services\Sms\SmsManager;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Str;
use Throwable;

/**
 * Sends one recipient's copy of a notification over one extra channel and
 * records the outcome on the delivery row (the evidence an admin sees),
 * then refreshes the message's overall dispatch status.
 */
class DeliverNotification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [60, 300];

    public function __construct(public int $deliveryId) {}

    public function handle(NotificationService $notifications, SmsManager $sms): void
    {
        $delivery = NotificationDelivery::with('recipient.user', 'recipient.message')->find($this->deliveryId);

        if (! $delivery || ! $delivery->status->isOpen()) {
            return;
        }

        $message = $delivery->recipient->message;
        $notifications->markDispatchStarted($message);

        $delivery->update([
            'status' => NotificationDeliveryStatus::Processing,
            'started_at' => $delivery->started_at ?? now(),
            'attempts' => $delivery->attempts + 1,
        ]);

        try {
            $reference = $this->deliver($delivery, $sms);
        } catch (SkipDelivery $skip) {
            $delivery->update(['status' => NotificationDeliveryStatus::Skipped, 'error' => $skip->getMessage(), 'failed_at' => now()]);
            $notifications->refreshDispatchStatus($message);

            return;
        } catch (Throwable $e) {
            $final = $this->attempts() >= $this->tries;
            $delivery->update([
                // Between retries the row stays open, so the message is not reported finished too early
                'status' => $final ? NotificationDeliveryStatus::Failed : NotificationDeliveryStatus::Pending,
                'error' => mb_substr($e->getMessage(), 0, 1000),
                'failed_at' => $final ? now() : null,
            ]);
            $notifications->refreshDispatchStatus($message);

            throw $e;
        }

        $delivery->update([
            'status' => NotificationDeliveryStatus::Sent,
            'sent_at' => now(),
            'error' => null,
            'failed_at' => null,
            'provider_reference' => $reference,
        ]);
        $notifications->refreshDispatchStatus($message);
    }

    public function failed(?Throwable $e): void
    {
        $delivery = NotificationDelivery::with('recipient.message')->find($this->deliveryId);

        if ($delivery && $delivery->status->isOpen()) {
            $delivery->update([
                'status' => NotificationDeliveryStatus::Failed,
                'error' => mb_substr((string) $e?->getMessage(), 0, 1000),
                'failed_at' => now(),
            ]);
            app(NotificationService::class)->refreshDispatchStatus($delivery->recipient->message);
        }
    }

    private function deliver(NotificationDelivery $delivery, SmsManager $sms): ?string
    {
        $user = $delivery->recipient->user;
        $message = $delivery->recipient->message;

        if (! $user) {
            throw new SkipDelivery('Kullanıcı bulunamadı.');
        }

        return match ($delivery->channel) {
            NotificationChannel::Mail => $this->mail($delivery, $user->email),
            NotificationChannel::Sms => $this->sms($sms, $user->smsPhone(), $message->title, $message->body),
            default => throw new SkipDelivery('Kanal henüz desteklenmiyor.'),
        };
    }

    private function mail(NotificationDelivery $delivery, ?string $email): null
    {
        if (! $email) {
            throw new SkipDelivery('Kullanıcının e-posta adresi yok.');
        }

        $delivery->recipient->user->notifyNow(new NotificationMessageMail($delivery->recipient));

        return null;
    }

    private function sms(SmsManager $sms, ?string $phone, string $title, ?string $body): ?string
    {
        if (! SmsManager::enabled()) {
            throw new SkipDelivery('SMS sağlayıcısı yapılandırılmamış.');
        }
        if (! $phone) {
            throw new SkipDelivery('Personel kartında geçerli bir cep telefonu yok.');
        }

        $text = Str::limit(trim($title.($body ? ': '.$body : '')), 300);

        return $sms->gateway()->send($phone, $text);
    }
}
