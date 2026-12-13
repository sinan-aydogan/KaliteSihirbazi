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
 * @property ?int $maintenance_plan_id
 * @property string $record_type
 * @property string $status
 * @property ?int $reported_by_id
 * @property bool $is_outsourced
 * @property ?string $external_firm_name
 * @property ?float $labor_cost
 * @property Carbon $started_at
 * @property ?Carbon $finished_at
 * @property ?int $downtime_minutes
 * @property ?Carbon $stock_deducted_at
 */
class MaintenanceRecord extends RegisterRecord
{
    protected $table = 'maintenance_records';

    protected static ?string $codePrefix = 'BKM';

    protected $casts = [
        'started_at' => 'datetime', 'finished_at' => 'datetime', 'stock_deducted_at' => 'datetime',
        'labor_cost' => 'decimal:2', 'is_outsourced' => 'boolean',
    ];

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

    /** @return HasMany<MaintenanceRecordChecklistResult, $this> */
    public function checklistResults(): HasMany
    {
        return $this->hasMany(MaintenanceRecordChecklistResult::class)->orderBy('sort_order');
    }

    /** @return HasMany<MaintenanceRecordPart, $this> */
    public function parts(): HasMany
    {
        return $this->hasMany(MaintenanceRecordPart::class);
    }

    /** @return HasMany<MaintenanceRecordTechnician, $this> */
    public function technicians(): HasMany
    {
        return $this->hasMany(MaintenanceRecordTechnician::class);
    }

    /** Labor/other cost plus the cost of every part used */
    public function totalCost(): float
    {
        return (float) ($this->labor_cost ?? 0) + $this->parts->sum(fn (MaintenanceRecordPart $p) => $p->totalCost());
    }
}
