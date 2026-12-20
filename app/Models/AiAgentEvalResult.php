<?php

namespace App\Models;

use App\Casts\EncryptedText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiAgentEvalResult extends Model
{
    protected $fillable = [
        'ai_agent_eval_run_id', 'ai_agent_eval_case_id', 'case_title', 'passed', 'score', 'response_text', 'checks', 'judge', 'duration_ms', 'prompt_tokens', 'completion_tokens', 'error',
    ];

    protected $casts = [
        'passed' => 'boolean',
        'score' => 'integer',
        'response_text' => EncryptedText::class,
        'checks' => 'array',
        'judge' => 'array',
    ];

    public function run(): BelongsTo
    {
        return $this->belongsTo(AiAgentEvalRun::class, 'ai_agent_eval_run_id');
    }
}
