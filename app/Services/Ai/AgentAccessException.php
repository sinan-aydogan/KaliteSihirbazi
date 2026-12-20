<?php

namespace App\Services\Ai;

use RuntimeException;

/** The person's roles do not allow running this agent (message is for the user). */
class AgentAccessException extends RuntimeException {}
