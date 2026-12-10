<?php

namespace App\Models\Change;

use App\Models\Department;
use App\Models\RegisterRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $title
 * @property string $status
 * @property string $decision
 * @property ?int $requested_by_id
 * @property ?int $owner_id
 * @property ?int $approver_id
 * @property ?int $implementer_id
 * @property ?Carbon $decided_at
 * @property ?Carbon $planned_date
 * @property ?Carbon $implemented_at
 * @property ?Carbon $verified_at
 */
class ChangeRequest extends RegisterRecord
{
    protected $table = 'change_requests';

    protected static ?string $codePrefix = 'DEG';

    protected $casts = [
        'customer_approval_required' => 'boolean',
        'training_required' => 'boolean',
        'decided_at' => 'datetime',
        'planned_date' => 'date',
        'implemented_at' => 'date',
        'verified_at' => 'date',
    ];

    /** @return BelongsTo<Department, $this> */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /** @return BelongsTo<User, $this> */
    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by_id');
    }

    /** @return BelongsTo<User, $this> */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /** @return BelongsTo<User, $this> */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }

    /** @return BelongsTo<User, $this> */
    public function implementer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'implementer_id');
    }
}
