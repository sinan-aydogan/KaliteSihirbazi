<?php

namespace App\Services\Ai;

use RuntimeException;

/** A run was refused because it would have sent data where the agent's privacy settings do not allow (message is for the user). */
class PrivacyViolationException extends RuntimeException {}
