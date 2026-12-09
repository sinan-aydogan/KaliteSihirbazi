<?php

namespace App\Enums\Notification;

enum NotificationDeliveryStatus: string
{
    case Pending = 'pending';
    case Processing = 'processing';
    case Sent = 'sent';
    case Failed = 'failed';
    case Skipped = 'skipped';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Kuyrukta',
            self::Processing => 'Gönderiliyor',
            self::Sent => 'Gönderildi',
            self::Failed => 'Başarısız',
            self::Skipped => 'Atlandı',
        };
    }

    public function isOpen(): bool
    {
        return $this === self::Pending || $this === self::Processing;
    }
}
