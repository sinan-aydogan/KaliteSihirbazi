<?php

namespace App\Services\Ai;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Laravel\Ai\Exceptions\AiException;
use Laravel\Ai\Exceptions\InsufficientCreditsException;
use Laravel\Ai\Exceptions\InvalidApiKeyException;
use Laravel\Ai\Exceptions\ProviderConnectionException;
use Laravel\Ai\Exceptions\ProviderOverloadedException;
use Laravel\Ai\Exceptions\RateLimitedException;
use Throwable;

/**
 * What a person is told when an AI request failed. A service's own error text can carry addresses,
 * model names, even parts of keys: ordinary users get a plain sentence about what happened and what
 * to do, and only system administrators also get the service's words.
 */
class AiErrorMessage
{
    /** The sentence for the person who asked. Our own refusals (no agent, not acknowledged ...) pass through as written. */
    public static function friendly(Throwable $e): string
    {
        return match (true) {
            $e instanceof ServiceUnavailableException && $e->safe => $e->getMessage(),
            $e instanceof ServiceUnavailableException => 'AI servisi şu anda kullanılamıyor. Birazdan yeniden deneyin ya da servis yöneticisine bildirin.',
            $e instanceof ProviderConnectionException => 'AI servisine ulaşılamadı. Servisin açık olduğunu ve adresinin doğru olduğunu kontrol edin.',
            $e instanceof RateLimitedException => 'AI servisi kısa sürede çok fazla istek aldı. Biraz bekleyip yeniden deneyin.',
            $e instanceof ProviderOverloadedException => 'AI servisi şu anda çok yoğun. Biraz bekleyip yeniden deneyin.',
            $e instanceof InsufficientCreditsException => 'AI servisinin kullanım hakkı (kredi/kota) tükenmiş. Servis yöneticisine bildirin.',
            $e instanceof InvalidApiKeyException => 'AI servisi erişim anahtarını kabul etmedi. Servis ayarlarındaki anahtarı kontrol edin.',
            $e instanceof ConnectionException => 'AI servisine ulaşılamadı. Servisin açık olduğunu ve adresinin doğru olduğunu kontrol edin.',
            self::isServiceError($e) => 'AI servisinden yanıt alınamadı. Tekrar deneyin; sorun sürerse servis yöneticisine bildirin.',
            default => $e->getMessage(),
        };
    }

    /** The service's own words, for system administrators only (null when the message is our own). */
    public static function detail(Throwable $e): ?string
    {
        $own = ! self::isServiceError($e) || ($e instanceof ServiceUnavailableException && $e->safe);

        return $own || $e->getMessage() === '' ? null : $e->getMessage();
    }

    /** Whether this failure is one this class rewrites (a service error), as opposed to one of our own messages. */
    public static function isServiceError(Throwable $e): bool
    {
        return $e instanceof AiException || $e instanceof ServiceUnavailableException || $e instanceof RequestException || $e instanceof ConnectionException;
    }

    /** The message for a page request: plain for everyone, with the service's words added for system administrators. */
    public static function forCurrentUser(Throwable $e): string
    {
        $message = self::friendly($e);
        $detail = self::detail($e);

        if ($detail !== null && auth()->user()?->isSystemAdministrator()) {
            return "{$message} (Ayrıntı: {$detail})";
        }

        return $message;
    }
}
