<?php

namespace App\Enums\Quality;

enum ManagementReviewStatus: string
{
    case Draft = 'draft';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Hazırlanıyor',
            self::Completed => 'Tamamlandı',
        };
    }
}
