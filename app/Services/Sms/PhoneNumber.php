<?php

namespace App\Services\Sms;

/**
 * Turkish mobile numbers in any common spelling (0532 123 45 67, +90 532...,
 * 5321234567) to the 905XXXXXXXXX form every provider accepts.
 */
class PhoneNumber
{
    public static function normalize(?string $raw): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $raw) ?? '';

        if (str_starts_with($digits, '0090')) {
            $digits = substr($digits, 2);
        }
        if (strlen($digits) === 11 && str_starts_with($digits, '05')) {
            $digits = '9'.$digits;
        }
        if (strlen($digits) === 10 && str_starts_with($digits, '5')) {
            $digits = '90'.$digits;
        }

        return preg_match('/^905\d{9}$/', $digits) ? $digits : null;
    }
}
