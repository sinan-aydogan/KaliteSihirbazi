<?php

namespace App\Models\Process;

use App\Models\Department;
use App\Models\RegisterRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $name
 * @property string $process_type
 * @property int $sort_order
 * @property ?int $owner_id
 * @property bool $is_active
 * @property ?list<int> $upstream_ids
 * @property ?list<int> $downstream_ids
 * @property ?Carbon $review_date
 */
class Process extends RegisterRecord
{
    protected $table = 'processes';

    protected static ?string $codePrefix = 'PRS';

    protected $casts = [
        'document_ids' => 'array',
        'objective_ids' => 'array',
        'risk_ids' => 'array',
        'upstream_ids' => 'array',
        'downstream_ids' => 'array',
        'review_date' => 'date',
        'is_active' => 'boolean',
    ];

    /** @return BelongsTo<Department, $this> */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /** @return BelongsTo<User, $this> */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
