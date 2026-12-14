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
    ];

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
