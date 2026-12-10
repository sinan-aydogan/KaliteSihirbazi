<?php

namespace App\Registers\Ohs;

use App\Models\Ohs\OhsRiskAssessment;
use App\Models\User;
use App\Registers\Field;
use App\Registers\Register;
use Illuminate\Database\Eloquent\Model;

/** OHS risk assessment with the Fine-Kinney method (ISO 45001 6.1.2, İSG Risk Değerlendirmesi Yönetmeliği). */
class OhsRiskAssessmentRegister extends Register
{
    public const PROBABILITY = [
        ['id' => 0.2, 'label' => '0,2 — Pratik olarak imkânsız'],
        ['id' => 0.5, 'label' => '0,5 — Zayıf ihtimal'],
        ['id' => 1, 'label' => '1 — Oldukça düşük ihtimal'],
        ['id' => 3, 'label' => '3 — Nadir fakat olabilir'],
        ['id' => 6, 'label' => '6 — Kuvvetle muhtemel'],
        ['id' => 10, 'label' => '10 — Çok kuvvetli ihtimal'],
    ];

    public const FREQUENCY = [
        ['id' => 0.5, 'label' => '0,5 — Çok seyrek (yılda bir veya daha az)'],
        ['id' => 1, 'label' => '1 — Oldukça seyrek (yılda birkaç kez)'],
        ['id' => 2, 'label' => '2 — Seyrek (ayda bir)'],
        ['id' => 3, 'label' => '3 — Ara sıra (haftada bir)'],
        ['id' => 6, 'label' => '6 — Sıklıkla (günde bir)'],
        ['id' => 10, 'label' => '10 — Sürekli'],
    ];

    public const SEVERITY = [
        ['id' => 1, 'label' => '1 — Önemsiz (iş saati kaybı yok)'],
        ['id' => 3, 'label' => '3 — Hafif (ilk yardım, iş günü kaybı yok)'],
        ['id' => 7, 'label' => '7 — Ciddi (yaralanma, ayakta tedavi)'],
        ['id' => 15, 'label' => '15 — Önemli (uzuv kaybı, uzun tedavi)'],
        ['id' => 40, 'label' => '40 — Çok ciddi (ölüm)'],
        ['id' => 100, 'label' => '100 — Felaket (birden çok ölüm)'],
    ];

    public const LEVELS = [
        ['id' => 'acceptable', 'label' => 'Kabul edilebilir (< 20)', 'color' => 'green'],
        ['id' => 'possible', 'label' => 'Olası (20–70)', 'color' => 'blue'],
        ['id' => 'substantial', 'label' => 'Önemli (70–200)', 'color' => 'amber'],
        ['id' => 'high', 'label' => 'Yüksek (200–400)', 'color' => 'orange'],
        ['id' => 'very_high', 'label' => 'Tolerans gösterilemez (≥ 400)', 'color' => 'red'],
    ];

    public const STATUSES = [
        ['id' => 'open', 'label' => 'Önlem bekliyor', 'color' => 'amber'],
        ['id' => 'in_progress', 'label' => 'Önlem uygulanıyor', 'color' => 'blue'],
        ['id' => 'done', 'label' => 'Önlemler tamam', 'color' => 'green'],
    ];

    public function key(): string
    {
        return 'ohs-risk-assessment';
    }

    public function model(): string
    {
        return OhsRiskAssessment::class;
    }

    public function title(): string
    {
        return 'İSG Risk Değerlendirmesi';
    }

    public function singular(): string
    {
        return 'İSG Riski';
    }

    public function subtitle(): string
    {
        return 'Fine-Kinney yöntemiyle tehlike ve risk değerlendirmesi';
    }

    public function icon(): string
    {
        return 'helmet-safety';
    }

    public function titleField(): string
    {
        return 'hazard';
    }

    public function help(): string
    {
        return '<p class="mb-2"><b>Fine-Kinney</b>: Risk skoru = <b>İhtimal × Frekans × Şiddet</b>. Skor kayıtta kendiliğinden hesaplanır.</p>'
            .'<ul class="list-disc pl-5 space-y-1"><li>&lt; 20 kabul edilebilir, 20–70 olası (gözetim altında), 70–200 önemli (yıl içinde önlem), 200–400 yüksek (kısa sürede önlem), ≥ 400 tolerans gösterilemez (iş durdurulur).</li>'
            .'<li>Alınacak önlemler, sorumlu ve termin girilir; termin sorumlunun ana sayfasına düşer.</li>'
            .'<li>Önlemlerden sonraki değerler girilince <b>kalan risk</b> skoru hesaplanır.</li>'
            .'<li>Değerlendirme en az; çok tehlikeli işyerlerinde 2, tehlikelide 4, az tehlikelide 6 yılda bir yenilenir. Gözden geçirme tarihi ana sayfada hatırlatılır.</li></ul>';
    }

