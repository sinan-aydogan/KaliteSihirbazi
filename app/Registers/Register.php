<?php

namespace App\Registers;

use App\Models\HumanResources\Employee\Employee;
use App\Models\User;
use App\Support\ModulePermission;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * A register is a module made of one record type with a list, a form and a
 * detail page (legal requirements, incidents, PPE, waste, ...). It is
 * described here once; RegisterController and the generic Register pages do
 * the rest. Behaviour beyond plain records lives in the hooks below and in
 * the detail page "extensions" (Vue components in Pages/Register/Extensions).
 */
abstract class Register
{
    /** URL, route name prefix and audit alias, e.g. "legal-requirement" */
    abstract public function key(): string;

    /** @return class-string<Model> */
    abstract public function model(): string;

    abstract public function title(): string;

    abstract public function singular(): string;

    /** @return list<Field> */
    abstract public function fields(): array;

    /** Permission module (config/permission_modules.php) */
    public function module(): string
    {
        return $this->key();
    }

    public function subtitle(): string
    {
        return '';
    }

    public function icon(): string
    {
        return 'list-check';
    }

    /** Field shown as the record's name */
    public function titleField(): string
    {
        return 'title';
    }

    /** "How it works" text on the list and detail pages (HTML) */
    public function help(): ?string
    {
        return null;
    }

    /** @return list<string> */
    public function with(): array
    {
        $relations = [];
        foreach ($this->fields() as $field) {
            if ($relation = $field->relation()) {
                $relations[] = $relation;
            }
        }

        return $relations;
    }

    /**
     * Narrow the list, e.g. to the user's own records.
     *
     * @param  Builder<Model>  $query
     * @return Builder<Model>
     */
    public function scope(Builder $query, User $user): Builder
    {
        return $query;
    }

    /**
     * Last chance to change validated input before saving (computed scores,
     * who recorded it, ...).
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function prepare(array $data, ?Model $record, User $user): array
    {
        return $data;
    }

    public function saved(Model $record, bool $created, User $user): void {}

    /**
     * CAPA source type (key and name) when corrective actions can be opened
     * from a record; the detail page then lists and opens linked CAPAs.
     *
     * @return array{key: string, name: string}|null
     */
    public function capaSource(): ?array
    {
        return null;
    }

    /** Default CAPA title for a record */
    public function capaTitle(Model $record): string
    {
        return trim(($record->getAttribute('code') ?? '').' '.$record->getAttribute($this->titleField()));
    }

    /**
     * Record actions beyond editing (approve, acknowledge, ...): action name
     * => validation rules. Posted to {key}/{id}/action/{action}.
     *
     * @return array<string, array<string, list<mixed>>>
     */
    public function actions(): array
    {
        return [];
    }

    /** May the user run the action on the record? (module view is already checked) */
    public function canRunAction(string $action, Model $record, User $user): bool
    {
        return $this->canManage($user);
    }

    /**
     * Runs an action and returns the message to show.
     *
     * @param  array<string, mixed>  $data
     */
    public function runAction(string $action, Model $record, array $data, User $user): string
    {
        return '';
    }

    /** Refuse deletion with a reason, or null to allow */
    public function deleteBlocker(Model $record): ?string
    {
        return null;
    }

    /**
     * Detail page extensions: Vue component names in Pages/Register/Extensions.
     *
     * @return list<string>
     */
    public function extensions(): array
    {
        return [];
    }

    /**
     * List page panels above the table: Vue component names in
     * Pages/Register/Extensions, fed with indexData().
     *
     * @return list<string>
     */
    public function indexExtensions(): array
    {
        return [];
    }

    /**
     * Extra props for the list page panels (already narrowed by scope()).
     *
     * @param  Builder<Model>  $query
     * @return array<string, mixed>
     */
    public function indexData(Builder $query, User $user): array
    {
        return [];
    }

    /**
     * Extra props for the detail page.
     *
     * @return array<string, mixed>
     */
    public function showData(Model $record, User $user): array
    {
        return [];
    }

    /**
     * Records waiting on the user, for the personal start page.
     *
     * @return array<int, array{code: ?string, title: string, reason: string, due: mixed, url: ?string}>
     */
    public function myWork(User $user): array
    {
        return [];
    }

    /**
     * Badge colours of select values used in the list ("status" => [...]).
     *
     * @return array<string, mixed>
     */
    public function meta(): array
    {
        return [];
    }

    /** @return array<string, Field> */
    public function fieldMap(): array
    {
        $map = [];
        foreach ($this->fields() as $field) {
            $map[$field->key] = $field;
        }

        return $map;
    }

    /** May the user manage every record (investigate, approve, see others' records)? */
    public function canManage(User $user): bool
    {
        return ModulePermission::allows($user, $this->module(), 'update');
    }

    /** Employee card behind a user account, for "my own records" lists */
    protected function employeeIdOf(User $user): ?int
    {
        return $user->accountable_type === (new Employee)->getMorphClass() ? (int) $user->accountable_id : null;
    }

    /**
     * Rules of the fields the user may enter; manager-only fields are left
     * out for the others.
     *
     * @return array<string, list<mixed>>
     */
    public function rules(bool $manager = true): array
    {
        $rules = [];
        foreach ($this->fields() as $field) {
            if (! $field->readonly && ($manager || ! $field->managerOnly)) {
                $rules[$field->key] = $field->validationRules();
                if ($field->type === 'models') {
                    $rules[$field->key.'.*'] = $field->elementRules();
                }
            }
        }

        return $rules;
    }
}
