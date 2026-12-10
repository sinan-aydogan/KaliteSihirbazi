<?php

namespace App\Models\Context;

use App\Models\RegisterRecord;
use App\Models\Risk;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $title
 * @property string $origin
 * @property string $swot
 * @property ?string $pestle
 * @property string $impact
 * @property bool $is_active
 * @property ?int $owner_id
 * @property ?Carbon $review_date
 */
class ContextIssue extends RegisterRecord
{
    protected $table = 'context_issues';

    protected static ?string $codePrefix = 'BGL';

    protected $casts = [
        'review_date' => 'date',
        'is_active' => 'boolean',
    ];

    /** @return BelongsTo<Risk, $this> */
    public function risk(): BelongsTo
    {
        return $this->belongsTo(Risk::class, 'risk_id');
    }

    /** @return BelongsTo<User, $this> */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
