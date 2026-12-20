<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** A document an agent draws passages from (see App\Services\Ai\Rag). */
class AiAgentDocument extends Model
{
    public const PENDING = 'pending';

    public const INDEXING = 'indexing';

    public const READY = 'ready';

    public const FAILED = 'failed';

    protected $fillable = [
        'ai_agent_id', 'title', 'file_name', 'size', 'content', 'status', 'error', 'chunk_count', 'allowed_roles', 'indexed_at', 'created_by_id',
    ];

    protected $casts = [
        'allowed_roles' => 'array',
        'indexed_at' => 'datetime',
        'size' => 'integer',
        'chunk_count' => 'integer',
    ];

    protected $hidden = ['content'];

    public function agent(): BelongsTo
    {
        return $this->belongsTo(AiAgent::class, 'ai_agent_id');
    }

    public function chunks(): HasMany
    {
        return $this->hasMany(AiAgentDocumentChunk::class)->orderBy('position');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    /** Whether passages of this document may be used for the person (system administrators: always). */
    public function isVisibleTo(?User $user): bool
    {
        $roles = $this->allowed_roles ?? [];

        if ($roles === [] || $user?->isSystemAdministrator()) {
            return true;
        }

        return $user !== null && $user->roles->pluck('id')->intersect($roles)->isNotEmpty();
    }
}
