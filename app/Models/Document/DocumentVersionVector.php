<?php

namespace App\Models\Document;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentVersionVector extends Model
{
    protected $fillable = ['document_version_id', 'position', 'content', 'embedding', 'embedding_key'];

    protected $casts = ['embedding' => 'array'];

    public function version(): BelongsTo
    {
        return $this->belongsTo(DocumentVersion::class, 'document_version_id');
    }
}
