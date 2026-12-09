<?php

namespace App\Models\Notification;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NotificationRecipient extends Model
{
    protected $fillable = [
        'notification_message_id',
        'user_id',
        'read_at',
        'acknowledged_at',
        'response_key',
        'response_note',
        'responded_at',
        'archived_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
        'acknowledged_at' => 'datetime',
        'responded_at' => 'datetime',
        'archived_at' => 'datetime',
    ];

    /** @return BelongsTo<NotificationMessage, $this> */
    public function message(): BelongsTo
    {
        return $this->belongsTo(NotificationMessage::class, 'notification_message_id');
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<NotificationDelivery, $this> */
    public function deliveries(): HasMany
    {
        return $this->hasMany(NotificationDelivery::class);
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->whereNull('read_at');
    }

    /** Waiting for an acknowledgement or an answer from this person. */
    public function isPendingAction(): bool
    {
        $message = $this->message;

        if ($message->expectsResponse()) {
            return $this->responded_at === null;
        }

        return $message->requires_acknowledgement && $this->acknowledged_at === null;
    }
}
