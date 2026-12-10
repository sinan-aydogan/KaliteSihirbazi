<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Traits\HasSequentialCode;
use Illuminate\Database\Eloquent\Model;

/**
 * Base of register records (App\Registers): audited, with a yearly code
 * such as "OLY-2026-001" when the table has a code column.
 *
 * @property int $id
 * @property ?string $code
 */
abstract class RegisterRecord extends Model
{
    use Auditable, HasSequentialCode;

    protected $guarded = ['id', 'code', 'created_at', 'updated_at'];

    /** Prefix of the yearly code, or null when the table has none */
    protected static ?string $codePrefix = null;

    protected static function booted(): void
    {
        static::creating(function (self $record) {
            if (static::$codePrefix !== null && empty($record->code)) {
                $record->code = static::nextSequentialCode(static::$codePrefix);
            }
        });
    }
}
