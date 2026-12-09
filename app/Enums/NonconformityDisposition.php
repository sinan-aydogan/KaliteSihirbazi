<?php

namespace App\Enums;

/** What is done with nonconforming product (ISO 9001 8.7). */
enum NonconformityDisposition: string
{
    case Scrap = 'scrap';
    case Rework = 'rework';
    case Repair = 'repair';
    case UseAsIs = 'use_as_is';
    case Regrade = 'regrade';
    case ReturnToSupplier = 'return_to_supplier';

    public function label(): string
    {
        return match ($this) {
            self::Scrap => 'Hurda',
            self::Rework => 'Yeniden işleme',
            self::Repair => 'Tamir',
            self::UseAsIs => 'Şartlı kabul (sapma izni)',
            self::Regrade => 'Sınıf düşürme',
            self::ReturnToSupplier => 'Tedarikçiye iade',
        };
    }

    /** @return list<array{id: string, label: string}> */
    public static function options(): array
    {
        return array_map(fn (self $d) => ['id' => $d->value, 'label' => $d->label()], self::cases());
    }
}
