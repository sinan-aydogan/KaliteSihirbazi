<?php

namespace App\Enums\QualityForm;

enum QualityFormVersionStatus: string
{
    case Draft = 'draft';
    case Published = 'published';
    case Retired = 'retired';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Taslak',
            self::Published => 'Yayında',
            self::Retired => 'Yürürlükten Kalktı',
        };
    }
}
