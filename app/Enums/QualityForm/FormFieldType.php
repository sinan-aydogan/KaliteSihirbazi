<?php

namespace App\Enums\QualityForm;

enum FormFieldType: string
{
    case Number = 'number';
    case Text = 'text';
    case Textarea = 'textarea';
    case Select = 'select';
    case Boolean = 'boolean';
    case Date = 'date';

    public function label(): string
    {
        return match ($this) {
            self::Number => 'Sayısal ölçüm',
            self::Text => 'Kısa metin',
            self::Textarea => 'Uzun metin',
            self::Select => 'Seçim listesi',
            self::Boolean => 'Uygun / Uygun değil',
            self::Date => 'Tarih',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_map(fn (self $case) => $case->value, self::cases());
    }
}
