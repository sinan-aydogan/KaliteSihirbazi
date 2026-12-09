<?php

namespace App\Models;

use App\Support\Audit\AuditContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use LogicException;

/**
 * One entry of the general audit trail. Written once, never edited or
 * deleted through the application (ISO 9001 7.5.3 / 21 CFR 11 style).
 */
class AuditLog extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'auditable_type', 'auditable_id', 'subject_type', 'subject_id', 'event',
        'user_id', 'user_name', 'old_values', 'new_values', 'reason',
        'ip_address', 'user_agent', 'url',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
            'created_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Audit log entries cannot be changed.'));
        static::deleting(fn () => throw new LogicException('Audit log entries cannot be deleted.'));
    }

    /** @return MorphTo<Model, $this> */
    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Writes an entry for any model, for changes the model events do not
     * see (role permissions, pivot syncs, workflow steps).
     *
     * @param  array<string, mixed>|null  $old
     * @param  array<string, mixed>|null  $new
     */
    public static function record(Model $model, string $event, ?array $old = null, ?array $new = null, ?string $reason = null, ?Model $subject = null): ?self
    {
        if (AuditContext::disabled()) {
            return null;
        }

        $subject ??= method_exists($model, 'auditSubject') ? $model->auditSubject() : $model;
        $user = AuditContext::user();
        $request = app()->runningInConsole() && ! app()->runningUnitTests() ? null : request();

        return self::create([
            'auditable_type' => $model->getMorphClass(),
            'auditable_id' => $model->getKey(),
            'subject_type' => $subject->getMorphClass(),
            'subject_id' => $subject->getKey(),
            'event' => $event,
            'user_id' => $user?->id,
            'user_name' => $user?->name,
            'old_values' => $old ?: null,
            'new_values' => $new ?: null,
            'reason' => $reason ?? AuditContext::reason(),
            'ip_address' => $request?->ip(),
            'user_agent' => $request ? mb_substr((string) $request->userAgent(), 0, 255) : null,
            'url' => $request ? mb_substr($request->method().' '.$request->path(), 0, 500) : null,
        ]);
    }
}
