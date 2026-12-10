<?php

namespace App\Models\Maintenance;

use App\Models\Machine;
use App\Models\RegisterRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $machine_id
 * @property ?int $maintenance_plan_id
 * @property string $record_type
 * @property string $status
 * @property ?int $reported_by_id
 * @property ?int $performed_by_id
 * @property Carbon $started_at
 * @property ?Carbon $finished_at
 * @property ?int $downtime_minutes
 */
class MaintenanceRecord extends RegisterRecord
{
    protected $table = 'maintenance_records';

    protected static ?string $codePrefix = 'BKM';

    protected $casts = ['started_at' => 'datetime', 'finished_at' => 'datetime', 'cost' => 'decimal:2'];

    /** @return BelongsTo<Machine, $this> */
    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    /** @return BelongsTo<MaintenancePlan, $this> */
    public function maintenancePlan(): BelongsTo
    {
        return $this->belongsTo(MaintenancePlan::class);
    }

    /** @return BelongsTo<User, $this> */
    public function reportedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by_id');
    }

    /** @return BelongsTo<User, $this> */
    public function performedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by_id');
    }
}
