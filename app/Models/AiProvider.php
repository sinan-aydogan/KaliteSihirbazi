<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AiProvider extends Model
{
    use Auditable, HasFactory, SoftDeletes;

    /** Never written to the audit trail: the raw secret must not leak into history records. */
    protected array $auditExclude = ['api_key'];

    /** Never serialized to the browser: the decrypted key would otherwise leak into every table/edit payload. */
    protected $hidden = ['api_key'];

    protected $fillable = [
        'name',
        'driver',
        'api_schema',
        'api_key',
        'base_url',
        'default_model',
        'extra_config',
        'is_active',
        'is_default',
    ];

    protected $casts = [
        'api_key' => 'encrypted',
        'extra_config' => 'array',
        'is_active' => 'boolean',
        'is_default' => 'boolean',
    ];

    public function agents(): HasMany
    {
        return $this->hasMany(AiAgent::class);
    }
}
