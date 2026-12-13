<?php

namespace App\Models\Maintenance;

use App\Models\Machine;
use App\Models\RegisterRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $machine_id
 * @property string $title
 * @property int $interval_value
 * @property string $interval_unit
 * @property ?int $responsible_id
 * @property bool $is_active
 * @property ?Carbon $last_done_at
 * @property ?Carbon $next_due_at
 */
class MaintenancePlan extends RegisterRecord
{
    protected $table = 'maintenance_plans';

    protected static ?string $codePrefix = 'BPL';

    protected $casts = ['last_done_at' => 'date', 'next_due_at' => 'date', 'is_active' => 'boolean'];

    /** @return BelongsTo<Machine, $this> */
    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    /** @return BelongsTo<User, $this> */
    public function responsible(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_id');
    }

    /** @return HasMany<MaintenanceChecklistItem, $this> */
    public function checklistItems(): HasMany
    {
        return $this->hasMany(MaintenanceChecklistItem::class)->orderBy('sort_order');
    }

    /** The date the maintenance is due again after being done on $from */
    public function dueAfter(Carbon $from): Carbon
    {
        $from = $from->copy();

        return match ($this->interval_unit) {
            'week' => $from->addWeeks($this->interval_value),
            'month' => $from->addMonthsNoOverflow($this->interval_value),
            'year' => $from->addYearsNoOverflow($this->interval_value),
            default => $from->addDays($this->interval_value),
        };
    }
}
