<?php

namespace App\Enums\Quality;

/** How often a quality objective is measured. */
enum ObjectiveFrequency: string
{
    case Monthly = 'monthly';
    case Quarterly = 'quarterly';
    case SemiAnnual = 'semiannual';
    case Yearly = 'yearly';

    public function label(): string
    {
        return match ($this) {
            self::Monthly => 'Aylık',
            self::Quarterly => 'Üç aylık',
            self::SemiAnnual => 'Altı aylık',
            self::Yearly => 'Yıllık',
        };
    }

    public function months(): int
    {
        return match ($this) {
            self::Monthly => 1,
            self::Quarterly => 3,
            self::SemiAnnual => 6,
            self::Yearly => 12,
        };
    }

    /** @return list<array{id: string, label: string}> */
    public static function options(): array
    {
        return array_map(fn (self $f) => ['id' => $f->value, 'label' => $f->label()], self::cases());
    }
}
