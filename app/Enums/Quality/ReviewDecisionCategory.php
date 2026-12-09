<?php

namespace App\Enums\Quality;

/** Outputs of a management review (ISO 9001 9.3.3). */
enum ReviewDecisionCategory: string
{
    case Improvement = 'improvement';
    case SystemChange = 'system_change';
    case Resource = 'resource';

    public function label(): string
    {
        return match ($this) {
            self::Improvement => 'İyileştirme fırsatı',
            self::SystemChange => 'KYS değişiklik ihtiyacı',
            self::Resource => 'Kaynak ihtiyacı',
        };
    }

    /** @return list<array{id: string, label: string}> */
    public static function options(): array
    {
        return array_map(fn (self $c) => ['id' => $c->value, 'label' => $c->label()], self::cases());
    }
}
