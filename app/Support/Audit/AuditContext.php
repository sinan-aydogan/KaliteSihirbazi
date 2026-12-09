<?php

namespace App\Support\Audit;

use App\Models\User;
use Closure;

/**
 * Request-wide audit settings: the reason given for a change ("gerekçe")
 * and a switch to skip auditing (seeders, bulk imports).
 *
 * A form may send the reason as `audit_reason`; it is picked up for every
 * change made while handling that request.
 */
class AuditContext
{
    private static ?string $reason = null;

    private static int $disabled = 0;

    public static function reason(): ?string
    {
        if (self::$reason !== null) {
            return self::$reason;
        }

        $fromRequest = app()->bound('request') ? request()->input('audit_reason') : null;

        return is_string($fromRequest) && trim($fromRequest) !== '' ? mb_substr(trim($fromRequest), 0, 2000) : null;
    }

    /**
     * @template T
     *
     * @param  Closure(): T  $callback
     * @return T
     */
    public static function withReason(?string $reason, Closure $callback): mixed
    {
        $previous = self::$reason;
        self::$reason = $reason;

        try {
            return $callback();
        } finally {
            self::$reason = $previous;
        }
    }

    /**
     * @template T
     *
     * @param  Closure(): T  $callback
     * @return T
     */
    public static function withoutAuditing(Closure $callback): mixed
    {
        self::$disabled++;

        try {
            return $callback();
        } finally {
            self::$disabled--;
        }
    }

    public static function disabled(): bool
    {
        return self::$disabled > 0;
    }

    public static function user(): ?User
    {
        $user = auth()->user();

        return $user instanceof User ? $user : null;
    }
}
