<?php

namespace App\Models\Fmea;

use App\Models\Process\Process;
use App\Models\RegisterRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property string $title
 * @property string $status
 * @property ?int $owner_id
 * @property ?Carbon $review_date
 */
class Fmea extends RegisterRecord
{
    protected $table = 'fmeas';

    protected static ?string $codePrefix = 'FMEA';

    protected $casts = ['started_at' => 'date', 'review_date' => 'date'];

    /** @return BelongsTo<Process, $this> */
    public function process(): BelongsTo
    {
        return $this->belongsTo(Process::class);
    }

    /** @return BelongsTo<User, $this> */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /** @return HasMany<FmeaItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(FmeaItem::class);
    }
}
