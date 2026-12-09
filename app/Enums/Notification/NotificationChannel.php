<?php

namespace App\Enums\Notification;

/**
 * Delivery channels. In-app (database) is always on: the recipient row is the
 * in-app notification. The others are extra deliveries tracked per recipient.
 * SMS and push are reserved for upcoming drivers.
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
        return [self::Database, self::Mail];
    }
}
