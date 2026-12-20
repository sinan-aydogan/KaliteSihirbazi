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
        'rate_limit_per_minute',
        'price_input_per_million',
        'price_output_per_million',
        'model_prices',
        'extra_config',
        'is_active',
        'is_default',
    ];

    /** Built-in local models: the app's own llama.cpp engine, no address to enter (see config ai.local). */
    public const DRIVER_LOCAL = 'local';

    protected $appends = ['is_local'];

    protected $casts = [
        'api_key' => 'encrypted',
        'extra_config' => 'array',
        'model_prices' => 'array',
        'is_active' => 'boolean',
        'is_default' => 'boolean',
    ];

    /**
     * Whether requests to this provider stay inside the organization's own
     * network (KVKK: personal data analysed by an agent must not leave it).
     * Only the self-hosted drivers qualify, and only when the address is the
     * machine itself or a private-network host; a bare Docker/LAN host name
     * ("ollama", "host.docker.internal") counts, a public domain does not.
     */
    public function runsLocally(): bool
    {
        if (! in_array($this->driver, [self::DRIVER_LOCAL, 'ollama', 'openai-compatible'], true) || blank($this->endpoint())) {
            return false;
        }

        $host = parse_url((string) $this->endpoint(), PHP_URL_HOST);
        if (! is_string($host) || $host === '') {
            return false;
        }
        $host = strtolower(trim($host, '[]'));

        if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
            return filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false;
        }

        return ! str_contains($host, '.')
            || str_ends_with($host, '.local')
            || str_ends_with($host, '.localhost')
            || str_ends_with($host, '.internal');
    }

    public function usesLocalEngine(): bool
    {
        return $this->driver === self::DRIVER_LOCAL;
    }

    /** The address requests go to: for the built-in "local" driver the app's own engine on this machine, otherwise what was entered. */
    public function endpoint(): ?string
    {
        return $this->usesLocalEngine() ? 'http://127.0.0.1:'.(int) config('ai.local.port').'/v1' : $this->base_url;
    }

    public function getIsLocalAttribute(): bool
    {
        return $this->runsLocally();
    }

    public function agents(): HasMany
    {
        return $this->hasMany(AiAgent::class);
    }
}
