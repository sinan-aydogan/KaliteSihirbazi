<?php

namespace App\Enums;

enum InterviewOutcome: string
{
    case Negative = 'negative';
    case NextRound = 'next_round';
    case Hired = 'hired';

    public function label(): string
    {
        return match ($this) {
            self::Negative => 'Olumsuz',
            self::NextRound => 'Yeni Görüşme Planlandı',
            self::Hired => 'İşe Alındı',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
