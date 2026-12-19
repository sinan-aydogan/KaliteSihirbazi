<?php

namespace App\Models;

use App\Enums\Document\DocumentAuthorityRole;
use App\Models\Concerns\Auditable;
use App\Models\Document\DistributionPoint;
use App\Models\Document\DocumentType;
use App\Models\Document\DocumentTypeAuthority;
use App\Models\HumanResources\Employee\Employee;
use App\Models\QualityForm\QualityPoint;
use App\Services\Sms\PhoneNumber;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property ?string $accountable_type
 * @property ?int $accountable_id
 */
class User extends Authenticatable implements HasMedia
{
    use Auditable, HasApiTokens;

    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use HasRoles;
    use InteractsWithMedia;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'is_active',
        'must_change_password',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
        'must_change_password' => 'boolean',
        'last_login_at' => 'datetime',
    ];

    /** Defaults for new accounts, matching the column defaults. */
    protected $attributes = [
        'is_active' => true,
        'must_change_password' => false,
    ];

    protected $appends = [
        'profile_photo_path',
        'profile_photo_url',
    ];

    public const AVATAR_COLLECTION = 'UseAvatars';

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(self::AVATAR_COLLECTION)
            ->singleFile()
            ->acceptsMimeTypes([
                'image/jpeg',
                'image/png',
                'image/webp',
            ]);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('avatar')
            ->nonQueued()
            ->performOnCollections(self::AVATAR_COLLECTION)
            ->fit(Fit::Crop, 512, 512)
            ->format('webp')
            ->quality(82);
    }

    public function getProfilePhotoPathAttribute(): ?string
    {
        return $this->getFirstMedia(self::AVATAR_COLLECTION)?->getPath();
    }

    public function getProfilePhotoUrlAttribute(): string
    {
        $avatar = $this->getFirstMedia(self::AVATAR_COLLECTION);

        return $avatar?->getUrl('avatar') ?? asset('assets/images/default/user-avatar.svg');
    }

    /**
     * Get the parent accountable model (staff, customer or vendor).
     *
     * @return MorphTo<Model, $this>
     */
    public function accountable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Document-type-scoped authorities (author/reviewer/approver/viewer) granted to this user.
     *
     * @return HasMany<DocumentTypeAuthority>
     */
    public function documentTypeAuthorities(): HasMany
    {
        return $this->hasMany(DocumentTypeAuthority::class);
    }

    public function hasDocumentAuthority(DocumentType $documentType, DocumentAuthorityRole $role): bool
    {
        return $this->documentTypeAuthorities()
            ->where('document_type_id', $documentType->id)
            ->where('role', $role)
            ->exists();
    }

    /**
     * Distribution points this user is a member of (view access + read-acknowledgment audience).
     *
     * @return BelongsToMany<DistributionPoint>
     */
    public function distributionPoints(): BelongsToMany
    {
        return $this->belongsToMany(DistributionPoint::class, 'distribution_point_user')->withTimestamps();
    }

    /**
     * Quality points this user records measurements at (the terminal screen).
     *
     * @return BelongsToMany<QualityPoint, $this>
     */
    public function qualityPoints(): BelongsToMany
    {
        return $this->belongsToMany(QualityPoint::class, 'quality_point_users')
            ->withPivot('can_view_history')
            ->withTimestamps();
    }

    /** Mobile number for SMS, from the employee card: work phone first, then personal. */
    public function smsPhone(): ?string
    {
        $employee = $this->accountable;

        if (! $employee instanceof Employee) {
            return null;
        }

        $contact = (array) $employee->contact_info;

        return PhoneNumber::normalize(data_get($contact, 'work.phone'))
            ?? PhoneNumber::normalize(data_get($contact, 'personal.phone'));
    }

    /** The all-powerful role (see Gate::before): the only one that may erase archived records for good. */
    public function isSystemAdministrator(): bool
    {
        return $this->hasRole('Sistem Yöneticisi');
    }
}
