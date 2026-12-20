<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Services\Ai\OutputSchema;
use App\Services\Ai\PersonalDataMasker;
use App\Services\Ai\Tools\ToolRegistry;
use Closure;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;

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
        // the document module's agents: drafting, correcting on instruction, scoring a version for approval, and the helper (questions, translation, summaries)
        'document_author' => 'Doküman Yazımı',
        'document_revision' => 'Doküman Revizyonu (talimatla düzeltme)',
        'document_review' => 'Doküman İnceleme ve Puanlama',
        'document_assistant' => 'Doküman Asistanı (soru-cevap, çeviri, özet)',
        // not a suggestion module: the embedding agent (see EMBEDDING_CODE) only holds the embedding service and model
        'embedding' => 'Gömme (Embedding) — doküman araması',
    ];

    /** The built-in embedding agent: it writes nothing, it only names the service and model that turn documents and questions into vectors. */
    public const EMBEDDING_CODE = 'embedding-agent';

    public function isEmbeddingAgent(): bool
    {
        return $this->module_key === 'embedding';
    }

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

    /** Whether what this agent is sent has personal data hidden: always for personal-data modules, else by the agent's setting. */
    public function masksPersonalData(): bool
    {
        return $this->handlesPersonalData() || $this->mask_personal_data;
    }

    /**
     * The masking rules in force (keys of PersonalDataMasker::RULES). An agent that has none chosen
     * uses all of them; a personal-data module's agent is never left without masking.
     *
     * @return list<string>
     */
    public function maskRules(): array
    {
        $chosen = array_values(array_intersect($this->mask_rules ?? [], array_keys(PersonalDataMasker::RULES)));

        return $chosen === [] ? array_keys(PersonalDataMasker::RULES) : $chosen;
    }

    /** "Local only": the agent's data never reaches a service outside the organization, backups included, with no acknowledgement that could lift it. */
    public function restrictsToLocal(): bool
    {
        return (bool) $this->local_only;
    }

    /**
     * Who may run the agent: with no roles chosen, anyone the module's own permission lets in; otherwise
     * people holding one of the chosen roles. A system administrator may always.
     */
    public function isRunnableBy(?User $user): bool
    {
        $roles = array_filter((array) $this->allowed_roles);

        if ($roles === []) {
            return true;
        }

        if (! $user) {
            return false;
        }

        return $user->isSystemAdministrator() || $user->roles->pluck('id')->intersect($roles)->isNotEmpty();
    }

    /**
     * The agent behind a module's "AI" button: the module's own, else the general one. Null when none is set up.
     */
    public static function resolveFor(string $moduleKey): ?self
    {
        return static::where('module_key', $moduleKey)->where('is_active', true)->orderByDesc('is_default')->first()
            ?? static::whereNull('module_key')->where('is_active', true)->orderByDesc('is_default')->first();
    }

    /** Whether the person may use the module's AI button (true when no agent is set up: the dialog says so itself). */
    public static function accessibleFor(string $moduleKey, ?User $user): bool
    {
        $agent = static::resolveFor($moduleKey);

        return $agent === null || $agent->isRunnableBy($user);
    }

    /** The module's own active agent (default first); never falls back to another module's. */
    public static function activeFor(string $moduleKey): ?self
    {
        return static::where('module_key', $moduleKey)->where('is_active', true)->orderByDesc('is_default')->orderBy('id')->first();
    }

    /** What a draft holds: the instructions and the settings that decide how the agent answers. */
    public const DRAFT_FIELDS = ['system_instructions', 'model', 'temperature', 'top_p', 'max_tokens'];

    /**
     * The services to try, in order: the agent's own, then its backups. Each target is
     * ['provider' => AiProvider, 'model' => ?string, 'primary' => bool]; the own service's null model
     * means "the agent's own setting, else the service's default". Backups of an agent that works on personal data must run
     * inside the organization (KVKK), so any other service is left out here even if one got saved.
     *
     * @return list<array{provider: AiProvider, model: ?string, primary: bool}>
     */
    public function serviceTargets(): array
    {
        $targets = $this->provider ? [['provider' => $this->provider, 'model' => null, 'primary' => true]] : [];

        foreach ($this->fallbacks ?? [] as $entry) {
            $provider = AiProvider::where('is_active', true)->find($entry['ai_provider_id'] ?? null);

            if (! $provider || $provider->id === $this->ai_provider_id || (($this->handlesPersonalData() || $this->restrictsToLocal()) && ! $provider->runsLocally())) {
                continue;
            }

            $targets[] = ['provider' => $provider, 'model' => ($entry['model'] ?? null) ?: $provider->default_model, 'primary' => false];
        }

        return $targets;
    }

    public function hasDraft(): bool
    {
        return is_array($this->draft) && $this->draft !== [];
    }

    /**
     * Makes the saved draft the live agent: its instructions and settings replace the current ones,
     * the draft is cleared, and the change is a new version and an audit entry.
     * Returns the new version (null when the draft did not differ from what is live).
     */
    public function publishDraft(): ?AiAgentVersion
    {
        abort_unless($this->hasDraft(), 422, 'Yayınlanacak bir taslak yok.');

        $draft = $this->draft;
        $before = $this->versions()->first()?->version;

        self::withoutVersioning(fn () => $this->update([
            ...collect(self::DRAFT_FIELDS)->mapWithKeys(fn (string $field) => [$field => $draft[$field] ?? null])->all(),
            'draft' => null,
        ]));

        $version = $this->snapshot('Taslak yayınlandı');

        AuditLog::record($this, 'draft_published', $before ? ['version' => $before] : null, ['version' => $version?->version ?? $before]);

        return $version;
    }

    /** Whether saving the agent (or its memory / knowledge entries) records a new version; off while a rollback runs. */
    private static bool $versioning = true;

    protected static function booted(): void
    {
        // whatever way a schema arrives (form, import, rollback), it is stored in one canonical shape; unusable ones become "none"
        static::saving(function (AiAgent $agent) {
            if ($agent->isDirty('tools')) {
                $agent->tools = self::cleanTools($agent->tools);
            }

            if ($agent->isDirty('output_schema')) {
                $agent->output_schema = OutputSchema::from($agent->output_schema)?->toArray();
            }
        });

        static::saved(fn (AiAgent $agent) => $agent->snapshot());
    }

    /** Older migrations create agents before the versions table exists; they are versioned by the migration that adds it. */
    private static function versionsTableExists(): bool
    {
        static $exists = false;

        return $exists = $exists || Schema::hasTable('ai_agent_versions');
    }

    /** Runs $callback without recording versions on the way (the caller records the result itself). */
    public static function withoutVersioning(Closure $callback): mixed
    {
        $previous = self::$versioning;
        self::$versioning = false;

        try {
            return $callback();
        } finally {
            self::$versioning = $previous;
        }
    }

    /**
     * The parts of an agent that make up a version, in one comparable shape.
     *
     * @param  array<string, mixed>  $source
     * @return array<string, mixed>
     */
    public static function versionContent(array $source): array
    {
        return [
            'system_instructions' => (string) ($source['system_instructions'] ?? ''),
            'ai_provider_id' => isset($source['ai_provider_id']) ? (int) $source['ai_provider_id'] : null,
            'model' => filled($source['model'] ?? null) ? $source['model'] : null,
            'temperature' => isset($source['temperature']) ? round((float) $source['temperature'], 4) : null,
            'top_p' => isset($source['top_p']) ? round((float) $source['top_p'], 4) : null,
            'max_tokens' => isset($source['max_tokens']) ? (int) $source['max_tokens'] : null,
            'output_schema' => OutputSchema::from($source['output_schema'] ?? null)?->toArray(),
            'tools' => self::cleanTools($source['tools'] ?? null),
            'contexts' => collect($source['contexts'] ?? [])->map(fn ($c) => [
                'type' => $c['type'], 'title' => $c['title'], 'content' => $c['content'],
                'sort_order' => (int) $c['sort_order'], 'is_active' => (bool) $c['is_active'],
            ])->values()->all(),
        ];
    }

    /** @return array<string, mixed> */
    private function currentContent(): array
    {
        return self::versionContent($this->attributesToArray() + [
            'contexts' => $this->contexts()->orderBy('type')->orderBy('sort_order')->orderBy('id')
                ->get(['type', 'title', 'content', 'sort_order', 'is_active'])->toArray(),
        ]);
    }

    /**
     * Records the agent as it is now as a new version, unless it is the same as the latest one.
     * Called whenever the agent or its memory / knowledge entries are saved. Returns the new
     * version, or null when nothing changed (or versioning is switched off).
     */
    public function snapshot(?string $note = null): ?AiAgentVersion
    {
        if (! self::$versioning || ! $this->exists || $this->trashed() || ! self::versionsTableExists()) {
            return null;
        }

        $content = $this->currentContent();
        $latest = $this->versions()->orderByDesc('version')->first();

        if ($latest && $latest->content() === $content) {
            return null;
        }

        return $this->versions()->create([
            ...$content,
            'contexts' => $content['contexts'],
            'version' => ($latest?->version ?? 0) + 1,
            'change_note' => $note ?? ($latest ? null : 'İlk sürüm'),
            'created_by_id' => auth()->id(),
        ]);
    }

    /** The version the agent is at now (recorded first if it has none yet). */
    public function currentVersion(): AiAgentVersion
    {
        return $this->versions()->orderByDesc('version')->first() ?? $this->snapshot();
    }

    public function versions(): HasMany
    {
        return $this->hasMany(AiAgentVersion::class)->orderByDesc('version');
    }

    /** Long free text: still audited on create/update/delete, just not field-by-field diffed. */
    protected array $auditExclude = ['system_instructions', 'draft'];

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
        'draft',
        'fallbacks',
        'mask_personal_data',
        'mask_rules',
        'local_only',
        'allowed_roles',
        'output_schema',
        'tools',
        'rag',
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
        'draft' => 'array',
        'fallbacks' => 'array',
        'mask_personal_data' => 'boolean',
        'mask_rules' => 'array',
        'local_only' => 'boolean',
        'allowed_roles' => 'array',
        'output_schema' => 'array',
        'tools' => 'array',
        'rag' => 'array',
        'is_default' => 'boolean',
        'is_active' => 'boolean',
        'is_protected' => 'boolean',
    ];

    /**
     * What the model is told as its standing instructions: the written instructions followed by the
     * agent's active memory and knowledge-base entries. $instructions replaces the stored text
     * (an unsaved draft being tried out) without touching the agent.
     */
    /**
     * The tool keys the registry knows, in a stable order; null when none (an agent that works on personal data gets none).
     *
     * @return list<string>|null
     */
    public static function cleanTools(mixed $keys): ?array
    {
        $known = array_values(array_intersect(ToolRegistry::keys(), array_map('strval', is_array($keys) ? $keys : [])));

        return $known === [] ? null : $known;
    }

    /** @return list<string> the tools this agent may call */
    public function toolKeys(): array
    {
        return $this->handlesPersonalData() ? [] : (self::cleanTools($this->tools) ?? []);
    }

    /** The shape the agent answers in, or null for free text. */
    public function outputSchema(): ?OutputSchema
    {
        return OutputSchema::from($this->output_schema);
    }

    public function composedInstructions(?string $instructions = null, bool $withContexts = true): string
    {
        $text = $instructions ?? $this->system_instructions;

        if (! $withContexts) {
            return $text;
        }

        foreach (['memory' => 'Hafıza (her zaman dikkate al)', 'knowledge' => 'Bilgi tabanı (gerektiğinde başvur)'] as $type => $heading) {
            $entries = $this->contexts()->where('type', $type)->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();

            if ($entries->isNotEmpty()) {
                $text .= "\n\n## {$heading}\n".$entries->map(fn (AiAgentContext $entry) => "### {$entry->title}\n{$entry->content}")->implode("\n\n");
            }
        }

        return $text;
    }

    /** @return BelongsTo<AiProvider, $this> */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(AiProvider::class, 'ai_provider_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function comparisons(): HasMany
    {
        return $this->hasMany(AiAgentComparison::class);
    }

    public function evalCases(): HasMany
    {
        return $this->hasMany(AiAgentEvalCase::class);
    }

    public function evalRuns(): HasMany
    {
        return $this->hasMany(AiAgentEvalRun::class)->latest('id');
    }

    /** @return HasMany<AiAgentDocument, $this> */
    public function documents(): HasMany
    {
        return $this->hasMany(AiAgentDocument::class);
    }

    /**
     * How document passages are found: the embedding service and model (null = keyword search) and how many passages are used.
     *
     * @return array{provider_id: ?int, model: ?string, top_k: int}
     */
    public function ragSettings(): array
    {
        // no setting at all: the built-in embedding model (keywords until it is installed); a service picked: that one;
        // a setting saved without a service (before modes existed): keyword search, as it was then
        $mode = $this->rag['mode'] ?? (isset($this->rag['provider_id']) ? 'custom' : (blank($this->rag) ? 'default' : 'keyword'));

        return [
            'mode' => in_array($mode, ['default', 'keyword', 'custom'], true) ? $mode : 'default',
            'provider_id' => isset($this->rag['provider_id']) ? (int) $this->rag['provider_id'] : null,
            'model' => filled($this->rag['model'] ?? null) ? (string) $this->rag['model'] : null,
            'top_k' => max(1, min(10, (int) ($this->rag['top_k'] ?? 4))),
        ];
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
