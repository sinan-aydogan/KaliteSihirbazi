<?php

namespace App\Models;

use App\Casts\EncryptedText;
use App\Services\Ai\AiAudit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AiAgentSuggestion extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'ai_agent_id',
        'ai_agent_version_id',
        'suggestable_type',
        'suggestable_id',
        'requested_by_id',
        'instruction_note',
        'target_fields',
        'applied_fields',
        'meta',
        'response_text',
        'prompt_text',
        'conversation_id',
        'prompt_tokens',
        'completion_tokens',
        'estimated_cost',
        'feedback',
        'feedback_reason',
        'structured_output',
    ];

    protected $casts = [
        // May carry candidate data (KVKK): unreadable if the database leaks without the app key
        'response_text' => EncryptedText::class,
        'instruction_note' => EncryptedText::class,
        'target_fields' => 'array',
        'applied_fields' => 'array',
        'meta' => 'array',
        'prompt_tokens' => 'integer',
        'completion_tokens' => 'integer',
        'estimated_cost' => 'decimal:4',
        'prompt_text' => EncryptedText::class,
        // may carry candidate data like response_text does
        'structured_output' => 'encrypted:array',
    ];

    /** Why a suggestion was not useful, as offered to the user. */
    public const FEEDBACK_REASONS = ['wrong', 'incomplete', 'irrelevant', 'tone', 'other'];

    /**
     * The form fields a suggestion for this kind of record may be applied to: the contract between
     * the suggestion and the page's form. Anything else is refused, so a client cannot claim to have
     * applied a suggestion to a field the module never offered.
     *
     * @return array<int, string>
     */
    public static function applicableFieldsFor(?string $suggestableType): array
    {
        return match ($suggestableType) {
            Capa::class => ['root_cause'],
            Problem::class => ['description'],
            default => [],
        };
    }

    /**
     * Remembers that the user put (a possibly edited copy of) the text into a form field.
     * Only the field, whether it was edited, who and when are kept: not the final text, which
     * lives on the form's own record once it is saved.
     */
    public function markApplied(string $field, bool $edited, User $user): void
    {
        $applied = collect($this->applied_fields ?? [])
            ->reject(fn ($entry) => ($entry['field'] ?? null) === $field)
            ->push(['field' => $field, 'edited' => $edited, 'applied_at' => now()->toIso8601String(), 'applied_by_id' => $user->id])
            ->values()
            ->all();

        $this->update(['applied_fields' => $applied]);

        app(AiAudit::class)->applied($this, $user, $field, $edited);
    }

    /**
     * Set when the agent's own service could not answer and a backup did: which service was skipped
     * and why, and which one answered. Shown to the person who asked.
     *
     * @return array{from: string, reason: string, to: ?string}|null
     */
    public function fallbackInfo(): ?array
    {
        $first = $this->meta['failovers'][0] ?? null;

        return $first ? ['from' => $first['provider'], 'reason' => $first['reason'], 'to' => $this->meta['provider'] ?? null] : null;
    }

    /** The document passages the answer was based on: [{n, title, heading}] (no text). @return list<array{n: int, title: string, heading: ?string}> */
    public function sourcesInfo(): array
    {
        return collect($this->meta['sources'] ?? [])->map(fn (array $s) => ['n' => $s['n'], 'title' => $s['title'], 'heading' => $s['heading'] ?? null])->values()->all();
    }

    /** A note for the person when the agent could not use its tools this time, else null. */
    public function toolsNotice(): ?string
    {
        return match ($this->meta['tools_skipped'] ?? null) {
            'unsupported', 'refused' => 'Bu model araç çağırmayı desteklemiyor; yanıt araçsız hazırlandı.',
            default => null,
        };
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(AiAgent::class, 'ai_agent_id');
    }

    public function agentVersion(): BelongsTo
    {
        return $this->belongsTo(AiAgentVersion::class, 'ai_agent_version_id');
    }

    public function suggestable(): MorphTo
    {
        return $this->morphTo();
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by_id');
    }
}
