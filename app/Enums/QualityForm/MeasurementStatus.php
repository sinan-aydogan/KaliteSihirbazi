<?php

namespace App\Enums\QualityForm;

enum MeasurementStatus: string
{
    case Ok = 'ok';
    case Nonconforming = 'nonconforming';

    public function label(): string
    {
        return match ($this) {
            self::Ok => 'Uygun',
            self::Nonconforming => 'Uygunsuz',
        };
    }
}
