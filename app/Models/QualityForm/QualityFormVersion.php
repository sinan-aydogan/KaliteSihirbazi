<?php

namespace App\Models\QualityForm;

use App\Enums\QualityForm\QualityFormVersionStatus;
use App\Models\Concerns\Auditable;
use App\Models\Document\DocumentVersion;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property list<array<string, mixed>> $fields
 * @property list<array<string, mixed>> $rules
 */
class QualityFormVersion extends Model
{
    use Auditable;

    protected $fillable = [
        'quality_form_id',
        'version',
        'status',
        'fields',
        'rules',
        'change_note',
        'document_version_id',
        'created_by',
        'published_by',
        'published_at',
        'retired_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => QualityFormVersionStatus::class,
            'fields' => 'array',
            'rules' => 'array',
            'published_at' => 'datetime',
            'retired_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<QualityForm, $this> */
    public function form(): BelongsTo
    {
        return $this->belongsTo(QualityForm::class, 'quality_form_id');
    }

    /**
     * The approved DMS revision this form version was released under.
     *
     * @return BelongsTo<DocumentVersion, $this>
     */
    public function documentVersion(): BelongsTo
    {
        return $this->belongsTo(DocumentVersion::class);
    }

    /** @return BelongsTo<User, $this> */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** @return BelongsTo<User, $this> */
    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    /** @return HasMany<QualityMeasurement, $this> */
    public function measurements(): HasMany
    {
        return $this->hasMany(QualityMeasurement::class);
    }

    public function isDraft(): bool
    {
        return $this->status === QualityFormVersionStatus::Draft;
    }

    /** @return array<string, mixed>|null */
    public function field(string $key): ?array
    {
        return collect($this->fields)->firstWhere('key', $key);
    }
}
