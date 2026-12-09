<?php

namespace App\Models\Notification;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A saved audience ("Herkes, Muhasebe hariç", "Vardiya amirleri") a user
 * picks again when sending. The definition is resolved at send time, so
 * people who joined a department since are included.
 *
 * @property array<string, mixed> $definition
 */
class NotificationAudienceList extends Model
{
    protected $fillable = ['owner_id', 'name', 'definition'];

    protected $casts = ['definition' => 'array'];

    /** @return BelongsTo<User, $this> */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
