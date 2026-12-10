<?php

namespace App\Models\Context;

use App\Models\Compliance\LegalRequirement;
use App\Models\RegisterRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $name
 * @property string $category
 * @property string $influence
 * @property string $interest
 * @property string $strategy
 * @property bool $is_active
 * @property ?int $owner_id
 * @property ?Carbon $review_date
 */
class InterestedParty extends RegisterRecord
{
    protected $table = 'interested_parties';

    protected static ?string $codePrefix = 'ILT';

    protected $casts = [
        'review_date' => 'date',
        'is_active' => 'boolean',
        'compliance_obligation' => 'boolean',
    ];

    /** @return BelongsTo<LegalRequirement, $this> */
    public function legalRequirement(): BelongsTo
    {
        return $this->belongsTo(LegalRequirement::class, 'legal_requirement_id');
    }

    /** @return BelongsTo<User, $this> */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
