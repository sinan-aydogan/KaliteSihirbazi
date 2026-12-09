<?php

namespace App\Models;

use App\Enums\NonconformityDisposition;
use App\Enums\ProblemSeverity;
use App\Enums\ProblemStatus;
use App\Models\Concerns\Auditable;
use App\Models\HumanResources\Education\Education;
use App\Models\QualityForm\QualityMeasurement;
use App\Traits\HasSequentialCode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Problem extends Model
{
    use Auditable, HasFactory, HasSequentialCode;

    protected $fillable = [
        'audit_id',
        'audit_checklist_answer_id',
        'risk_id',
        'customer_complaint_id',
        'quality_measurement_id',
        'title',
        'description',
        'immediate_action',
        'immediate_action_at',
        'immediate_action_by_id',
        'problem_source_type_id',
        'severity',
        'status',
        'detected_by_id',
        'department_id',
        'supplier_id',
        'detected_date',
        'closed_at',
        'product_name',
        'lot_number',
        'quantity',
        'unit',
        'disposition',
        'disposition_note',
        'disposition_by_id',
        'disposition_at',
    ];

    protected $casts = [
        'severity' => ProblemSeverity::class,
        'status' => ProblemStatus::class,
        'detected_date' => 'date',
        'closed_at' => 'datetime',
        'immediate_action_at' => 'datetime',
        'quantity' => 'decimal:3',
        'disposition' => NonconformityDisposition::class,
        'disposition_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Problem $problem) {
            if (empty($problem->code)) {
                $problem->code = static::nextCode();
            }
        });
    }

    protected static function nextCode(): string
    {
        return static::nextSequentialCode('UYG');
    }

    public function capas(): HasMany
    {
        return $this->hasMany(Capa::class);
    }

    public function trainings(): HasMany
    {
        return $this->hasMany(Education::class);
    }

    public function audit(): BelongsTo
    {
        return $this->belongsTo(Audit::class);
    }

    public function checklistAnswer(): BelongsTo
    {
        return $this->belongsTo(AuditChecklistAnswer::class, 'audit_checklist_answer_id');
    }

    public function risk(): BelongsTo
    {
        return $this->belongsTo(Risk::class);
    }

    public function customerComplaint(): BelongsTo
    {
        return $this->belongsTo(CustomerComplaint::class);
    }

    public function problemSourceType(): BelongsTo
    {
        return $this->belongsTo(ProblemSourceType::class);
    }

    public function detectedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'detected_by_id');
    }

    public function immediateActionBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'immediate_action_by_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /** @return BelongsTo<QualityMeasurement, $this> */
    /** @return BelongsTo<Supplier, $this> */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function qualityMeasurement(): BelongsTo
    {
        return $this->belongsTo(QualityMeasurement::class);
    }

    /** @return BelongsTo<User, $this> */
    public function dispositionBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disposition_by_id');
    }
}
