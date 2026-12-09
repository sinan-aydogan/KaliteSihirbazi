<?php

namespace App\Enums\Quality;

enum ObjectiveStatus: string
{
    case Active = 'active';
    case Achieved = 'achieved';
    case NotAchieved = 'not_achieved';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Takipte',
            self::Achieved => 'Ulaşıldı',
            self::NotAchieved => 'Ulaşılamadı',
            self::Cancelled => 'İptal',
        };
    }

    /** @return list<array{id: string, label: string}> */
    public static function options(): array
    {
        return array_map(fn (self $s) => ['id' => $s->value, 'label' => $s->label()], self::cases());
    }
}
