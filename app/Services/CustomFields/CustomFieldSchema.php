<?php

namespace App\Services\CustomFields;

use App\Enums\CustomFields\CustomFieldType;
use App\Models\Setting;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Admin-defined extra fields of a form (e.g. the job application form), kept
 * as a JSON list in one settings row. A field: key, label, type, required,
 * help, options (select), min / max (number).
 *
 * Same idea as the quality form designer (QualityFormSchema) without
 * versions or tolerances: a field's key never changes once saved, so values
 * stored on records stay attached to the right field.
 */
class CustomFieldSchema
{
    public const MAX_FIELDS = 40;

    /** @return list<array<string, mixed>> */
    public function fields(string $settingCode): array
    {
        $decoded = json_decode((string) Setting::where('code', $settingCode)->value('value'), true);

        return is_array($decoded) ? array_values($decoded) : [];
    }

    /** @return array<string, mixed> */
    public function designRules(): array
    {
        return [
            'fields' => ['present', 'array', 'max:'.self::MAX_FIELDS],
            'fields.*.key' => ['nullable', 'string', 'max:60'],
            'fields.*.label' => ['required', 'string', 'max:150'],
            'fields.*.type' => ['required', Rule::in(CustomFieldType::values())],
            'fields.*.required' => ['boolean'],
            'fields.*.help' => ['nullable', 'string', 'max:500'],
            'fields.*.options' => ['nullable', 'array', 'max:30'],
            'fields.*.options.*' => ['string', 'max:100'],
            'fields.*.min' => ['nullable', 'numeric'],
            'fields.*.max' => ['nullable', 'numeric'],
        ];
    }

    /**
     * Cleans the designer's input into the stored shape.
     *
     * @param  array<int, array<string, mixed>>  $fields
     * @return list<array<string, mixed>>
     *
     * @throws ValidationException
     */
    public function normalize(array $fields): array
    {
        $errors = [];
        $usedKeys = [];
        $clean = [];

        foreach (array_values($fields) as $i => $field) {
            $type = CustomFieldType::from($field['type']);
            $key = Str::slug((string) ($field['key'] ?? '') ?: (string) $field['label'], '_') ?: 'alan';
            $base = $key;
            for ($n = 2; in_array($key, $usedKeys, true); $n++) {
                $key = "{$base}_{$n}";
            }
            $usedKeys[] = $key;

            $item = [
                'key' => $key,
                'label' => trim((string) $field['label']),
                'type' => $type->value,
                'required' => (bool) ($field['required'] ?? false),
                'help' => $this->nullableString($field['help'] ?? null),
            ];

            if ($type === CustomFieldType::Number) {
                $item['min'] = $this->nullableNumber($field['min'] ?? null);
                $item['max'] = $this->nullableNumber($field['max'] ?? null);
                if ($item['min'] !== null && $item['max'] !== null && $item['min'] > $item['max']) {
                    $errors["fields.{$i}.max"] = 'En büyük değer, en küçük değerden küçük olamaz.';
                }
            }

            if ($type === CustomFieldType::Select) {
                $raw = is_array($field['options'] ?? null) ? $field['options'] : [];
                $options = array_values(array_unique(array_filter(array_map(fn ($o) => trim((string) $o), $raw))));
                if (! $options) {
                    $errors["fields.{$i}.options"] = 'Seçim listesi için en az bir seçenek girin.';
                }
                $item['options'] = $options;
            }

            $clean[] = $item;
        }

        if ($errors) {
            throw ValidationException::withMessages($errors);
        }

        return $clean;
    }

    /**
     * Validation rules for the values of the given fields, under `$prefix.`.
     *
     * @param  list<array<string, mixed>>  $fields
     * @return array<string, mixed>
     */
    public function entryRules(array $fields, string $prefix = 'custom_values'): array
    {
        $rules = [$prefix => ['nullable', 'array']];

        foreach ($fields as $field) {
            $fieldRules = [$field['required'] ? 'required' : 'nullable'];

            $fieldRules = [...$fieldRules, ...match (CustomFieldType::from($field['type'])) {
                CustomFieldType::Number => array_filter([
                    'numeric',
                    isset($field['min']) ? 'min:'.$field['min'] : null,
                    isset($field['max']) ? 'max:'.$field['max'] : null,
                ]),
                CustomFieldType::Text => ['string', 'max:255'],
                CustomFieldType::Textarea => ['string', 'max:5000'],
                CustomFieldType::Select => [Rule::in($field['options'] ?? [])],
                CustomFieldType::Boolean => ['boolean'],
                CustomFieldType::Date => ['date'],
            }];

            $rules["{$prefix}.{$field['key']}"] = $fieldRules;
        }

        return $rules;
    }

    /**
     * @param  list<array<string, mixed>>  $fields
     * @return array<string, string>
     */
    public function entryAttributes(array $fields, string $prefix = 'custom_values'): array
    {
        return collect($fields)
            ->mapWithKeys(fn ($field) => ["{$prefix}.{$field['key']}" => $field['label']])
            ->all();
    }

    /**
     * Keeps only the defined fields, cast to their type.
     *
     * @param  list<array<string, mixed>>  $fields
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public function castValues(array $fields, array $input): array
    {
        $values = [];

        foreach ($fields as $field) {
            $raw = $input[$field['key']] ?? null;
            $values[$field['key']] = $raw === null || $raw === '' ? null : match (CustomFieldType::from($field['type'])) {
                CustomFieldType::Number => $raw + 0,
                CustomFieldType::Boolean => filter_var($raw, FILTER_VALIDATE_BOOLEAN),
                default => (string) $raw,
            };
        }

        return $values;
    }

    private function nullableString(mixed $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    private function nullableNumber(mixed $value): int|float|null
    {
        return $value === null || $value === '' ? null : $value + 0;
    }
}
