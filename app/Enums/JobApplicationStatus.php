<?php

namespace App\Enums;

enum JobApplicationStatus: string
{
    case New = 'new';
    case InProcess = 'in_process';
    case Hired = 'hired';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Yeni',
            self::InProcess => 'Süreçte',
            self::Hired => 'İşe Alındı',
            self::Rejected => 'Olumsuz',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
