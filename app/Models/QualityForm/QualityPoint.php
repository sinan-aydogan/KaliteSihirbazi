<?php

namespace App\Models\QualityForm;

use App\Models\Concerns\Auditable;
use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** A station on the production line where operators record quality checks. */
class QualityPoint extends Model
{
    use Auditable;

    protected $fillable = [
        'code',
        'name',
        'description',
        'department_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /** @return BelongsTo<Department, $this> */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /** @return BelongsToMany<QualityForm, $this> */
    public function forms(): BelongsToMany
    {
        return $this->belongsToMany(QualityForm::class, 'quality_point_forms')->withTimestamps();
    }

    /** @return BelongsToMany<User, $this> */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'quality_point_users')
            ->withPivot('can_view_history')
            ->withTimestamps();
    }

    /** @return HasMany<QualityMeasurement, $this> */
    public function measurements(): HasMany
    {
        return $this->hasMany(QualityMeasurement::class);
    }
}
