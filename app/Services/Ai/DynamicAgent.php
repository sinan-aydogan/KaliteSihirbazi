<?php

namespace App\Services\Ai;

use Laravel\Ai\AnonymousAgent;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Messages\Message;

/**
 * An AnonymousAgent whose temperature/max tokens come from a DB-stored
 * AiAgent record rather than PHP attributes, which TextGenerationOptions
 * resolves by calling these methods when they exist (see
 * laravel/ai's TextGenerationOptions::resolve()).
 */
class DynamicAgent extends AnonymousAgent
{
    /**
     * @param  iterable<Message>  $messages
     * @param  iterable<Agent|Tool>  $tools
     */
    public function __construct(
        string $instructions,
        iterable $messages,
        iterable $tools,
        private readonly ?float $agentTemperature = null,
        private readonly ?int $agentMaxTokens = null,
        private readonly ?float $agentTopP = null,
        private readonly ?int $agentMaxSteps = null,
    ) {
        parent::__construct($instructions, $messages, $tools);
    }

    public function temperature(): ?float
    {
        return $this->agentTemperature;
    }

    public function maxTokens(): ?int
    {
        return $this->agentMaxTokens;
    }

    /** How many rounds of tool calls a run may take before it has to answer. */
    public function maxSteps(): ?int
    {
        return $this->agentMaxSteps;
    }

    public function topP(): ?float
    {
        return $this->agentTopP;
    }
}
