<?php

namespace App\Http\Responses;

use App\Services\Ai\AiErrorMessage;
use Closure;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Laravel\Ai\Exceptions\AiException;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

/**
 * Server-sent events for AI answers that are written piece by piece.
 *
 * The callback gets an emit(event, data) function; every call is sent to the browser at once.
 * Nothing the callback throws leaves this class as an exception (the headers are long gone by
 * then): it becomes an "error" event with a message a user can act on. When the browser has
 * gone away (page closed, "stop" pressed) the next emit() ends the run quietly.
 */
class AiEventStream
{
    /**
     * @param  Closure(Closure(string, array<string, mixed>): void): void  $run
     */
    public static function make(Closure $run): StreamedResponse
    {
        return response()->stream(function () use ($run) {
            // a model can take minutes to answer on modest hardware; the stream ends with the client
            @set_time_limit(0);

            $emit = function (string $event, array $data = []): void {
                echo "event: {$event}\n";
                echo 'data: '.json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE)."\n\n";

                if (ob_get_level() > 0) {
                    @ob_flush();
                }
                flush();

                if (connection_aborted()) {
                    throw new ClientDisconnected;
                }
            };

            $fail = function (string $message) use ($emit): void {
                try {
                    $emit('error', ['message' => $message]);
                } catch (ClientDisconnected) {
                    // nobody is listening any more
                }
            };

            try {
                $run($emit);
            } catch (ClientDisconnected) {
                // nobody is listening any more
            } catch (RuntimeException|AiException|RequestException|ConnectionException $e) {
                // our own refusals as written; a service's error as a plain sentence (its words only for system administrators)
                $fail(AiErrorMessage::forCurrentUser($e));
            } catch (Throwable $e) {
                report($e);
                $fail('Beklenmeyen bir hata oluştu. Lütfen tekrar deneyin.');
            }
        }, headers: [
            'Content-Type' => 'text/event-stream',
            // without these a proxy may hold every piece back until the answer is complete
            'Cache-Control' => 'no-cache, no-transform',
            'X-Accel-Buffering' => 'no',
        ]);
    }
}
