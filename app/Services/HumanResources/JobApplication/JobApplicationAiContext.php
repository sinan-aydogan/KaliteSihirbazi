<?php

namespace App\Services\HumanResources\JobApplication;

use App\Models\HumanResources\JobApplication\Interview;
use App\Models\HumanResources\JobApplication\JobApplication;
use App\Models\HumanResources\JobPosting\JobPosting;
use App\Services\CustomFields\CustomFieldSchema;

/**
 * The text the job application analysis agent is given. Built on purpose
 * from a short allow-list of the record (position, education, experience,
 * salary expectation, notes, custom fields, interview history) plus the
 * masked CV text. Name, T.C. kimlik no, phone, e-mail, address and birth
 * date are never included.
 */
class JobApplicationAiContext
{
    /** Small local models (3B-8B) have short context windows: keep the CV to what they can read. */
    public const MAX_CV_CHARACTERS = 8000;

    public function __construct(
        private readonly CvTextExtractor $cvText,
        private readonly ApplicantDataMasker $masker,
        private readonly CustomFieldSchema $customFields,
        private readonly PositionConflictDetector $conflicts,
    ) {}

    /**
     * The position's own data (hours, conditions, pay, shift) always comes from its job description.
     * $posting adds what is specific to one job posting: pass it when assessing against that
     * posting, leave it null for a pool screening that only looks at the position.
     *
     * @return array{text: string, cv_used: bool, cv_truncated: bool, cv_present: bool, cv_name_match: ?string, conflicts: list<array{topic: string, requirement: string, statement: string}>}
     */
    public function build(JobApplication $application, ?JobPosting $posting = null): array
    {
        $application->loadMissing(['department:id,name', 'source:id,name', 'jobDescription', 'interviews.type:id,name', 'interviews.outcomeReason:id,name']);
        $posting?->loadMissing('jobDescription');
        $description = $posting->jobDescription ?? $application->jobDescription;

        $lines = ['BAŞVURU KAYDI'];
        $lines[] = "Başvuru kodu: {$application->code}";
        $lines[] = "Başvurulan pozisyon: {$application->position_applied}";
        $this->line($lines, 'Departman', $application->department?->name);
        $this->line($lines, 'Başvuru tarihi', $application->application_date->format('d.m.Y'));
        $this->line($lines, 'Başvuru kaynağı', $application->source?->name);
        $this->line($lines, 'Eğitim durumu', $application->education_level);
        $this->line($lines, 'Deneyim (yıl)', $application->experience_years);
        $this->line($lines, 'Maaş beklentisi', $application->expected_salary);
        $this->line($lines, 'Başvuru notları (adayın belirttiği kısıt veya talepler olabilir)', $application->notes);

        $candidateTexts = array_filter([(string) $application->notes]);
        foreach ($this->customFields->fields('job_application_custom_fields') as $field) {
            $value = $application->custom_values[$field['key']] ?? null;
            if (is_bool($value)) {
                $value = $value ? 'Evet' : 'Hayır';
            }
            if (is_string($value)) {
                $candidateTexts[] = $value;
            }
            $this->line($lines, (string) $field['label'], is_scalar($value) ? $value : null);
        }

        if ($posting) {
            $lines[] = '';
            $lines[] = "İLAN BİLGİSİ ({$posting->code})";
            $lines[] = "İlan başlığı: {$posting->title}";
            $this->line($lines, 'Aranan kişi sayısı', $posting->headcount);
            $this->line($lines, 'Çalışma yeri', $posting->work_location);
            $this->line($lines, 'Son başvuru tarihi', $posting->closes_at?->format('d.m.Y'));
            $this->line($lines, 'İlan metni', $posting->description);
            $extra = $this->items($posting->extra_requirements);
            if ($extra !== []) {
                $lines[] = 'Bu ilana özel ek gereklilikler:';
                array_push($lines, ...array_map(fn ($item) => "- {$item}", $extra));
            }
        }

        $range = $posting ? $posting->salaryRange() : ['min' => $description?->salary_min, 'max' => $description?->salary_max];

        if ($description) {
            $lines[] = '';
            $lines[] = "POZİSYON BİLGİSİ (görev tanımı: {$description->name})";
            foreach (['requirements' => 'Aranan nitelikler', 'skills' => 'Beceriler', 'responsibilities' => 'Sorumluluklar',
                'working_hours' => 'Çalışma saatleri', 'working_conditions' => 'Çalışma koşulları', 'working_tools' => 'Çalışma araçları',
                'overtime_status' => 'Fazla mesai durumu'] as $key => $label) {
                $items = $this->items($description->{$key});
                if ($items !== []) {
                    $lines[] = "{$label}:";
                    array_push($lines, ...array_map(fn ($item) => "- {$item}", $items));
                }
            }
            $travel = collect((array) $description->travel_status)
                ->map(fn ($item) => is_array($item) ? trim(($item['reason'] ?? $item['name'] ?? '').(isset($item['location']) ? ' ('.($item['location'] === 'abroad' ? 'yurt dışı' : 'yurt içi').')' : '')) : trim((string) $item))
                ->filter()->all();
            if ($travel !== []) {
                $lines[] = 'Seyahat durumu:';
                array_push($lines, ...array_map(fn ($item) => "- {$item}", $travel));
            }
            $lines[] = 'Vardiyalı çalışma: '.($description->is_shift_work ? 'EVET'.(filled($description->shift_details) ? " — {$description->shift_details}" : '') : 'Hayır');
        } else {
            $lines[] = '';
            $lines[] = 'POZİSYON BİLGİSİ: Başvuru bir görev tanımına bağlı değil; çalışma saati, koşul ve maaş bilgisi yok.';
        }
        if ($range['min'] !== null || $range['max'] !== null) {
            $lines[] = 'Maaş aralığı: '.$this->money($range['min']).' – '.$this->money($range['max']).($posting && ($posting->salary_min !== null || $posting->salary_max !== null) ? ' (ilana özel)' : '');
        }

        $conflicts = $this->conflicts->detect($description, $candidateTexts);
        $checks = $this->salaryCheck($application->expected_salary, $range);
        $cv = $this->cvFor($application);
        $nameCheck = match ($cv['name_match']) {
            'none' => 'CV\'de başvuru kaydındaki ad-soyad HİÇ bulunamadı: CV başka bir kişiye ait olabilir (ya da ad farklı yazılmış). Değerlendirmede bunu mutlaka belirt; CV\'deki bilgileri bu adaya ait kabul etme, doğrulanması gereken bir risk olarak yaz.',
            'partial' => 'CV\'de başvuru kaydındaki ad-soyadın yalnızca bir kısmı bulundu: CV\'nin bu adaya ait olduğu doğrulanmalı. Bunu değerlendirmede riskler arasında an.',
            default => null,
        };
        if ($conflicts !== [] || $checks !== null || $nameCheck !== null) {
            $lines[] = '';
            $lines[] = 'ÖN KONTROLLER (sistem tarafından tespit edildi; değerlendirmede mutlaka ele al)';
            foreach ($conflicts as $conflict) {
                $lines[] = "- ÇAKIŞMA: {$conflict['requirement']}; adayın notunda şöyle yazıyor: \"{$conflict['statement']}\"";
            }
            if ($checks !== null) {
                $lines[] = "- {$checks}";
            }
            if ($nameCheck !== null) {
                $lines[] = "- {$nameCheck}";
            }
        }

        if ($application->interviews->isNotEmpty()) {
            $lines[] = '';
            $lines[] = 'GÖRÜŞME GEÇMİŞİ';
            foreach ($application->interviews->sortBy('scheduled_at') as $interview) {
                $lines[] = '- '.$this->describeInterview($interview);
            }
        }

        $lines[] = '';
        $lines[] = 'ADAYIN CV METNİ';
        $lines[] = $cv['text'] === null
            ? ($cv['present'] ? '(CV dosyasından metin okunamadı: taranmış/görüntü ya da desteklenmeyen biçim. Yalnızca başvuru kaydına göre değerlendir.)' : '(Adayın yüklenmiş CV\'si yok. Yalnızca başvuru kaydına göre değerlendir.)')
            : "<<<\n{$cv['text']}\n>>>";

        return [
            'text' => implode("\n", $lines),
            'cv_used' => $cv['text'] !== null,
            'cv_truncated' => $cv['truncated'],
            'cv_present' => $cv['present'],
            'cv_name_match' => $cv['name_match'],
            'conflicts' => $conflicts,
        ];
    }

