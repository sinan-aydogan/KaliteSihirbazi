<?php

namespace App\Models\Notification;

use App\Enums\Notification\NotificationChannel;
use App\Enums\Notification\NotificationDeliveryStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationDelivery extends Model
{
    protected $fillable = [
        'notification_recipient_id',
        'channel',
        'status',
        'attempts',
        'error',
        'sent_at',
        'started_at',
        'failed_at',
        'provider_reference',
    ];

    protected $casts = [
        'channel' => NotificationChannel::class,
        'status' => NotificationDeliveryStatus::class,
        'sent_at' => 'datetime',
        'started_at' => 'datetime',
        'failed_at' => 'datetime',
    ];

    /** @return BelongsTo<NotificationRecipient, $this> */
    public function recipient(): BelongsTo
    {
        return $this->belongsTo(NotificationRecipient::class, 'notification_recipient_id');
    }
}
