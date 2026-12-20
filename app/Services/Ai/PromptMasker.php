<?php

namespace App\Services\Ai;

/**
 * Hides what identifies a person (e-mail, phone, T.C. kimlik no, links) in a prompt that is shown
 * on screen, e.g. in the agent test area. Best-effort display masking: the model itself receives
 * exactly what the module built.
 */
class PromptMasker
{
    public function __construct(private readonly PersonalDataMasker $masker) {}

    public function mask(string $text): string
    {
        return $this->masker->mask($text, ['email', 'link', 'national_id', 'phone', 'iban']);
    }
}
