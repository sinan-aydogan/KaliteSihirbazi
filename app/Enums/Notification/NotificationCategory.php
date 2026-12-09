<?php

namespace App\Enums\Notification;

/**
 * Where a notification comes from. Announcement = written by a person;
 * the others are produced by the system (due-date scans, form rules, ...).
 */
enum NotificationCategory: string
{
    case Announcement = 'announcement';
    case DueDate = 'due_date';
    case Rule = 'rule';
    case Document = 'document';
    case System = 'system';

    public function label(): string
    {
        return match ($this) {
            self::Announcement => 'Duyuru',
            self::DueDate => 'Vade Hatırlatma',
            self::Rule => 'Kural Uyarısı',
            self::Document => 'Doküman',
            self::System => 'Sistem',
        };
    }
}
