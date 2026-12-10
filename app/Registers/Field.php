<?php

namespace App\Registers;

use App\Models\Department;
use App\Models\HumanResources\Employee\Employee;
use App\Models\User;
use BackedEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * One field of a register: how it is validated, entered and shown.
 *
 * Types: text, textarea, number, date, boolean, select (fixed options or a
 * backed enum with options()), user / department / employee (a person or
 * unit picked from a list), model (a record of another table).
 */
class Field
{
    public bool $required = false;

    public bool $inTable = false;

    public bool $wide = false;

    public ?string $help = null;

    public mixed $default = null;

    /** @var list<array{id: string|int|float, label: string, color?: string}> */
    public array $options = [];

    /** @var class-string<Model>|null */
    public ?string $relatedModel = null;

    public string $relatedLabel = 'name';

    /** @var list<mixed> */
    public array $extraRules = [];

    public ?int $min = null;

    public ?int $max = null;

    /** Shown but not entered: filled by the register (computed scores, codes) */
    public bool $readonly = false;

    /** Entered only by users who may update the register (investigation, approval fields) */
    public bool $managerOnly = false;

    /** Group heading in the form and on the detail page */
    public ?string $section = null;

    final public function __construct(public string $key, public string $label, public string $type) {}

    public static function text(string $key, string $label): static
    {
        return new static($key, $label, 'text');
    }

    public static function textarea(string $key, string $label): static
    {
        return (new static($key, $label, 'textarea'))->wide();
    }

    public static function number(string $key, string $label): static
    {
        return new static($key, $label, 'number');
    }

    public static function date(string $key, string $label): static
    {
        return new static($key, $label, 'date');
    }

    public static function datetime(string $key, string $label): static
    {
        return new static($key, $label, 'datetime');
    }

    public static function boolean(string $key, string $label): static
    {
        return (new static($key, $label, 'boolean'))->default(false);
    }

    /**
     * @param  class-string<BackedEnum>|list<array{id: string|int|float, label: string, color?: string}>  $options
     */
    public static function select(string $key, string $label, string|array $options): static
    {
        $field = new static($key, $label, 'select');
        if (is_string($options)) {
            // Option enums describe themselves with a static options() list
            $options = method_exists($options, 'options')
                ? $options::options()
                : array_map(fn (BackedEnum $case) => ['id' => $case->value, 'label' => (string) $case->value], $options::cases());
        }
        $field->options = $options;

        return $field;
    }

    public static function user(string $key, string $label): static
    {
        return static::model($key, $label, User::class)->typed('user');
    }

    public static function department(string $key, string $label): static
    {
        return static::model($key, $label, Department::class)->typed('department');
    }

    public static function employee(string $key, string $label): static
    {
        return static::model($key, $label, Employee::class)->typed('employee');
    }

    /** @param  class-string<Model>  $model */
    public static function model(string $key, string $label, string $model, string $labelColumn = 'name'): static
    {
        $field = new static($key, $label, 'model');
        $field->relatedModel = $model;
        $field->relatedLabel = $labelColumn;

        return $field;
    }

    /**
     * Several records of a model, kept as a JSON list of ids in the column
     * (cast it to array on the model).
     *
     * @param  class-string<Model>  $model
     */
    public static function models(string $key, string $label, string $model, string $labelColumn = 'name'): static
    {
        return static::model($key, $label, $model, $labelColumn)->typed('models')->default([]);
    }

    public function typed(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function required(bool $required = true): static
    {
        $this->required = $required;

        return $this;
    }

    public function table(): static
    {
        $this->inTable = true;

        return $this;
    }

    public function wide(): static
    {
        $this->wide = true;

        return $this;
    }

    public function help(string $help): static
    {
        $this->help = $help;

        return $this;
    }

    public function default(mixed $value): static
    {
        $this->default = $value;

        return $this;
    }

    public function between(?int $min, ?int $max): static
    {
        $this->min = $min;
        $this->max = $max;

        return $this;
    }

    public function readonly(): static
    {
        $this->readonly = true;

        return $this;
    }

    public function manager(): static
    {
        $this->managerOnly = true;

        return $this;
    }

    public function section(string $section): static
    {
        $this->section = $section;

        return $this;
    }

    /** @param  list<mixed>  $rules */
    public function rules(array $rules): static
    {
        $this->extraRules = $rules;

        return $this;
    }

    /** Name of the Eloquent relation behind a *_id field ("owner_id" => "owner"). */
    public function relation(): ?string
    {
        if ($this->relatedModel === null) {
            return null;
        }

        if ($this->type === 'models') {
            return null;
        }

        return str_ends_with($this->key, '_id') ? Str::camel(substr($this->key, 0, -3)) : null;
    }

    /** @return list<mixed> */
    public function validationRules(): array
    {
        $rules = [$this->required ? 'required' : 'nullable'];

        $rules = [...$rules, ...match ($this->type) {
            'text' => ['string', 'max:255'],
            'textarea' => ['string', 'max:10000'],
            'number' => array_values(array_filter(['numeric', $this->min !== null ? 'min:'.$this->min : null, $this->max !== null ? 'max:'.$this->max : null])),
            'date', 'datetime' => ['date'],
            'boolean' => ['boolean'],
            'select' => [Rule::in(array_map(fn ($o) => $o['id'], $this->options))],
            'models' => ['array'],
            default => $this->relatedModel ? [Rule::exists((new $this->relatedModel)->getTable(), 'id')] : [],
        }];

        return [...$rules, ...$this->extraRules];
    }

    /**
     * Rules of each id of a "models" field.
     *
     * @return list<mixed>
     */
    public function elementRules(): array
    {
        return $this->relatedModel ? ['integer', Rule::exists((new $this->relatedModel)->getTable(), 'id')] : [];
    }

    /** @return array<string, mixed> */
    public function schema(): array
    {
        $options = $this->options;
        if ($this->relatedModel !== null) {
            $options = $this->relatedModel::query()
                ->orderBy($this->relatedLabel)
                ->limit(2000)
                ->get(['id', $this->relatedLabel])
                ->map(fn (Model $m) => ['id' => $m->getKey(), 'label' => (string) $m->getAttribute($this->relatedLabel)])
                ->all();
        }

        return [
            'key' => $this->key,
            'label' => $this->label,
            'type' => $this->type,
            'required' => $this->required,
            'inTable' => $this->inTable,
            'wide' => $this->wide,
            'help' => $this->help,
            'default' => $this->default,
            'options' => $options,
            // relations arrive in JSON snake_cased (reportedBy => reported_by)
            'relation' => $this->relation() ? Str::snake($this->relation()) : null,
            'relatedLabel' => $this->relatedLabel,
            'readonly' => $this->readonly,
            'managerOnly' => $this->managerOnly,
            'section' => $this->section,
            'min' => $this->min,
            'max' => $this->max,
        ];
    }
}
