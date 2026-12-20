<?php

namespace App\Services\Ai;

use RuntimeException;

/** The person stopped a background AI run. */
class RunCancelledException extends RuntimeException {}
