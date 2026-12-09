<?php

namespace App\Models;

use App\Enums\Supplier\SupplierApprovalStatus;
use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    use Auditable, HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'code',
        'name',
        'contact_info',
        'notes',
        'is_active',
        'approval_status',
        'approval_note',
        'approval_changed_at',
        'approval_changed_by_id',
        'evaluation_period_months',
        'next_evaluation_date',
        'last_score',
        'last_grade',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'contact_info' => 'array',
        'notes' => 'array',
        'is_active' => 'boolean',
        'approval_status' => SupplierApprovalStatus::class,
        'approval_changed_at' => 'datetime',
        'evaluation_period_months' => 'integer',
        'next_evaluation_date' => 'date',
        'last_score' => 'decimal:2',
    ];

    // Supplier's types
    public function types(): BelongsToMany
    {
        return $this->belongsToMany(SupplierType::class, 'supplier_type_supplier', 'supplier_id', 'supplier_type_id')->withTimestamps();
    }

    // Supplier's Tags
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(SupplierTag::class, 'supplier_tag_supplier', 'supplier_id', 'supplier_tag_id')->withTimestamps();
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(CustomerComplaint::class);
    }

    /** @return HasMany<SupplierEvaluation, $this> */
    public function evaluations(): HasMany
    {
        return $this->hasMany(SupplierEvaluation::class)->latest('evaluated_at')->latest('id');
    }

    /**
     * Nonconformities caused by this supplier (incoming goods, services).
     *
     * @return HasMany<Problem, $this>
     */
    public function problems(): HasMany
    {
        return $this->hasMany(Problem::class);
    }

    /**
     * Corrective actions requested from this supplier (SCAR).
     *
     * @return HasMany<Capa, $this>
     */
    public function capas(): HasMany
    {
        return $this->hasMany(Capa::class);
    }

    /** @return BelongsTo<User, $this> */
    public function approvalChangedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approval_changed_by_id');
    }
}
