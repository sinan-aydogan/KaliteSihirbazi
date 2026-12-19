<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AiAgent extends Model
{
    use Auditable, HasFactory, SoftDeletes;

    /**
     * The only module_key values an "AI suggest" button actually looks up
     * (App\Http\Controllers\AiAgentSuggestionController): the single place
     * to add one when a new module gets AI suggestions wired in.
     */
    public const MODULES = [
        'capa' => 'DÖF (Düzeltici/Önleyici Faaliyet)',
        'problem' => 'Uygunsuzluk',
        'job_application' => 'İş Başvurusu',
    ];

    /**
     * Modules whose agent is handed personal data (KVKK): they are never
     * served by the module-less general agent, and a provider that is not
     * self-hosted needs an explicit acknowledgement on every request.
     */
    public const PERSONAL_DATA_MODULES = ['job_application'];

    public function handlesPersonalData(): bool
    {
        return in_array($this->module_key, self::PERSONAL_DATA_MODULES, true);
    }

    /** The module's own active agent (default first); never falls back to another module's. */
    public static function activeFor(string $moduleKey): ?self
    {
        return static::where('module_key', $moduleKey)->where('is_active', true)->orderByDesc('is_default')->orderBy('id')->first();
    }

    /** Long free text: still audited on create/update/delete, just not field-by-field diffed. */
    protected array $auditExclude = ['system_instructions'];

    protected $fillable = [
        'code',
        'name',
        'description',
        'ai_provider_id',
        'model',
        'system_instructions',
        'temperature',
        'top_p',
        'max_tokens',
        'module_key',
        'is_default',
        'is_active',
        'is_protected',
        'created_by_id',
    ];

    protected $casts = [
        'temperature' => 'float',
        'top_p' => 'float',
        'max_tokens' => 'integer',
        'is_default' => 'boolean',
        'is_active' => 'boolean',
        'is_protected' => 'boolean',
    ];

    /** @return BelongsTo<AiProvider, $this> */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(AiProvider::class, 'ai_provider_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function contexts(): HasMany
    {
        return $this->hasMany(AiAgentContext::class);
    }

    public function memories(): HasMany
    {
        return $this->contexts()->where('type', 'memory');
    }

    public function knowledgeBase(): HasMany
    {
        return $this->contexts()->where('type', 'knowledge');
    }

    public function suggestions(): HasMany
    {
        return $this->hasMany(AiAgentSuggestion::class);
    }
}
