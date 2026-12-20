<?php

namespace App\Services\Ai;

use RuntimeException;

/** A run was refused because a monthly AI limit is used up (message is for the user). */
class QuotaExceededException extends RuntimeException {}
