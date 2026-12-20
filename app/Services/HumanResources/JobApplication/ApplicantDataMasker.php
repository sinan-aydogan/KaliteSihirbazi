<?php

namespace App\Services\HumanResources\JobApplication;

use App\Models\HumanResources\JobApplication\JobApplication;
use App\Services\Ai\PersonalDataMasker;

/**
 * Strips what identifies the candidate out of free text (the CV) before it
 * goes to an AI model: e-mail, phone, T.C. kimlik no, links, the candidate's
 * own name and address, and birth information. A CV is free-form, so this is
 * best-effort data minimisation (KVKK md. 4), not a guarantee: the KVKK note
 * on the analysis screen says so too.
 */
class ApplicantDataMasker
{
    public function __construct(private readonly PersonalDataMasker $masker) {}

    public function mask(string $text, JobApplication $application): string
    {
        $text = $this->masker->mask($text);

        $address = trim((string) $application->address);
        if (mb_strlen($address) >= 8) {
            $text = str_ireplace($address, '[ADRES]', $text);
        }

        return $this->masker->maskNames($text, $this->nameParts($application));
    }

    /**
     * Whether the CV is the applicant's own, judged by the name on the record: "full" (every part of the name is on the CV),
     * "partial" or "none". Done here, on the unmasked text, so the model never needs the name to be told about a mismatch.
     * Words are compared without case and Turkish letters ("Aydoğan" = "AYDOGAN"); null when the record has no usable name.
     */
    public function nameMatch(string $cvText, JobApplication $application): ?string
    {
        $parts = array_values(array_unique(array_map($this->fold(...), $this->nameParts($application))));
        if ($parts === []) {
            return null;
        }

        $words = array_flip(preg_split('/[^a-z0-9]+/', $this->fold($cvText), -1, PREG_SPLIT_NO_EMPTY) ?: []);
        $found = count(array_filter($parts, fn (string $part) => isset($words[$part])));

        return $found === count($parts) ? 'full' : ($found === 0 ? 'none' : 'partial');
    }

    /** @return list<string> */
    private function nameParts(JobApplication $application): array
    {
        return array_values(array_filter(
            preg_split('/\s+/u', trim($application->first_name.' '.$application->last_name)) ?: [],
            fn (string $part) => mb_strlen($part) >= 2,
        ));
    }

    private function fold(string $text): string
    {
        return strtr(mb_strtolower(str_replace(['İ', 'I'], ['i', 'ı'], $text)), ['ç' => 'c', 'ğ' => 'g', 'ı' => 'i', 'ö' => 'o', 'ş' => 's', 'ü' => 'u', 'â' => 'a', 'î' => 'i', 'û' => 'u']);
    }
}
