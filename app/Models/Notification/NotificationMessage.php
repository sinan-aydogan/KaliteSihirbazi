<?php

namespace App\Models\Notification;

use App\Enums\Notification\NotificationCategory;
use App\Enums\Notification\NotificationDispatchStatus;
use App\Enums\Notification\NotificationPriority;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class NotificationMessage extends Model
{
    protected $fillable = [
        'sender_id',
        'category',
        'priority',
        'title',
        'body',
        'action_url',
        'subject_type',
        'subject_id',
        'dedupe_key',
        'requires_acknowledgement',
        'response_options',
        'response_deadline',
        'channels',
        'audience',
        'dispatch_status',
        'dispatch_started_at',
        'dispatch_finished_at',
    ];

    protected $casts = [
        'category' => NotificationCategory::class,
        'priority' => NotificationPriority::class,
        'requires_acknowledgement' => 'boolean',
        'response_options' => 'array',
        'response_deadline' => 'datetime',
        'channels' => 'array',
        'audience' => 'array',
        'dispatch_status' => NotificationDispatchStatus::class,
        'dispatch_started_at' => 'datetime',
        'dispatch_finished_at' => 'datetime',
    ];

    /** @return BelongsTo<User, $this> */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /** @return MorphTo<Model, $this> */
    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    /** @return HasMany<NotificationRecipient, $this> */
    public function recipients(): HasMany
    {
        return $this->hasMany(NotificationRecipient::class);
    }

    public function expectsResponse(): bool
    {
        return ! empty($this->response_options);
    }

    public function hasResponseOption(string $key): bool
    {
        return collect($this->response_options ?? [])->contains('key', $key);
    }

    public function responseLabel(?string $key): ?string
    {
        return collect($this->response_options ?? [])->firstWhere('key', $key)['label'] ?? null;
    }
}
