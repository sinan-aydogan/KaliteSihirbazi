<?php

namespace App\Services\Sms\Drivers;

use App\Services\Sms\SmsException;
use App\Services\Sms\SmsGateway;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Netgsm API v3: the portal's API key is exchanged for a bearer token
 * (cached until it expires), then POST /sms/v3/send answers 202 with a jobId.
 */
class NetgsmGateway implements SmsGateway
{
    /** @param array<string, mixed> $config */
    public function __construct(private array $config, private string $sender) {}

    public function send(string $phone, string $message): ?string
    {
        $response = Http::baseUrl($this->config['base_url'])
            ->timeout((int) config('sms.timeout'))
            ->withToken($this->token())
            ->acceptJson()
            ->post('/sms/v3/send', [
                'sender' => $this->sender,
                'messages' => [['text' => $message, 'recipient' => '+'.$phone]],
                'encoding' => $this->config['encoding'] ?? 'TURKISH',
            ]);

        if ($response->status() === 401) {
            Cache::forget($this->cacheKey());
        }

        if ($response->status() !== 202 || (int) $response->json('accepted') < 1) {
            $reason = $response->json('rejectedItems.0.reason') ?? $response->json('code') ?? $response->status();

            throw new SmsException('Netgsm: '.$reason.' '.($response->json('message') ?? ''));
        }

        return (string) $response->json('jobId');
    }

    private function token(): string
    {
        return Cache::remember($this->cacheKey(), now()->addMinutes(50), function () {
            $response = Http::baseUrl($this->config['base_url'])
                ->timeout((int) config('sms.timeout'))
                ->acceptJson()
                ->post('/auth/v3/token/refresh', ['refresh_token' => $this->config['api_key']]);

            if (! $response->successful() || ! $response->json('access_token')) {
                throw new SmsException('Netgsm: oturum açılamadı ('.($response->json('code') ?? $response->status()).')');
            }

            return (string) $response->json('access_token');
        });
    }

    private function cacheKey(): string
    {
        return 'sms.netgsm.token.'.md5((string) $this->config['api_key']);
    }
}
