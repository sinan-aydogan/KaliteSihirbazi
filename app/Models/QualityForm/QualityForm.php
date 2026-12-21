<?php

namespace App\Models\QualityForm;

use App\Enums\QualityForm\QualityFormVersionStatus;
use App\Models\Concerns\Auditable;
use App\Models\Department;
use App\Models\Document\Document;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class QualityForm extends Model
{
    use Auditable;

    protected $fillable = [
        'code',
        'name',
        'description',
        'document_id',
        'department_id',
        'creator_id',
        'current_version_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /** @return BelongsTo<Document, $this> */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    /** @return BelongsTo<Department, $this> */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /** @return BelongsTo<User, $this> */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /** @return HasMany<QualityFormVersion, $this> */
    public function versions(): HasMany
    {
        return $this->hasMany(QualityFormVersion::class);
    }

    /**
     * The version operators fill in today.
     *
     * @return BelongsTo<QualityFormVersion, $this>
     */
    public function currentVersion(): BelongsTo
    {
        return $this->belongsTo(QualityFormVersion::class, 'current_version_id');
    }

    /** @return HasOne<QualityFormVersion, $this> */
    public function draftVersion(): HasOne
    {
        return $this->hasOne(QualityFormVersion::class)->where('status', QualityFormVersionStatus::Draft);
    }

    /**
     * Procedures / work instructions from document management, in the order
     * operators see them.
     *
     * @return BelongsToMany<Document, $this>
     */
    public function procedures(): BelongsToMany
    {
        return $this->belongsToMany(Document::class, 'quality_form_procedures')
            ->using(QualityFormProcedure::class)
            ->withPivot('sort_order', 'access_mode', 'allowed_user_ids', 'allowed_role_ids')
            ->orderByPivot('sort_order')
            ->withTimestamps();
    }

    /** @return BelongsToMany<QualityPoint, $this> */
    public function qualityPoints(): BelongsToMany
    {
        return $this->belongsToMany(QualityPoint::class, 'quality_point_forms')->withTimestamps();
    }

    /** @return HasMany<QualityMeasurement, $this> */
    public function measurements(): HasMany
    {
        return $this->hasMany(QualityMeasurement::class);
    }
}
