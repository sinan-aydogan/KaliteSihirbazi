<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiAgentDocumentChunk extends Model
{
    protected $fillable = ['ai_agent_document_id', 'position', 'heading', 'content', 'embedding', 'embedding_key'];

    protected $casts = ['embedding' => 'array'];

    public function document(): BelongsTo
    {
        return $this->belongsTo(AiAgentDocument::class, 'ai_agent_document_id');
    }
}
