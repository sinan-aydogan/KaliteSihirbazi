<?php

namespace App\Services\QualityForm;

use App\Enums\QualityForm\FormFieldType;
use App\Enums\QualityForm\MeasurementStatus;
use App\Enums\QualityForm\RuleOperator;
use App\Models\QualityForm\QualityFormVersion;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Everything about a form's field definitions: validating what the designer
 * saves, turning a version into entry validation rules, and judging the
 * entered values against each field's tolerance.
 *
 * A field: key, label, type, required, unit, help, options (select),
 * min / max (values outside are rejected as typing errors),
 * spec_min / spec_max (tolerance: values outside are recorded as nonconforming),
 * target (shown to the operator).
 */
class QualityFormSchema
{
    public const MAX_FIELDS = 60;

    public const MAX_RULES = 30;

    /** @return array<string, mixed> */
    public function designRules(): array
    {
        return [
            'fields' => ['present', 'array', 'max:'.self::MAX_FIELDS],
            'fields.*.key' => ['nullable', 'string', 'max:60'],
            'fields.*.label' => ['required', 'string', 'max:150'],
            'fields.*.type' => ['required', Rule::in(FormFieldType::values())],
            'fields.*.required' => ['boolean'],
            'fields.*.unit' => ['nullable', 'string', 'max:20'],
            'fields.*.help' => ['nullable', 'string', 'max:500'],
            'fields.*.options' => ['nullable', 'array', 'max:30'],
            'fields.*.options.*' => ['string', 'max:100'],
            'fields.*.min' => ['nullable', 'numeric'],
            'fields.*.max' => ['nullable', 'numeric'],
            'fields.*.spec_min' => ['nullable', 'numeric'],
            'fields.*.spec_max' => ['nullable', 'numeric'],
            'fields.*.target' => ['nullable', 'numeric'],
            'rules' => ['present', 'array', 'max:'.self::MAX_RULES],
            'rules.*.key' => ['nullable', 'string', 'max:40'],
            'rules.*.name' => ['nullable', 'string', 'max:150'],
            'rules.*.field' => ['required', 'string'],
            'rules.*.operator' => ['required', Rule::in(RuleOperator::values())],
            'rules.*.value' => ['nullable'],
            'rules.*.message' => ['nullable', 'string', 'max:500'],
            'rules.*.priority' => ['nullable', Rule::in(['normal', 'high', 'urgent'])],
            'rules.*.user_ids' => ['nullable', 'array'],
            'rules.*.user_ids.*' => ['integer', 'exists:users,id'],
            'rules.*.role_ids' => ['nullable', 'array'],
            'rules.*.role_ids.*' => ['integer', 'exists:roles,id'],
            'rules.*.notify_point_manager' => ['boolean'],
            'rules.*.send_mail' => ['boolean'],
            'rules.*.open_problem' => ['boolean'],
        ];
    }

