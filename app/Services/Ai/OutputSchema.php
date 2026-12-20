<?php

namespace App\Services\Ai;

use Illuminate\Validation\Rule;

/**
 * The fields an agent answers with. A schema is a list of fields (key, label, type, required, description,
 * options for "enum"); it is described to the model in the instructions, the answer is read back as JSON
 * and checked against it, and what was read becomes label/type/value entries that the screens show field
 * by field (and as readable text for everything that only knows text).
 *
 * It works the same on every service because it asks in words rather than relying on a service's own
 * "JSON mode"; an answer that does not fit is sent back once for correction.
 */
class OutputSchema
{
    public const TYPES = ['text', 'list', 'number', 'boolean', 'enum'];

    public const MAX_FIELDS = 30;

    /** @param  list<array{key: string, label: string, type: string, required: bool, description: ?string, options: list<string>}>  $fields */
    private function __construct(private readonly array $fields) {}

    /** The schema stored on an agent, or null when it has none (or an unusable one). @param  mixed  $definition */
    public static function from(mixed $definition): ?self
    {
        $fields = [];

        foreach (is_array($definition) ? $definition : [] as $field) {
            if (! is_array($field) || ! preg_match('/^[A-Za-z][A-Za-z0-9_]{0,63}$/', (string) ($field['key'] ?? '')) || ! in_array($field['type'] ?? null, self::TYPES, true)) {
                continue;
            }

            $options = array_values(array_filter(array_map(fn ($o) => trim((string) $o), (array) ($field['options'] ?? [])), fn ($o) => $o !== ''));

            if ($field['type'] === 'enum' && count($options) < 2) {
                continue;
            }

            $fields[$field['key']] = [
                'key' => $field['key'],
                'label' => trim((string) ($field['label'] ?? '')) ?: $field['key'],
                'type' => $field['type'],
                'required' => (bool) ($field['required'] ?? false),
                'description' => filled($field['description'] ?? null) ? trim((string) $field['description']) : null,
                'options' => $field['type'] === 'enum' ? $options : [],
            ];
        }

        return $fields === [] ? null : new self(array_slice(array_values($fields), 0, self::MAX_FIELDS));
    }

    /** The form rules for a stored definition, under the given input key. @return array<string, mixed> */
    public static function rules(string $key = 'output_schema'): array
    {
        return [
            $key => 'nullable|array|max:'.self::MAX_FIELDS,
            "{$key}.*.key" => ['required', 'string', 'max:64', 'regex:/^[A-Za-z][A-Za-z0-9_]*$/', 'distinct'],
            "{$key}.*.label" => 'required|string|max:255',
            "{$key}.*.type" => ['required', Rule::in(self::TYPES)],
            "{$key}.*.required" => 'boolean',
            "{$key}.*.description" => 'nullable|string|max:1000',
            "{$key}.*.options" => 'nullable|array|max:20',
            "{$key}.*.options.*" => 'string|max:255',
        ];
    }

    /** The definition as it is stored. @return list<array<string, mixed>> */
    public function toArray(): array
    {
        return $this->fields;
    }

    /** What is added to the model's instructions so it answers in this shape. */
    public function instructions(): string
    {
        $lines = collect($this->fields)->map(function (array $field) {
            $type = match ($field['type']) {
                'text' => 'metin',
                'list' => 'liste: metinlerden oluşan dizi',
                'number' => 'sayı',
                'boolean' => 'true veya false',
                'enum' => 'şunlardan yalnızca biri: '.collect($field['options'])->map(fn ($o) => '"'.$o.'"')->implode(', '),
            };

            return "- \"{$field['key']}\" ({$type}, ".($field['required'] ? 'zorunlu' : 'isteğe bağlı').'): '.$field['label'].($field['description'] ? " — {$field['description']}" : '');
        })->implode("\n");

        return "## Çıktı biçimi\nYanıtını yalnızca tek bir JSON nesnesi olarak ver. JSON dışında hiçbir metin, açıklama veya kod bloğu işareti yazma. Alanlar:\n{$lines}\nİsteğe bağlı bir alan için bilgi yoksa null yaz. Listede değer yoksa boş dizi ver.";
    }

