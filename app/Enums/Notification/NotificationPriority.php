<?php

namespace App\Enums\Notification;

enum NotificationPriority: string
{
    case Normal = 'normal';
    case High = 'high';
    case Urgent = 'urgent';

    public function label(): string
    {
        return match ($this) {
            self::Normal => 'Normal',
            self::High => 'Yüksek',
            self::Urgent => 'Acil',
        };
    }
}
