<?php

namespace App\Enums\Compliance;

/** Which part of the integrated management system a record belongs to. */
enum ManagementSystem: string
{
    case Quality = 'quality';
    case Ohs = 'ohs';
    case Environment = 'environment';
    case Integrated = 'integrated';

    public function label(): string
    {
        return match ($this) {
            self::Quality => 'Kalite',
            self::Ohs => 'İSG',
            self::Environment => 'Çevre',
            self::Integrated => 'Ortak (tümü)',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Quality => 'blue',
            self::Ohs => 'orange',
            self::Environment => 'green',
            self::Integrated => 'purple',
        };
    }

    /** @return list<array{id: string, label: string, color: string}> */
    public static function options(): array
    {
        return array_map(fn (self $s) => ['id' => $s->value, 'label' => $s->label(), 'color' => $s->color()], self::cases());
    }
}
