<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;
use BackedEnum;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * Records every create / update / delete of the model in the general audit
 * trail, with old and new values of the changed fields only.
 *
 * The model must also be listed in config/audit.php (label, permission
 * module, optional parent). Extra fields to skip: `protected array
 * $auditExclude = [...]`.
 *
 * @mixin Model
 */
trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(function (Model $model) {
            /** @var Model&self $model */
            AuditLog::record($model, 'created', null, $model->auditValues(array_keys($model->getAttributes())));
        });

        static::updated(function (Model $model) {
            /** @var Model&self $model */
            $changed = array_keys($model->getChanges());
            $new = $model->auditValues($changed);
            if ($new === []) {
                return;
            }
            $old = [];
            foreach (array_keys($new) as $key) {
                $old[$key] = $model->auditValue($model->getRawOriginal($key));
            }
            AuditLog::record($model, 'updated', $old, $new);
        });

        static::deleted(function (Model $model) {
            /** @var Model&self $model */
            $event = method_exists($model, 'isForceDeleting') && ! $model->isForceDeleting() ? 'trashed' : 'deleted';
            AuditLog::record($model, $event, $model->auditValues(array_keys($model->getAttributes())), null);
        });

        if (method_exists(static::class, 'restored')) {
            static::restored(function (Model $model) {
                AuditLog::record($model, 'restored');
            });
        }
    }

    /** @return MorphMany<AuditLog, $this> */
    public function auditLogs(): MorphMany
    {
        return $this->morphMany(AuditLog::class, 'auditable')->latest('id');
    }

    /** The record whose history this change belongs to (itself, or its parent). */
    public function auditSubject(): Model
    {
        $path = config('audit.models.'.static::class.'.parent');
        if (! $path) {
            return $this;
        }

        $subject = $this;
        foreach (explode('.', $path) as $relation) {
            $next = $subject->{$relation};
            if (! $next instanceof Model) {
                return $this;
            }
            $subject = $next;
        }

        return $subject;
    }

    /**
     * @param  list<string>  $keys
     * @return array<string, mixed>
     */
    public function auditValues(array $keys): array
    {
        $skip = [...config('audit.exclude', []), ...($this->auditExclude ?? []), $this->getKeyName()];
        $values = [];
        foreach ($keys as $key) {
            if (in_array($key, $skip, true)) {
                continue;
            }
            $values[$key] = $this->auditValue($this->getAttributes()[$key] ?? null);
        }

        return $values;
    }

    /** Raw column value in a JSON-friendly form. */
    public function auditValue(mixed $value): mixed
    {
        return match (true) {
            $value instanceof BackedEnum => $value->value,
            $value instanceof DateTimeInterface => $value->format('Y-m-d H:i:s'),
            is_string($value) && json_validate($value) && in_array($value[0] ?? '', ['{', '['], true) => json_decode($value, true),
            default => $value,
        };
    }
}
