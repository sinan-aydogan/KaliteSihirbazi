<?php

namespace App\Models\Customer;

use App\Models\Customer;
use App\Models\RegisterRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $customer_id
 * @property Carbon $survey_date
 * @property ?float $average
 * @property ?int $nps
 * @property ?string $nps_group
 */
class CustomerSurvey extends RegisterRecord
{
    protected $table = 'customer_surveys';

    protected static ?string $codePrefix = 'MMA';

    protected $casts = ['survey_date' => 'date', 'average' => 'float'];

    /** @return BelongsTo<Customer, $this> */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /** @return BelongsTo<User, $this> */
    public function responsible(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_id');
    }
}