    /** @return array{text: ?string, truncated: bool, present: bool, name_match: ?string} */
    private function cvFor(JobApplication $application): array
    {
        $media = $application->getFirstMedia('cv');
        if (! $media) {
            return ['text' => null, 'truncated' => false, 'present' => false, 'name_match' => null];
        }

        $text = $this->cvText->extract($media);
        if ($text === null) {
            return ['text' => null, 'truncated' => false, 'present' => true, 'name_match' => null];
        }

        $nameMatch = $this->masker->nameMatch($text, $application);
        $text = $this->masker->mask($text, $application);
        $truncated = mb_strlen($text) > self::MAX_CV_CHARACTERS;

        return ['text' => $truncated ? mb_substr($text, 0, self::MAX_CV_CHARACTERS) : $text, 'truncated' => $truncated, 'present' => true, 'name_match' => $nameMatch];
    }

    /**
     * @param  array{min: ?float, max: ?float}  $range
     */
    private function salaryCheck(?float $expected, array $range): ?string
    {
        if ($expected === null) {
            return null;
        }
        if ($range['max'] !== null && $expected > $range['max']) {
            return 'Maaş beklentisi ('.$this->money($expected).') pozisyonun üst sınırının ('.$this->money($range['max']).') ÜSTÜNDE.';
        }
        if ($range['min'] !== null && $expected < $range['min']) {
            return 'Maaş beklentisi ('.$this->money($expected).') pozisyonun alt sınırının ('.$this->money($range['min']).') altında.';
        }

        return $range['min'] !== null || $range['max'] !== null ? 'Maaş beklentisi pozisyonun maaş aralığında.' : null;
    }

    /** @return list<string> */
    private function items(mixed $values): array
    {
        return array_values(array_filter(array_map(fn ($item) => is_scalar($item) ? trim((string) $item) : '', (array) $values)));
    }

    private function money(?float $value): string
    {
        return $value === null ? '…' : number_format($value, 0, ',', '.').' TL';
    }

    private function describeInterview(Interview $interview): string
    {
        $parts = [
            $interview->scheduled_at?->format('d.m.Y') ?? 'tarihsiz',
            $interview->type->name ?? 'görüşme',
            'sonuç: '.($interview->outcome?->label() ?? 'henüz sonuçlanmadı'),
        ];
        if ($interview->rating) {
            $parts[] = "puan: {$interview->rating}/5";
        }
        if (filled($interview->outcomeReason?->name)) {
            $parts[] = "neden: {$interview->outcomeReason->name}";
        }
        foreach (['notes' => 'not', 'outcome_note' => 'sonuç notu'] as $column => $label) {
            if (filled($interview->{$column})) {
                $parts[] = "{$label}: {$interview->{$column}}";
            }
        }

        return implode(', ', $parts);
    }

    /** @param  list<string>  $lines */
    private function line(array &$lines, string $label, mixed $value): void
    {
        if ($value !== null && $value !== '') {
            $lines[] = "{$label}: {$value}";
        }
    }
}