    /**
     * Reads a model's answer. Returns the entries on success, or the reasons it does not fit.
     *
     * @return array{entries: ?list<array<string, mixed>>, errors: list<string>}
     */
    public function read(string $text): array
    {
        $data = self::decode($text);

        if ($data === null) {
            return ['entries' => null, 'errors' => ['Yanıt geçerli bir JSON nesnesi değil.']];
        }

        $entries = [];
        $errors = [];

        foreach ($this->fields as $field) {
            $raw = $data[$field['key']] ?? null;
            $empty = $raw === null || $raw === '' || ($raw === [] && $field['type'] !== 'list');

            if ($empty) {
                if ($field['required']) {
                    $errors[] = "\"{$field['key']}\" alanı zorunlu ama boş.";
                }

                $entries[] = $this->entry($field, $field['type'] === 'list' ? [] : null);

                continue;
            }

            [$value, $error] = $this->coerce($field, $raw);

            if ($error !== null) {
                $errors[] = "\"{$field['key']}\" {$error}";
            }

            $entries[] = $this->entry($field, $value);
        }

        return $errors === [] ? ['entries' => $entries, 'errors' => []] : ['entries' => null, 'errors' => $errors];
    }

    /** The entries as readable text (markdown), for everything that shows the answer as text. @param  list<array<string, mixed>>  $entries */
    public static function toText(array $entries): string
    {
        return collect($entries)->map(function (array $entry) {
            $value = $entry['value'];

            $body = match (true) {
                $entry['type'] === 'list' => collect($value)->map(fn ($item) => "- {$item}")->implode("\n") ?: '-',
                $entry['type'] === 'boolean' => $value === null ? '-' : ($value ? 'Evet' : 'Hayır'),
                $value === null => '-',
                default => (string) $value,
            };

            return "### {$entry['label']}\n{$body}";
        })->implode("\n\n");
    }

    /** The prompt that asks for a correction of an answer that did not fit. @param  list<string>  $errors */
    public function correctionPrompt(string $originalPrompt, string $answer, array $errors): string
    {
        return $originalPrompt."\n\n---\nÖnceki yanıtın istenen biçime uymadı:\n- ".implode("\n- ", $errors)
            ."\n\nÖnceki yanıtın:\n".mb_substr($answer, 0, 6000)."\n\nAynı içeriği düzelterek yalnızca geçerli JSON nesnesi olarak yeniden yaz.";
    }

    /** @return ?array<string, mixed> */
    private static function decode(string $text): ?array
    {
        $text = trim($text);

        // a code fence around the JSON is tolerated
        if (preg_match('/```(?:json)?\s*(.*?)```/si', $text, $match)) {
            $text = trim($match[1]);
        }

        $start = strpos($text, '{');
        $end = strrpos($text, '}');

        if ($start === false || $end === false || $end < $start) {
            return null;
        }

        $data = json_decode(substr($text, $start, $end - $start + 1), true);

        return is_array($data) && ! array_is_list($data) ? $data : null;
    }

    /**
     * @param  array<string, mixed>  $field
     * @return array{0: mixed, 1: ?string} the value in its type, or the reason it cannot be
     */
    private function coerce(array $field, mixed $raw): array
    {
        switch ($field['type']) {
            case 'text':
                return is_scalar($raw) ? [trim((string) $raw), null] : [null, 'metin olmalı.'];

            case 'list':
                $items = is_array($raw) && array_is_list($raw) ? $raw : (is_string($raw) ? [$raw] : null);

                if ($items === null || collect($items)->contains(fn ($item) => ! is_scalar($item))) {
                    return [[], 'metin listesi olmalı.'];
                }

                return [array_values(array_filter(array_map(fn ($item) => trim((string) $item), $items), fn ($item) => $item !== '')), null];

            case 'number':
                return is_numeric($raw) ? [$raw + 0, null] : [null, 'sayı olmalı.'];

            case 'boolean':
                $bool = is_bool($raw) ? $raw : filter_var($raw, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

                return $bool === null ? [null, 'true veya false olmalı.'] : [$bool, null];

            default: // enum
                $match = collect($field['options'])->first(fn ($option) => is_scalar($raw) && mb_strtolower($option) === mb_strtolower(trim((string) $raw)));

                return $match !== null ? [$match, null] : [null, 'şu değerlerden biri olmalı: '.implode(', ', $field['options']).'.'];
        }
    }

    /** @param  array<string, mixed>  $field */
    private function entry(array $field, mixed $value): array
    {
        return ['key' => $field['key'], 'label' => $field['label'], 'type' => $field['type'], 'value' => $value];
    }
}
