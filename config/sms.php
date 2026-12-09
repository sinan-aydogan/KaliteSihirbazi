<?php

/*
 * SMS delivery for notifications. Leave SMS_DRIVER empty to turn the SMS
 * channel off. Supported: netgsm, iletimerkezi, verimor, log (writes to the
 * log instead of sending; for testing).
 *
 * Phone numbers come from the employee card (work phone first, then
 * personal phone) of the user's account.
 */
return [
    'driver' => env('SMS_DRIVER'),

    // Approved sender name (başlık) registered with the provider
    'sender' => env('SMS_SENDER'),

    'timeout' => (int) env('SMS_TIMEOUT', 15),

    'drivers' => [
        'netgsm' => [
            // API key from the Netgsm portal (used as refresh_token for API v3)
            'api_key' => env('NETGSM_API_KEY'),
            'encoding' => env('NETGSM_ENCODING', 'TURKISH'),
            'base_url' => env('NETGSM_BASE_URL', 'https://ext-api.netgsm.com.tr'),
        ],
        'iletimerkezi' => [
            'key' => env('ILETIMERKEZI_KEY'),
            'hash' => env('ILETIMERKEZI_HASH'),
            'base_url' => env('ILETIMERKEZI_BASE_URL', 'https://api.iletimerkezi.com'),
        ],
        'verimor' => [
            // 12-digit account number (908501234567) and the API password
            'username' => env('VERIMOR_USERNAME'),
            'password' => env('VERIMOR_PASSWORD'),
            'base_url' => env('VERIMOR_BASE_URL', 'https://sms.verimor.com.tr'),
        ],
    ],
];
