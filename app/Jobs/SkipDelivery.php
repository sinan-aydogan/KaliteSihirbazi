<?php

namespace App\Jobs;

use RuntimeException;

/** A delivery that cannot be attempted (no address, channel off); recorded as skipped, not retried. */
class SkipDelivery extends RuntimeException {}
