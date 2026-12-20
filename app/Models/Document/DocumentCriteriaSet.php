<?php

namespace App\Models\Document;

use App\Models\Concerns\Auditable;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * What a document is judged on when the review agent scores it: a list of weighted criteria and a pass mark.
 * A set with no document type applies to every type.
 */
class DocumentCriteriaSet extends Model
{
    use Auditable, SoftDeletes;

    /** More than this would not fit the review agent's answer (two fields per criterion). */
    public const MAX_CRITERIA = 12;

    protected $fillable = ['name', 'description', 'document_type_id', 'pass_score', 'version', 'is_active', 'created_by'];

    protected $casts = ['pass_score' => 'integer', 'version' => 'integer', 'is_active' => 'boolean'];

    public function documentType(): BelongsTo
    {
        return $this->belongsTo(DocumentType::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** @return HasMany<DocumentCriterion, $this> */
    public function criteria(): HasMany
    {
        return $this->hasMany(DocumentCriterion::class)->orderBy('sort_order')->orderBy('id');
    }

    /** Active sets that apply to the type: its own first, then the general ones. */
    public function scopeFor(Builder $query, ?int $documentTypeId): Builder
    {
        return $query->where('is_active', true)
            ->where(fn (Builder $q) => $q->whereNull('document_type_id')->when($documentTypeId, fn (Builder $q) => $q->orWhere('document_type_id', $documentTypeId)))
            ->orderByRaw('document_type_id IS NULL')
            ->orderBy('id');
    }

    /**
     * The criteria as a scorecard keeps them.
     *
     * @return list<array{id: int, name: string, description: ?string, weight: int, is_mandatory: bool, min_score: int}>
     */
    public function snapshot(): array
    {
        return $this->criteria->map(fn (DocumentCriterion $c) => [
            'id' => $c->id,
            'name' => $c->name,
            'description' => $c->description,
            'weight' => $c->weight,
            'is_mandatory' => $c->is_mandatory,
            'min_score' => $c->min_score,
        ])->values()->all();
    }

    /**
     * Replaces the criteria with the given list (matching rows by id, so a scorecard's reference stays meaningful)
     * and moves the set to a new version when anything changed.
     *
     * @param  list<array<string, mixed>>  $rows
     */
    public function syncCriteria(array $rows): void
    {
        $before = $this->criteria()->get()->map(fn ($c) => $c->only(['id', 'name', 'description', 'weight', 'is_mandatory', 'min_score']))->all();

        $keep = [];
        foreach (array_values($rows) as $index => $row) {
            $attributes = [
                'name' => $row['name'],
                'description' => $row['description'] ?? null,
                'weight' => (int) ($row['weight'] ?? 5),
                'is_mandatory' => (bool) ($row['is_mandatory'] ?? false),
                'min_score' => (int) ($row['min_score'] ?? 60),
                'sort_order' => $index,
            ];
            $existing = ! empty($row['id']) ? $this->criteria()->whereKey($row['id'])->first() : null;
            $criterion = $existing ?: new DocumentCriterion(['document_criteria_set_id' => $this->id]);
            $criterion->fill($attributes)->save();
            $keep[] = $criterion->id;
        }

        $this->criteria()->whereNotIn('id', $keep)->delete();

        $after = $this->criteria()->get()->map(fn ($c) => $c->only(['id', 'name', 'description', 'weight', 'is_mandatory', 'min_score']))->all();
        if ($before !== $after) {
            $this->increment('version');
        }
        $this->unsetRelation('criteria');
    }
}
