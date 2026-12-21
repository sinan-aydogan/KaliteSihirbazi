<?php

namespace App\Models\Document;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A person named for one document: allowed to see it, and with can_edit also to edit it and send revisions */
class DocumentAccess extends Model
{
    protected $fillable = ['document_id', 'user_id', 'can_edit', 'granted_by'];

    protected function casts(): array
    {
        return ['can_edit' => 'boolean'];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function grantedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'granted_by');
    }
}
