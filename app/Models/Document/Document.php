<?php

namespace App\Models\Document;

use App\Enums\Document\DocumentAuthorityRole;
use App\Enums\Document\DocumentVersionStatus;
use App\Models\Concerns\Auditable;
use App\Models\Concerns\HasTags;
use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Document extends Model implements HasMedia
{
    use Auditable, HasFactory;
    use HasTags;
    use InteractsWithMedia;

    protected $fillable = [
        'code',
        'name',
        'description',
        'department_id',
        'document_type_id',
        'creator_id',
        'publishing_status',
        'access_restricted',
        'cancelled_at',
        'cancelled_by',
        'cancellation_reason',
        'superseded_by_document_id',
    ];

    protected function casts(): array
    {
        return [
            'cancelled_at' => 'datetime',
            'access_restricted' => 'boolean',
        ];
    }

    /* Document Type */
    public function documentType(): BelongsTo
    {
        return $this->belongsTo(DocumentType::class);
    }

    /* Distribution Points */
    public function distributionPoints(): BelongsToMany
    {
        return $this->belongsToMany(DistributionPoint::class, 'distribution_point_document')->withTimestamps();
    }

    /* Related Department */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /* Creator */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /* Versions */
    public function versions(): HasMany
    {
        return $this->hasMany(DocumentVersion::class);
    }

    /* The single currently-published version, if any */
    public function currentVersion(): HasOne
    {
        return $this->hasOne(DocumentVersion::class)->where('status', DocumentVersionStatus::Approved);
    }

    /**
     * The file of a version (ISO 9001 7.5.3: earlier revisions stay
     * retrievable). Each upload carries the version it belongs to; a version
     * uploaded without a file keeps the previous version's file. Files from
     * before this tagging belong to no version and are used as the fallback.
     */
    public function fileFor(?DocumentVersion $version): ?Media
    {
        if (! $version) {
            return null;
        }
        $media = $this->getMedia('document');
        $byVersion = $media->filter(fn (Media $m) => $m->getCustomProperty('document_version_id') !== null)
            ->keyBy(fn (Media $m) => (int) $m->getCustomProperty('document_version_id'));

        $candidates = $this->versions()->where('version', '<=', $version->version)->orderByDesc('version')->pluck('id');
        foreach ($candidates as $id) {
            if ($byVersion->has($id)) {
                return $byVersion->get($id);
            }
        }

        return $media->filter(fn (Media $m) => $m->getCustomProperty('document_version_id') === null)->sortByDesc('id')->first();
    }

    /** The file people work with: that of the approved (current) version only */
    public function publishedFile(): ?Media
    {
        return $this->fileFor($this->publishedVersion());
    }

    /** The approved (in force) revision */
    public function publishedVersion(): ?DocumentVersion
    {
        /** @var ?DocumentVersion $approved */
        $approved = $this->versions()->where('status', DocumentVersionStatus::Approved)->orderByDesc('version')->first();

        return $approved;
    }

    /** Stores an uploaded file as the file of the version */
    public function attachVersionFile(mixed $file, DocumentVersion $version): Media
    {
        return $this->addMedia($file)->withCustomProperties(['document_version_id' => $version->id])->toMediaCollection('document');
    }

    /* People named for this document alone: they may see it, and some of them edit it */
    public function accesses(): HasMany
    {
        return $this->hasMany(DocumentAccess::class)->with('user:id,name');
    }

    /* Activity log */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(DocumentActivityLog::class)->latest('id');
    }

    /* Revision requests raised against this document */
    public function revisionRequests(): HasMany
    {
        return $this->hasMany(DocumentRevisionRequest::class)->latest('id');
    }

    /* Who cancelled this document, if it was cancelled */
    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    /* The document that replaces this one, if it was cancelled in its favor */
    public function supersededByDocument(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'superseded_by_document_id');
    }

    /* Documents that were cancelled in favor of this one */
    public function supersedes(): HasMany
    {
        return $this->hasMany(Document::class, 'superseded_by_document_id');
    }

    public function isCancelled(): bool
    {
        return $this->cancelled_at !== null;
    }

    /**
     * Restrict a document query to those the given user is authorized to view:
     * the creator, anyone with a document-type authority (any role), or a
     * member of one of the document's distribution points. Global admins
     * (checked by the caller via the DocumentPolicy) see everything and skip
     * this scope entirely.
     */
    /**
     * Documents the user may see: the ones they made, the ones they were named for, and (unless the document is closed to
     * everyone else) the ones of a type they hold an authority on or that is distributed to a point they belong to. On a
     * closed document only the people who work on it (author, reviewer, approver of the type) count, not viewers or points.
     */
    public function scopeVisibleTo($query, User $user)
    {
        $authorities = $user->documentTypeAuthorities()->get(['document_type_id', 'role']);
        $anyTypeIds = $authorities->pluck('document_type_id')->unique()->values();
        $workingTypeIds = $authorities
            ->filter(fn ($authority) => $authority->role !== DocumentAuthorityRole::Viewer)
            ->pluck('document_type_id')->unique()->values();
        $distributionPointIds = $user->distributionPoints()->pluck('distribution_points.id');

        return $query->where(function ($q) use ($user, $anyTypeIds, $workingTypeIds, $distributionPointIds) {
            $q->where('documents.creator_id', $user->id)
                ->orWhereHas('accesses', fn ($access) => $access->where('user_id', $user->id))
                ->orWhere(fn ($open) => $open->where('documents.access_restricted', false)->whereIn('documents.document_type_id', $anyTypeIds))
                ->orWhere(fn ($closed) => $closed->where('documents.access_restricted', true)->whereIn('documents.document_type_id', $workingTypeIds));

            if ($distributionPointIds->isNotEmpty()) {
                $q->orWhere(fn ($open) => $open->where('documents.access_restricted', false)->whereHas(
                    'distributionPoints',
                    fn ($dp) => $dp->whereIn('distribution_points.id', $distributionPointIds),
                ));
            }
        });
    }
}
