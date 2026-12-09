<?php

namespace App\Services\Sms\Drivers;

use App\Services\Sms\SmsGateway;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class LogGateway implements SmsGateway
{
    public function send(string $phone, string $message): ?string
    {
        Log::info('SMS', ['to' => $phone, 'message' => $message]);

        return 'log-'.Str::random(8);
    }
}
