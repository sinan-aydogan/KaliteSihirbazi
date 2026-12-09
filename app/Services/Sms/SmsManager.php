<?php

namespace App\Services\Sms;

use App\Services\Sms\Drivers\IletiMerkeziGateway;
use App\Services\Sms\Drivers\LogGateway;
use App\Services\Sms\Drivers\NetgsmGateway;
use App\Services\Sms\Drivers\VerimorGateway;

class SmsManager
{
    /** @var array<string, string> */
    public const DRIVERS = [
        'netgsm' => 'Netgsm',
        'iletimerkezi' => 'İleti Merkezi',
        'verimor' => 'Verimor',
        'log' => 'Log (test)',
    ];

    public static function enabled(): bool
    {
        return array_key_exists((string) config('sms.driver'), self::DRIVERS);
    }

    public function gateway(): SmsGateway
    {
        $driver = (string) config('sms.driver');
        $config = (array) config("sms.drivers.$driver", []);
        $sender = (string) config('sms.sender');

        return match ($driver) {
            'netgsm' => new NetgsmGateway($config, $sender),
            'iletimerkezi' => new IletiMerkeziGateway($config, $sender),
            'verimor' => new VerimorGateway($config, $sender),
            'log' => new LogGateway,
            default => throw new SmsException('SMS sağlayıcısı yapılandırılmamış (SMS_DRIVER).'),
        };
    }
}
