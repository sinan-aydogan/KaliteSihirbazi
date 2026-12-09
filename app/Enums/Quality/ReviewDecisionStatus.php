<?php

namespace App\Enums\Quality;

enum ReviewDecisionStatus: string
{
    case Open = 'open';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Açık',
            self::Completed => 'Tamamlandı',
            self::Cancelled => 'İptal',
        };
    }

    /** @return list<array{id: string, label: string}> */
    public static function options(): array
    {
        return array_map(fn (self $s) => ['id' => $s->value, 'label' => $s->label()], self::cases());
    }
}
