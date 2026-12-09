<?php

namespace App\Services\Sms\Drivers;

use App\Services\Sms\SmsException;
use App\Services\Sms\SmsGateway;
use Illuminate\Support\Facades\Http;

/** İleti Merkezi: POST /v1/send-sms/json, key + hash from the panel in the body. */
class IletiMerkeziGateway implements SmsGateway
{
    /** @param array<string, mixed> $config */
    public function __construct(private array $config, private string $sender) {}

    public function send(string $phone, string $message): ?string
    {
        $response = Http::baseUrl($this->config['base_url'])
            ->timeout((int) config('sms.timeout'))
            ->acceptJson()
            ->post('/v1/send-sms/json', [
                'request' => [
                    'authentication' => ['key' => $this->config['key'], 'hash' => $this->config['hash']],
                    'order' => [
                        'sender' => $this->sender,
                        // Notifications are informational, not commercial (İYS not required)
                        'iys' => '0',
                        'message' => [
                            'text' => $message,
                            // The provider's own spelling
                            'receipents' => ['number' => [$phone]],
                        ],
                    ],
                ],
            ]);

        if ((int) $response->json('response.status.code') !== 200) {
            throw new SmsException('İleti Merkezi: '.($response->json('response.status.code') ?? $response->status())
                .' '.($response->json('response.status.message') ?? ''));
        }

        return (string) $response->json('response.order.id');
    }
}
