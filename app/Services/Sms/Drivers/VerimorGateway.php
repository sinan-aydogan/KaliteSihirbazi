<?php

namespace App\Services\Sms\Drivers;

use App\Services\Sms\SmsException;
use App\Services\Sms\SmsGateway;
use Illuminate\Support\Facades\Http;

/** Verimor: POST /v2/send.json; answers the campaign id as plain text. */
class VerimorGateway implements SmsGateway
{
    /** @param array<string, mixed> $config */
    public function __construct(private array $config, private string $sender) {}

    public function send(string $phone, string $message): ?string
    {
        $response = Http::baseUrl($this->config['base_url'])
            ->timeout((int) config('sms.timeout'))
            ->post('/v2/send.json', [
                'username' => $this->config['username'],
                'password' => $this->config['password'],
                'source_addr' => $this->sender,
                'messages' => [['msg' => $message, 'dest' => $phone]],
            ]);

        if (! $response->successful()) {
            throw new SmsException('Verimor: '.$response->status().' '.trim($response->body()));
        }

        return trim($response->body());
    }
}