    /**
     * Cleans the designer's input into the stored shape and checks what plain
     * validation rules cannot (unique keys, sensible limits, rule references).
     *
     * @param  array<int, array<string, mixed>>  $fields
     * @param  array<int, array<string, mixed>>  $rules
     * @return array{fields: list<array<string, mixed>>, rules: list<array<string, mixed>>}
     *
     * @throws ValidationException
     */
    public function normalize(array $fields, array $rules): array
    {
        $errors = [];
        $usedKeys = [];
        $cleanFields = [];

        foreach (array_values($fields) as $i => $field) {
            $type = FormFieldType::from($field['type']);
            $key = Str::slug((string) ($field['key'] ?? '') ?: (string) $field['label'], '_') ?: 'alan';
            $base = $key;
            for ($n = 2; in_array($key, $usedKeys, true); $n++) {
                $key = "{$base}_{$n}";
            }
            $usedKeys[] = $key;

            $clean = [
                'key' => $key,
                'label' => trim((string) $field['label']),
                'type' => $type->value,
                'required' => (bool) ($field['required'] ?? false),
                'unit' => $this->nullableString($field['unit'] ?? null),
                'help' => $this->nullableString($field['help'] ?? null),
            ];

            if ($type === FormFieldType::Number) {
                foreach (['min', 'max', 'spec_min', 'spec_max', 'target'] as $limit) {
                    $clean[$limit] = $this->nullableNumber($field[$limit] ?? null);
                }
                if ($clean['min'] !== null && $clean['max'] !== null && $clean['min'] > $clean['max']) {
                    $errors["fields.{$i}.max"] = 'En büyük değer, en küçük değerden küçük olamaz.';
                }
                if ($clean['spec_min'] !== null && $clean['spec_max'] !== null && $clean['spec_min'] > $clean['spec_max']) {
                    $errors["fields.{$i}.spec_max"] = 'Tolerans üst sınırı alt sınırdan küçük olamaz.';
                }
            }

            if ($type === FormFieldType::Select) {
                $rawOptions = is_array($field['options'] ?? null) ? $field['options'] : [];
                $options = array_values(array_unique(array_filter(array_map(fn ($o) => trim((string) $o), $rawOptions))));
                if (! $options) {
                    $errors["fields.{$i}.options"] = 'Seçim listesi için en az bir seçenek girin.';
                }
                $clean['options'] = $options;
            }

            $cleanFields[] = $clean;
        }

        $fieldsByKey = collect($cleanFields)->keyBy('key');
        $cleanRules = [];

        foreach (array_values($rules) as $i => $rule) {
            $field = $fieldsByKey->get($rule['field']);
            $operator = RuleOperator::from($rule['operator']);

            if (! $field) {
                $errors["rules.{$i}.field"] = 'Kuralın bağlı olduğu alan formda yok.';

                continue;
            }

            $value = $rule['value'] ?? null;
            if ($operator->needsValue()) {
                if ($value === null || $value === '') {
                    $errors["rules.{$i}.value"] = 'Karşılaştırma değeri girin.';
                } elseif ($field['type'] === FormFieldType::Number->value) {
                    if (! is_numeric($value)) {
                        $errors["rules.{$i}.value"] = 'Sayısal bir alan için sayısal değer girin.';
                    } else {
                        $value = $value + 0;
                    }
                } elseif ($field['type'] === FormFieldType::Boolean->value) {
                    $value = filter_var($value, FILTER_VALIDATE_BOOLEAN);
                } elseif (in_array($operator, [RuleOperator::LessThan, RuleOperator::LessOrEqual, RuleOperator::GreaterThan, RuleOperator::GreaterOrEqual], true)) {
                    $errors["rules.{$i}.operator"] = 'Büyük/küçük karşılaştırması yalnızca sayısal alanlarda kullanılabilir.';
                }
            } elseif (! in_array($field['type'], [FormFieldType::Number->value, FormFieldType::Boolean->value], true)) {
                $errors["rules.{$i}.operator"] = '"Tolerans dışı" yalnızca sayısal ve uygun/uygun değil alanlarında kullanılabilir.';
            } else {
                $value = null;
            }

            $userIds = array_values(array_map('intval', $rule['user_ids'] ?? []));
            $roleIds = array_values(array_map('intval', $rule['role_ids'] ?? []));
            $pointManager = (bool) ($rule['notify_point_manager'] ?? false);
            $openProblem = (bool) ($rule['open_problem'] ?? false);
            if (! $userIds && ! $roleIds && ! $pointManager && ! $openProblem) {
                $errors["rules.{$i}.user_ids"] = 'Bildirimin kime gideceğini seçin veya uygunsuzluk kaydı açılmasını işaretleyin.';
            }

            $cleanRules[] = [
                'key' => $this->nullableString($rule['key'] ?? null) ?? Str::lower(Str::random(10)),
                'name' => $this->nullableString($rule['name'] ?? null),
                'field' => $field['key'],
                'operator' => $operator->value,
                'value' => $value,
                'message' => $this->nullableString($rule['message'] ?? null),
                'priority' => $rule['priority'] ?? 'high',
                'user_ids' => $userIds,
                'role_ids' => $roleIds,
                'notify_point_manager' => $pointManager,
                'send_mail' => (bool) ($rule['send_mail'] ?? true),
                'open_problem' => $openProblem,
            ];
        }

        if ($errors) {
            throw ValidationException::withMessages($errors);
        }

        return ['fields' => $cleanFields, 'rules' => $cleanRules];
    }

