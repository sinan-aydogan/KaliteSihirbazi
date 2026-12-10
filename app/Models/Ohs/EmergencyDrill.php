<?php

namespace App\Models\Ohs;

use App\Models\RegisterRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $title
 * @property string $type
 * @property string $status
 * @property ?int $responsible_id
 * @property Carbon $planned_date
 * @property ?Carbon $performed_at
 * @property ?Carbon $next_drill_date
 */
class EmergencyDrill extends RegisterRecord
{
    protected $table = 'emergency_drills';

    protected static ?string $codePrefix = 'TAT';

    protected $casts = [
        'planned_date' => 'date',
        'performed_at' => 'date',
        'next_drill_date' => 'date',
        'participants' => 'integer',
        'duration_minutes' => 'integer',
    ];

    /** @return BelongsTo<User, $this> */
    public function responsible(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_id');
    }
}
