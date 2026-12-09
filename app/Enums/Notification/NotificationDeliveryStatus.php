<?php

namespace App\Enums\Notification;

enum NotificationDeliveryStatus: string
{
    case Pending = 'pending';
    case Sent = 'sent';
    case Failed = 'failed';
    case Skipped = 'skipped';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Bekliyor',
            self::Sent => 'Gönderildi',
            self::Failed => 'Başarısız',
            self::Skipped => 'Atlandı',
        };
    }
}