    /**
     * Validation rules for one filled-in form.
     *
     * @return array<string, mixed>
     */
    public function entryRules(QualityFormVersion $version): array
    {
        $rules = ['values' => ['array'], 'note' => ['nullable', 'string', 'max:2000']];

        foreach ($version->fields as $field) {
            $fieldRules = [$field['required'] ? 'required' : 'nullable'];

            $fieldRules = [...$fieldRules, ...match (FormFieldType::from($field['type'])) {
                FormFieldType::Number => array_filter([
                    'numeric',
                    isset($field['min']) ? 'min:'.$field['min'] : null,
                    isset($field['max']) ? 'max:'.$field['max'] : null,
                ]),
                FormFieldType::Text => ['string', 'max:255'],
                FormFieldType::Textarea => ['string', 'max:5000'],
                FormFieldType::Select => [Rule::in($field['options'] ?? [])],
                FormFieldType::Boolean => ['boolean'],
                FormFieldType::Date => ['date'],
                FormFieldType::Lot => ['string', 'max:100'],
            }];

            $rules['values.'.$field['key']] = $fieldRules;
        }

        return $rules;
    }

    /** @return array<string, string> */
    public function entryAttributes(QualityFormVersion $version): array
    {
        return collect($version->fields)
            ->mapWithKeys(fn ($field) => ['values.'.$field['key'] => $field['label']])
            ->all();
    }

    /**
     * Keeps only the version's own fields, cast to their type.
     *
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public function castValues(QualityFormVersion $version, array $input): array
    {
        $values = [];

        foreach ($version->fields as $field) {
            $raw = $input[$field['key']] ?? null;
            $values[$field['key']] = $raw === null || $raw === '' ? null : match (FormFieldType::from($field['type'])) {
                FormFieldType::Number => $raw + 0,
                FormFieldType::Boolean => filter_var($raw, FILTER_VALIDATE_BOOLEAN),
                FormFieldType::Lot => trim((string) $raw),
                default => (string) $raw,
            };
        }

        return $values;
    }

    /**
     * Judges each value against its tolerance.
     *
     * @param  array<string, mixed>  $values
     * @return array{evaluations: array<string, array{result: string, limit?: float|int|null}>, status: MeasurementStatus}
     */
    public function evaluate(QualityFormVersion $version, array $values): array
    {
        $evaluations = [];

        foreach ($version->fields as $field) {
            $value = $values[$field['key']] ?? null;
            if ($value === null) {
                continue;
            }

            if ($field['type'] === FormFieldType::Number->value) {
                if (isset($field['spec_min']) && $value < $field['spec_min']) {
                    $evaluations[$field['key']] = ['result' => 'low', 'limit' => $field['spec_min']];
                } elseif (isset($field['spec_max']) && $value > $field['spec_max']) {
                    $evaluations[$field['key']] = ['result' => 'high', 'limit' => $field['spec_max']];
                } elseif (isset($field['spec_min']) || isset($field['spec_max'])) {
                    $evaluations[$field['key']] = ['result' => 'ok'];
                }
            } elseif ($field['type'] === FormFieldType::Boolean->value) {
                $evaluations[$field['key']] = ['result' => $value ? 'ok' : 'fail'];
            }
        }

        $nonconforming = collect($evaluations)->contains(fn ($e) => $e['result'] !== 'ok');

        return [
            'evaluations' => $evaluations,
            'status' => $nonconforming ? MeasurementStatus::Nonconforming : MeasurementStatus::Ok,
        ];
    }

    private function nullableString(mixed $value): ?string
    {
        $value = is_string($value) ? trim($value) : $value;

        return $value === null || $value === '' ? null : (string) $value;
    }

    private function nullableNumber(mixed $value): int|float|null
    {
        return $value === null || $value === '' || ! is_numeric($value) ? null : $value + 0;
    }
}
