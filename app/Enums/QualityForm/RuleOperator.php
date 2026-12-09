<?php

namespace App\Enums\QualityForm;

/**
 * Comparison used by a form rule. OutOfSpec needs no value: it fires when a
 * numeric field falls outside the field's own tolerance (spec_min / spec_max),
 * or a pass/fail field is answered "not OK".
 */
enum RuleOperator: string
{
    case LessThan = 'lt';
    case LessOrEqual = 'lte';
    case GreaterThan = 'gt';
    case GreaterOrEqual = 'gte';
    case Equal = 'eq';
    case NotEqual = 'neq';
    case OutOfSpec = 'out_of_spec';

    public function label(): string
    {
        return match ($this) {
            self::LessThan => 'küçükse',
            self::LessOrEqual => 'küçük veya eşitse',
            self::GreaterThan => 'büyükse',
            self::GreaterOrEqual => 'büyük veya eşitse',
            self::Equal => 'eşitse',
            self::NotEqual => 'eşit değilse',
            self::OutOfSpec => 'tolerans dışındaysa',
        };
    }

    public function symbol(): string
    {
        return match ($this) {
            self::LessThan => '<',
            self::LessOrEqual => '≤',
            self::GreaterThan => '>',
            self::GreaterOrEqual => '≥',
            self::Equal => '=',
            self::NotEqual => '≠',
            self::OutOfSpec => 'tolerans dışı',
        };
    }

    public function needsValue(): bool
    {
        return $this !== self::OutOfSpec;
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_map(fn (self $case) => $case->value, self::cases());
    }
}
