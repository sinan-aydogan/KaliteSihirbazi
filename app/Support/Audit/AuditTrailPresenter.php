<?php

namespace App\Support\Audit;

use App\Models\AuditLog;
use BackedEnum;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Throwable;

/**
 * Turns raw audit rows into what a person reads: field labels, enum labels,
 * names instead of ids, formatted dates.
 */
class AuditTrailPresenter
{
    /** @var array<string, Model|null> */
    private array $prototypes = [];

    /** @var array<string, string|null> */
    private array $related = [];

    /**
     * @param  iterable<AuditLog>  $logs
     * @return Collection<int, array<string, mixed>>
     */
    public function present(iterable $logs): Collection
    {
        return collect($logs)->map(fn (AuditLog $log) => $this->entry($log))->values();
    }

    /** @return array<string, mixed> */
    public function entry(AuditLog $log): array
    {
        $class = $log->auditable_type;
        $old = (array) ($log->old_values ?? []);
        $new = (array) ($log->new_values ?? []);
        $keys = array_values(array_unique([...array_keys($old), ...array_keys($new)]));

        return [
            'id' => $log->id,
            'event' => $log->event,
            'event_label' => __("audit.events.{$log->event}") !== "audit.events.{$log->event}" ? __("audit.events.{$log->event}") : Str::headline($log->event),
            'model' => self::config($class)['alias'] ?? class_basename($class),
            'model_label' => self::config($class)['label'] ?? class_basename($class),
            'record_id' => $log->auditable_id,
            'is_child' => $log->auditable_type !== $log->subject_type || $log->auditable_id !== $log->subject_id,
            'user' => $log->user_name ?? ($log->user_id ? null : __('audit.system')),
            'user_id' => $log->user_id,
            'reason' => $log->reason,
            'ip_address' => $log->ip_address,
            'created_at' => $log->created_at->toIso8601String(),
            'changes' => collect($keys)->map(fn (string $key) => [
                'field' => $key,
                'label' => $this->label($class, $key),
                'kind' => $this->kind($class, $key),
                'old' => array_key_exists($key, $old) ? $this->display($class, $key, $old[$key]) : null,
                'new' => array_key_exists($key, $new) ? $this->display($class, $key, $new[$key]) : null,
            ])->values()->all(),
        ];
    }

    /** @return array<string, mixed> */
    public static function config(string $class): array
    {
        return config('audit.models')[$class] ?? [];
    }

    /** Finds the model class of an alias from config/audit.php. */
    public static function classForAlias(string $alias): ?string
    {
        foreach (config('audit.models') as $class => $meta) {
            if (($meta['alias'] ?? null) === $alias) {
                return $class;
            }
        }

        return null;
    }

    private function label(string $class, string $key): string
    {
        $model = $this->prototype($class);
        if ($model && method_exists($model, 'auditLabels') && isset($model->auditLabels()[$key])) {
            return $model->auditLabels()[$key];
        }

        $translated = __("audit.fields.{$key}");

        return $translated !== "audit.fields.{$key}" ? $translated : Str::ucfirst(str_replace('_', ' ', Str::beforeLast($key, '_id')));
    }

    private function display(string $class, string $key, mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $model = $this->prototype($class);
        $cast = $model?->getCasts()[$key] ?? null;

        if (is_string($cast) && enum_exists($cast) && is_subclass_of($cast, BackedEnum::class)) {
            $case = $cast::tryFrom($value);

            return $case && method_exists($case, 'label') ? $case->label() : (string) $value;
        }

        if ($cast === 'boolean' || $cast === 'bool' || is_bool($value)) {
            return (bool) $value ? __('audit.yes') : __('audit.no');
        }

        $kind = $this->kind($class, $key);
        if ($kind !== 'text' && is_string($value)) {
            try {
                $date = CarbonImmutable::parse($value, config('app.timezone'));

                // Times go to the browser as ISO 8601 and are shown in the viewer's time zone
                return $kind === 'datetime' ? $date->toIso8601String() : $date->format('d.m.Y');
            } catch (Throwable) {
                return $value;
            }
        }

        if (is_array($value) && array_is_list($value) && collect($value)->every(fn ($v) => is_scalar($v))) {
            return $value === [] ? null : Str::limit(implode(', ', $value), 1000);
        }

        if (is_array($value)) {
            $json = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            return Str::limit((string) $json, 500);
        }

        if (str_ends_with($key, '_id') && is_numeric($value) && $model) {
            return $this->relatedName($model, $key, (int) $value) ?? "#{$value}";
        }

        return Str::limit((string) $value, 1000);
    }

    /** "DOF-2026-003 — Etiket hatası" for a foreign key, using the model's BelongsTo relation. */
    /** "datetime", "date" or "text": how the browser should show the value. */
    private function kind(string $class, string $key): string
    {
        $cast = $this->prototype($class)?->getCasts()[$key] ?? null;
        if (! is_string($cast)) {
            return in_array($key, ['created_at', 'updated_at'], true) ? 'datetime' : 'text';
        }
        $cast = strtolower(explode(':', $cast)[0]);

        return match (true) {
            str_contains($cast, 'datetime'), str_contains($cast, 'timestamp') => 'datetime',
            str_contains($cast, 'date') => 'date',
            default => 'text',
        };
    }

    private function relatedName(Model $model, string $key, int $id): ?string
    {
        $base = Str::beforeLast($key, '_id');
        $candidates = array_unique([Str::camel($base), Str::camel(Str::afterLast($base, '_'))]);

        foreach ($candidates as $method) {
            if (! method_exists($model, $method)) {
                continue;
            }
            try {
                $relation = $model->{$method}();
            } catch (Throwable) {
                continue;
            }
            if (! $relation instanceof BelongsTo || $relation->getForeignKeyName() !== $key) {
                continue;
            }

            $relatedClass = $relation->getRelated()::class;
            $cacheKey = "{$relatedClass}#{$id}";
            if (! array_key_exists($cacheKey, $this->related)) {
                $query = $relatedClass::query();
                if (in_array(SoftDeletes::class, class_uses_recursive($relatedClass), true)) {
                    $query->withoutGlobalScope(SoftDeletingScope::class);
                }
                $related = $query->find($id);
                $this->related[$cacheKey] = $related ? $this->recordName($related) : null;
            }

            return $this->related[$cacheKey];
        }

        return null;
    }

    private function recordName(Model $record): string
    {
        $code = $record->getAttribute('code') ?? $record->getAttribute('report_number');
        $name = $record->getAttribute('name') ?? $record->getAttribute('title');

        return trim(implode(' — ', array_filter([(string) $code, (string) $name], fn ($v) => $v !== ''))) ?: '#'.$record->getKey();
    }

    private function prototype(string $class): ?Model
    {
        if (! array_key_exists($class, $this->prototypes)) {
            $this->prototypes[$class] = is_subclass_of($class, Model::class) ? new $class : null;
        }

        return $this->prototypes[$class];
    }
}
