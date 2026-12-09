<?php

namespace App\Enums\Notification;

use App\Services\Sms\SmsManager;

/**
 * Delivery channels. In-app (database) is always on: the recipient row is the
 * in-app notification. The others are extra deliveries tracked per recipient.
 * SMS is available once an SMS provider is configured (config/sms.php);
 * push is reserved.
 */
enum NotificationChannel: string
{
    case Database = 'database';
    case Mail = 'mail';
    case Sms = 'sms';
    case Push = 'push';

    public function label(): string
    {
        return match ($this) {
            self::Database => 'Uygulama İçi',
            self::Mail => 'E-posta',
            self::Sms => 'SMS',
            self::Push => 'Anlık Bildirim',
        };
    }

    /** @return list<self> */
    public static function available(): array
    {
        return array_values(array_filter([
            self::Database,
            self::Mail,
            SmsManager::enabled() ? self::Sms : null,
        ]));
    }
}
