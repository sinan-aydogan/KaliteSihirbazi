<?php

namespace App\Services\HumanResources\JobApplication;

use App\Models\HumanResources\JobApplication\JobApplication;

/**
 * Strips what identifies the candidate out of free text (the CV) before it
 * goes to an AI model: e-mail, phone, T.C. kimlik no, links, the candidate's
 * own name and address, and birth information. A CV is free-form, so this is
 * best-effort data minimisation (KVKK md. 4), not a guarantee: the KVKK note
 * on the analysis screen says so too.
 */
class ApplicantDataMasker
{
    public function mask(string $text, JobApplication $application): string
    {
        $text = (string) preg_replace('/[^\s@]+@[^\s@]+\.[^\s@]+/u', '[E-POSTA]', $text);
        $text = (string) preg_replace('~(?:https?://|www\.)\S+|\b(?:[\w-]+\.)?(?:linkedin|github)\.com/\S*~iu', '[BAĞLANTI]', $text);
        $text = (string) preg_replace('/(?<!\d)[1-9]\d{10}(?!\d)/', '[KİMLİK NO]', $text);
        $text = (string) preg_replace('/(?<!\d)(?:\+?90[\s.-]*)?\(?0?\d{3}\)?[\s.-]*\d{3}[\s.-]*\d{2}[\s.-]*\d{2}(?!\d)/', '[TELEFON]', $text);
        $text = (string) preg_replace('/^.*\bdoğum\b.*$/imu', '[DOĞUM BİLGİSİ]', $text);

        $address = trim((string) $application->address);
        if (mb_strlen($address) >= 8) {
            $text = str_ireplace($address, '[ADRES]', $text);
        }

        $names = array_filter(
            preg_split('/\s+/u', trim($application->first_name.' '.$application->last_name)) ?: [],
            fn (string $part) => mb_strlen($part) >= 2,
        );
        foreach ($names as $name) {
            $text = (string) preg_replace('/(?<![\p{L}\p{N}])'.$this->namePattern($name).'(?![\p{L}\p{N}])/iu', 'ADAY', $text);
        }

        return $text;
    }

    /** A name as written with or without Turkish letters ("Ayşe" and "Ayse" are the same person on a CV). */
    private function namePattern(string $name): string
    {
        $variants = ['ş' => 'şs', 'ı' => 'ıi', 'i' => 'iı', 'ğ' => 'ğg', 'ü' => 'üu', 'ö' => 'öo', 'ç' => 'çc'];
        $pattern = '';
        foreach (mb_str_split(str_replace(['İ', 'I'], ['i', 'ı'], $name)) as $char) {
            $char = mb_strtolower($char);
            $pattern .= isset($variants[$char]) ? '['.$variants[$char].'İI]' : preg_quote($char, '/');
        }

        return $pattern;
    }
}
