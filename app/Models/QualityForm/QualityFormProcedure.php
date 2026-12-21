<?php

namespace App\Models\QualityForm;

use App\Enums\QualityForm\ProcedureAccessMode;
use Illuminate\Database\Eloquent\Relations\Pivot;

/** A procedure (document) attached to a quality form, with who may open it. */
class QualityFormProcedure extends Pivot
{
    protected $table = 'quality_form_procedures';

    public $incrementing = true;

    protected function casts(): array
    {
        return [
            'access_mode' => ProcedureAccessMode::class,
            'allowed_user_ids' => 'array',
            'allowed_role_ids' => 'array',
        ];
    }
}
