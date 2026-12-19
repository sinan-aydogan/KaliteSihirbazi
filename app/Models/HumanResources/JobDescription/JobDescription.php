<?php

namespace App\Models\HumanResources\JobDescription;

use App\Models\Concerns\Auditable;
use App\Models\Department;
use App\Models\HumanResources\Education\EducationType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobDescription extends Model
{
    use Auditable, HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'code',
        'name',
        'description',
        'staff_type',
        'department_id',
        'responsibilities',
        'powers',
        'skills',
        'working_conditions',
        'working_tools',
        'working_hours',
        'overtime_status',
        'travel_status',
        'status',
        'requirements',
        'salary_min',
        'salary_max',
        'is_shift_work',
        'shift_details',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'responsibilities' => 'array',
        'powers' => 'array',
        'requirements' => 'array',
        'skills' => 'array',
        'working_conditions' => 'array',
        'working_tools' => 'array',
        'working_hours' => 'array',
        'overtime_status' => 'array',
        'travel_status' => 'array',
        'status' => 'boolean',
        'salary_min' => 'float',
        'salary_max' => 'float',
        'is_shift_work' => 'boolean',
    ];

    // The department of the job description
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    // The employees ever assigned to this job description
    public function assignments(): HasMany
    {
        return $this->hasMany(JobDescriptionAssignment::class);
    }

    // The training types required to hold this job description
    public function educationTypes(): BelongsToMany
    {
        return $this->belongsToMany(EducationType::class, 'job_description_education_types');
    }
}
