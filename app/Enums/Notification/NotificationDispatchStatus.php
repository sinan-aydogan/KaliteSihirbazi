<?php

namespace App\Enums\Notification;

/** Where the delivery of a whole message stands (e-mail / SMS jobs on the queue). */
enum NotificationDispatchStatus: string
{
    case Queued = 'queued';
    case Processing = 'processing';
    case Completed = 'completed';
    case Partial = 'partial';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Queued => 'Kuyrukta',
            self::Processing => 'Gönderiliyor',
            self::Completed => 'Tamamlandı',
            self::Partial => 'Kısmen başarısız',
            self::Failed => 'Başarısız',
        };
    }

    public function isFinished(): bool
    {
        return ! in_array($this, [self::Queued, self::Processing], true);
    }
}
