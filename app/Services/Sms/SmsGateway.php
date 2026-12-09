<?php

namespace App\Services\Sms;

interface SmsGateway
{
    /**
     * Send one message to one number (already normalized to 905XXXXXXXXX).
     *
     * @return string|null the provider's reference for the send (job / order id)
     *
     * @throws SmsException when the provider refuses the message
     */
    public function send(string $phone, string $message): ?string;
}
