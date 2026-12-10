<?php

namespace App\Enums\Compliance;

/** Result of a compliance evaluation (ISO 14001 / 45001 9.1.2). */
enum ComplianceStatus: string
{
    case NotEvaluated = 'not_evaluated';
    case Compliant = 'compliant';
    case Partial = 'partial';
    case NonCompliant = 'non_compliant';
    case NotApplicable = 'not_applicable';

    public function label(): string
    {
        return match ($this) {
            self::NotEvaluated => 'Değerlendirilmedi',
            self::Compliant => 'Uygun',
            self::Partial => 'Kısmen uygun',
            self::NonCompliant => 'Uygun değil',
            self::NotApplicable => 'Uygulanamaz',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::NotEvaluated => 'gray',
            self::Compliant => 'green',
            self::Partial => 'amber',
            self::NonCompliant => 'red',
            self::NotApplicable => 'blue',
        };
    }

    /** @return list<array{id: string, label: string, color: string}> */
    public static function options(): array
    {
        return array_map(fn (self $s) => ['id' => $s->value, 'label' => $s->label(), 'color' => $s->color()], self::cases());
    }
}
