<?php

namespace App\Models;

use App\Enums\CapaStatus;
use App\Enums\CapaType;
use App\Models\Concerns\Auditable;
use App\Models\HumanResources\Education\Education;
use App\Traits\HasSequentialCode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Capa extends Model
{
    use Auditable, HasFactory, HasSequentialCode;

    protected $fillable = [
        'problem_id',
        'supplier_id',
        'title',
        'type',
        'description',
        'capa_source_type_id',
        'source_id',
        'root_cause',
        'root_cause_analysis',
        'status',
        'opened_by_id',
        'responsible_id',
        'due_date',
        'closed_at',
    ];

    protected $casts = [
        'type' => CapaType::class,
        'status' => CapaStatus::class,
        'due_date' => 'date',
        'closed_at' => 'datetime',
        'root_cause_analysis' => 'array',
    ];

    protected static function booted(): void
    {
        static::creating(function (Capa $capa) {
            if (empty($capa->code)) {
                $capa->code = static::nextCode();
            }
        });
    }

    protected static function nextCode(): string
    {
        return static::nextSequentialCode('DOF');
    }

    public function problem(): BelongsTo
    {
        return $this->belongsTo(Problem::class);
    }

    /**
     * Set when the CAPA is requested from a supplier (SCAR).
     *
     * @return BelongsTo<Supplier, $this>
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function capaSourceType(): BelongsTo
    {
        return $this->belongsTo(CapaSourceType::class);
    }

    public function actions(): HasMany
    {
        return $this->hasMany(CapaAction::class);
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(CapaVerification::class);
    }

    public function trainings(): HasMany
    {
        return $this->hasMany(Education::class);
    }

    public function openedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'opened_by_id');
    }

    public function responsible(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_id');
    }

    public function isOverdue(): bool
    {
        return ! $this->status->isClosed() && $this->due_date->isPast();
    }
}
