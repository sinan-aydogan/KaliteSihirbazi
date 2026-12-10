<?php

namespace App\Models\Fmea;

use App\Models\RegisterRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $fmea_id
 * @property string $step
 * @property string $failure_mode
 * @property int $severity
 * @property int $occurrence
 * @property int $detection
 * @property int $rpn
 * @property string $action_priority
 * @property ?int $responsible_id
 * @property ?Carbon $target_date
 * @property ?Carbon $completed_at
 */
class FmeaItem extends RegisterRecord
{
    protected $table = 'fmea_items';

    protected static ?string $codePrefix = 'FMS';

    protected $casts = ['special_characteristic' => 'boolean', 'target_date' => 'date', 'completed_at' => 'date'];

    /** @return BelongsTo<Fmea, $this> */
    public function fmea(): BelongsTo
    {
        return $this->belongsTo(Fmea::class);
    }

    /** @return BelongsTo<User, $this> */
    public function responsible(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_id');
    }

    /** Action priority H / M / L from config/fmea.php */
    public static function actionPriority(int $s, int $o, int $d): string
    {
        $band = fn (int $v, array $floors) => collect($floors)->first(fn ($f) => $v >= $f) ?? 1;
        $table = config('fmea.action_priority');
        $row = $table[$band($s, [9, 7, 4, 2, 1])][$band($o, [8, 6, 4, 2, 1])];
        $col = $d >= 7 ? 0 : ($d >= 5 ? 1 : ($d >= 2 ? 2 : 3));

        return $row[$col];
    }
}
