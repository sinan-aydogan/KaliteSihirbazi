<?php

namespace App\Models\HumanResources\JobApplication;

use App\Enums\JobApplicationStatus;
use App\Models\Concerns\Auditable;
use App\Models\Department;
use App\Models\HumanResources\Employee\Employee;
use App\Models\HumanResources\JobDescription\JobDescription;
use App\Models\HumanResources\JobPosting\JobPosting;
use App\Models\User;
use App\Services\Sms\PhoneNumber;
use App\Traits\HasSequentialCode;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * A job application: the candidate's person data, the position applied for
 * and the interviews held. TCKN, phone, e-mail and address are personal data
 * under KVKK: stored encrypted, shown masked in lists, and looked up only by
 * exact match through the HMAC `*_hash` columns.
 *
 * @property int $id
 * @property string $code
 * @property string $first_name
 * @property string $last_name
 * @property string $position_applied
 * @property JobApplicationStatus $status
 * @property Carbon $application_date
 * @property string|null $national_id
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $address
 * @property int|null $referrer_employee_id
 * @property array<string, mixed>|null $custom_values
 * @property-read string $full_name
 */
class JobApplication extends Model implements HasMedia
{
    use Auditable, HasFactory, HasSequentialCode, InteractsWithMedia, SoftDeletes;

    /** Sensitive columns: never written to the audit trail. */
    protected array $auditExclude = [
        'national_id', 'national_id_hash', 'phone', 'phone_hash', 'email', 'email_hash', 'address',
    ];

    protected $fillable = [
        'code', 'first_name', 'last_name', 'position_applied', 'job_description_id', 'job_posting_id', 'department_id', 'source_id',
        'referrer_employee_id', 'application_date', 'status', 'birth_date', 'education_level',
        'experience_years', 'expected_salary', 'notes', 'custom_values',
        'national_id', 'phone', 'email', 'address', 'hired_employee_id', 'created_by',
    ];

    protected $hidden = [
        'national_id', 'national_id_hash', 'phone', 'phone_hash', 'email', 'email_hash', 'address',
    ];

    protected $appends = ['full_name', 'masked_phone', 'masked_email', 'masked_national_id'];

    protected function casts(): array
    {
        return [
            'status' => JobApplicationStatus::class,
            'application_date' => 'date',
            'birth_date' => 'date',
            'experience_years' => 'float',
            'expected_salary' => 'float',
            'custom_values' => 'array',
            'national_id' => 'encrypted',
            'phone' => 'encrypted',
            'email' => 'encrypted',
            'address' => 'encrypted',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $application) {
            $application->code ??= static::nextSequentialCode('BAS');
            $application->status ??= JobApplicationStatus::New;
        });

        static::saving(function (self $application) {
            foreach (['national_id', 'phone', 'email'] as $field) {
                if ($application->isDirty($field)) {
                    $application->{$field.'_hash'} = static::hashValue($field, $application->{$field});
                }
            }
        });
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cv');
        $this->addMediaCollection('attachments');
    }

    /** Lower-case / digits-only form used for both hashing and matching. */
    public static function normalizeValue(string $field, ?string $value): ?string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }

        return match ($field) {
            'national_id' => preg_replace('/\D+/', '', $value) ?: null,
            'phone' => PhoneNumber::normalize($value) ?? (preg_replace('/\D+/', '', $value) ?: null),
            'email' => mb_strtolower($value),
            default => $value,
        };
    }

    /** Keyed hash (HMAC-SHA256 with the app key) for exact-match lookup of an encrypted field. */
    public static function hashValue(string $field, ?string $value): ?string
    {
        $normalized = static::normalizeValue($field, $value);
        if ($normalized === null) {
            return null;
        }

        return hash_hmac('sha256', $field.':'.$normalized, (string) config('app.key'));
    }

    /** @param  Builder<JobApplication>  $query */
    public function scopeWhereSensitive(Builder $query, string $field, ?string $value): void
    {
        $hash = static::hashValue($field, $value);
        $query->where($field.'_hash', $hash ?? '__none__');
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    public function getMaskedPhoneAttribute(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->phone) ?? '';

        return $digits === '' ? null : str_repeat('*', max(strlen($digits) - 2, 0)).substr($digits, -2);
    }

    public function getMaskedEmailAttribute(): ?string
    {
        $email = (string) $this->email;
        if (! str_contains($email, '@')) {
            return null;
        }
        [$local, $domain] = explode('@', $email, 2);

        return mb_substr($local, 0, 1).'***@'.$domain;
    }

    public function getMaskedNationalIdAttribute(): ?string
    {
        $digits = (string) $this->national_id;

        return $digits === '' ? null : str_repeat('*', max(strlen($digits) - 2, 0)).substr($digits, -2);
    }

    /** @return BelongsTo<Department, $this> */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /** @return BelongsTo<JobDescription, $this> */
    public function jobDescription(): BelongsTo
    {
        return $this->belongsTo(JobDescription::class);
    }

    /** @return BelongsTo<JobPosting, $this> */
    public function jobPosting(): BelongsTo
    {
        return $this->belongsTo(JobPosting::class);
    }

    /** @return BelongsTo<JobApplicationSource, $this> */
    public function source(): BelongsTo
    {
        return $this->belongsTo(JobApplicationSource::class, 'source_id');
    }

    /** @return BelongsTo<Employee, $this> */
    public function referrer(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'referrer_employee_id');
    }

    /** @return BelongsTo<Employee, $this> */
    public function hiredEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'hired_employee_id');
    }

    /** @return BelongsTo<User, $this> */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** @return HasMany<Interview, $this> */
    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class)->orderByDesc('scheduled_at')->orderByDesc('id');
    }
}
