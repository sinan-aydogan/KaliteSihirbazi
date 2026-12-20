<?php

namespace App\Services\Ai;

/**
 * Hides what identifies a person in text that is about to go to an AI model (KVKK md. 4, data
 * minimisation): e-mail, links, T.C. kimlik no, phone, IBAN, birth information, and any names or
 * addresses the caller knows about. One set of rules for every agent; an agent turns rules on or off.
 * Free text cannot be cleaned with certainty: this is best-effort minimisation, not a guarantee.
 */
class PersonalDataMasker
{
    /** rule key => what it hides (label shown on the agent form) */
    public const RULES = [
        'email' => 'E-posta adresi',
        'link' => 'Bağlantı / sosyal profil',
        'national_id' => 'T.C. kimlik numarası',
        'phone' => 'Telefon numarası',
        'iban' => 'IBAN',
        'birth' => 'Doğum ve yaş bilgisi (satır)',
        'location' => 'Konum / ikamet bilgisi (satır)',
    ];

    /** @param  list<string>|null  $rules  null = every rule */
    public function mask(string $text, ?array $rules = null): string
    {
        $on = fn (string $rule) => $rules === null || in_array($rule, $rules, true);

        // IBAN first: its digits would otherwise be taken for a phone or kimlik number
        if ($on('iban')) {
            $text = (string) preg_replace('/\bTR\s?\d{2}(?:\s?\d{4}){5}\s?\d{2}\b/iu', '[IBAN]', $text);
        }
        if ($on('email')) {
            $text = (string) preg_replace('/[^\s@]+@[^\s@]+\.[^\s@]+/u', '[E-POSTA]', $text);
        }
        if ($on('link')) {
            $text = (string) preg_replace('~(?:https?://|www\.)\S+|\b(?:[\w-]+\.)?(?:linkedin|github)\.com/\S*~iu', '[BAĞLANTI]', $text);
        }
        if ($on('national_id')) {
            $text = (string) preg_replace('/(?<!\d)[1-9]\d{10}(?!\d)/', '[KİMLİK NO]', $text);
        }
        if ($on('phone')) {
            $text = (string) preg_replace('/(?<!\d)(?:\+?90[\s.-]*)?\(?0?\d{3}\)?[\s.-]*\d{3}[\s.-]*\d{2}[\s.-]*\d{2}(?!\d)/', '[TELEFON]', $text);
        }
        if ($on('birth')) {
            $text = (string) preg_replace('/^.*\bdoğum\b.*$/imu', '[DOĞUM BİLGİSİ]', $text);
            // age: "Yaş: 34", "34 yaşında" (not "yaşam", "yaşlı bakım")
            $text = (string) preg_replace('/^.*(?:\byaş\s*[:\-–]|\b\d{1,2}\s*yaşında\b|\byaşı\s*[:\-–]).*$/imu', '[YAŞ BİLGİSİ]', $text);
            // a short line that is only a birth-year date ("D.T. 12/03/1990"): a work period is a range of two dates, a longer line a sentence
            $text = (string) preg_replace_callback('/^[^\n]{0,40}$/mu', function (array $m) {
                $line = $m[0];

                return preg_match_all('/(?<!\d)\d{1,2}[.\/-]\d{1,2}[.\/-](?:19[5-9]\d|200[0-5])(?!\d)/', $line) === 1
                    && preg_match_all('/(?<!\d)\d{1,2}[.\/-]\d{1,2}[.\/-]\d{4}(?!\d)/', $line) === 1
                    ? '[DOĞUM BİLGİSİ]' : $line;
            }, $text);
        }
        if ($on('location')) {
            // lines introduced by a label that says where the person lives; a city inside a job entry is work history and stays
            $text = (string) preg_replace('/^\s*(?:konum|lokasyon|şehir|[iİ]l\/[iİ]lçe|[iİ]kamet(?:\s+(?:yeri|şehri|adresi))?|(?:oturduğu|yaşadığı|bulunduğu)\s+(?:şehir|yer|il)|location|city|residence|address)\s*[:\-–].*$/imu', '[KONUM BİLGİSİ]', $text);
        }

        return $text;
    }

    /** Replaces every spelling of each given name (with or without Turkish letters) by $with. */
    public function maskNames(string $text, array $names, string $with = 'ADAY'): string
    {
        foreach (array_filter($names, fn (string $part) => mb_strlen($part) >= 2) as $name) {
            $text = (string) preg_replace('/(?<![\p{L}\p{N}])'.$this->namePattern($name).'(?![\p{L}\p{N}])/iu', $with, $text);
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
