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

    private static ?User $actor = null;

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

    /**
     * Runs $callback with another person as the author of the entries (a queued job acting for the user who asked).
     *
     * @template T
     *
     * @param  Closure(): T  $callback
     * @return T
     */
    public static function withUser(?User $user, Closure $callback): mixed
    {
        $previous = self::$actor;
        self::$actor = $user;

        try {
            return $callback();
        } finally {
            self::$actor = $previous;
        }
    }

    public static function user(): ?User
    {
        if (self::$actor) {
            return self::$actor;
        }

        $user = auth()->user();

        return $user instanceof User ? $user : null;
    }
}