    public function fields(): array
    {
        return [
            Field::department('department_id', 'Birim / bölüm')->table()->section('Tehlike'),
            Field::text('activity', 'Faaliyet / ekipman')->required()->table()->section('Tehlike'),
            Field::text('hazard', 'Tehlike')->required()->table()->section('Tehlike'),
            Field::textarea('risk', 'Risk (olası zarar)')->required()->section('Tehlike'),
            Field::text('affected', 'Etkilenecek kişiler')->section('Tehlike'),
            Field::textarea('existing_controls', 'Mevcut kontroller')->section('Tehlike'),

            Field::select('probability', 'İhtimal', self::PROBABILITY)->required()->section('Değerlendirme'),
            Field::select('frequency', 'Frekans', self::FREQUENCY)->required()->section('Değerlendirme'),
            Field::select('severity', 'Şiddet', self::SEVERITY)->required()->section('Değerlendirme'),
            Field::number('score', 'Risk skoru')->readonly()->table()->section('Değerlendirme'),
            Field::select('level', 'Risk seviyesi', self::LEVELS)->readonly()->table()->section('Değerlendirme'),

            Field::textarea('measures', 'Alınacak önlemler')->section('Önlemler'),
            Field::user('responsible_id', 'Sorumlu')->table()->section('Önlemler'),
            Field::date('due_date', 'Termin')->section('Önlemler'),
            Field::select('status', 'Durum', self::STATUSES)->required()->default('open')->table()->section('Önlemler'),
            Field::select('residual_probability', 'Kalan ihtimal', self::PROBABILITY)->section('Kalan risk'),
            Field::select('residual_frequency', 'Kalan frekans', self::FREQUENCY)->section('Kalan risk'),
            Field::select('residual_severity', 'Kalan şiddet', self::SEVERITY)->section('Kalan risk'),
            Field::number('residual_score', 'Kalan risk skoru')->readonly()->section('Kalan risk'),
            Field::select('residual_level', 'Kalan risk seviyesi', self::LEVELS)->readonly()->table()->section('Kalan risk'),
            Field::date('review_date', 'Gözden geçirme tarihi')->section('Kalan risk'),
        ];
    }

    public static function level(float $score): string
    {
        return match (true) {
            $score >= 400 => 'very_high',
            $score >= 200 => 'high',
            $score >= 70 => 'substantial',
            $score >= 20 => 'possible',
            default => 'acceptable',
        };
    }

    public function prepare(array $data, ?Model $record, User $user): array
    {
        $data['score'] = round((float) $data['probability'] * (float) $data['frequency'] * (float) $data['severity'], 2);
        $data['level'] = self::level($data['score']);

        if (isset($data['residual_probability'], $data['residual_frequency'], $data['residual_severity'])) {
            $data['residual_score'] = round((float) $data['residual_probability'] * (float) $data['residual_frequency'] * (float) $data['residual_severity'], 2);
            $data['residual_level'] = self::level($data['residual_score']);
        } else {
            $data['residual_score'] = null;
            $data['residual_level'] = null;
        }

        return $data;
    }

    public function capaSource(): array
    {
        return ['key' => 'ohs_risk', 'name' => 'İSG Risk Değerlendirmesi'];
    }

    public function capaTitle(Model $record): string
    {
        return 'İSG riski: '.$record->getAttribute('hazard');
    }

    public function myWork(User $user): array
    {
        $items = [];
        $soon = today()->addDays(30);
        foreach (OhsRiskAssessment::where('responsible_id', $user->id)->where('status', '!=', 'done')->get() as $r) {
            $items[] = ['code' => $r->code, 'title' => $r->hazard, 'reason' => 'İSG risk önlemi', 'due' => $r->due_date, 'url' => route('ohs-risk-assessment.show', $r->id)];
        }
        foreach (OhsRiskAssessment::where('responsible_id', $user->id)->where('status', 'done')->whereDate('review_date', '<=', $soon)->get() as $r) {
            $items[] = ['code' => $r->code, 'title' => $r->hazard, 'reason' => 'Risk gözden geçirmesi', 'due' => $r->review_date, 'url' => route('ohs-risk-assessment.show', $r->id)];
        }

        return $items;
    }
}
