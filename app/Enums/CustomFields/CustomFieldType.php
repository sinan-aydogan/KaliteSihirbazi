<?php

namespace App\Enums\CustomFields;

enum CustomFieldType: string
{
    case Text = 'text';
    case Textarea = 'textarea';
    case Number = 'number';
    case Select = 'select';
    case Boolean = 'boolean';
    case Date = 'date';

    public function label(): string
    {
        return match ($this) {
            self::Text => 'Kısa metin',
            self::Textarea => 'Uzun metin',
            self::Number => 'Sayı',
            self::Select => 'Seçim listesi',
            self::Boolean => 'Evet / Hayır',
            self::Date => 'Tarih',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
