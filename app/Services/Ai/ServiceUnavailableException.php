<?php

namespace App\Services\Ai;

use Laravel\Ai\Exceptions\FailoverableException;
use RuntimeException;
use Throwable;

/**
 * An AI service that cannot be used right now for a reason on its own side (the built-in engine would
 * not start, no model is installed, it is busy, over its request limit ...): worth trying the agent's
 * next service instead, like the failoverable errors laravel/ai raises for unreachable, overloaded or
 * rate-limited services.
 *
 * $safe: the message was written by this application for the user (busy, over the limit); otherwise it
 * is the engine's own text and only system administrators are shown it (see AiErrorMessage).
 */
class ServiceUnavailableException extends RuntimeException implements FailoverableException
{
    public function __construct(string $message = '', int $code = 0, ?Throwable $previous = null, public readonly bool $safe = false)
    {
        parent::__construct($message, $code, $previous);
    }
}
