<?php

namespace App\Registers\Customer;

use App\Models\Customer;
use App\Models\Customer\CustomerSurvey;
use App\Models\User;
use App\Registers\Field;
use App\Registers\Register;
use App\Services\Ims\ImsMetrics;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** Customer satisfaction survey answers, averages and NPS (ISO 9001 9.1.2). */
class CustomerSurveyRegister extends Register
{
    public const CRITERIA = [
        'quality' => 'Ürün / hizmet kalitesi',
        'delivery' => 'Zamanında teslimat',
        'price' => 'Fiyat',
        'communication' => 'İletişim ve ilgi',
        'support' => 'Teknik destek',
        'complaint' => 'Şikâyetlerin ele alınması',
    ];

    public const CHANNELS = [
        ['id' => 'email', 'label' => 'E-posta'],
        ['id' => 'phone', 'label' => 'Telefon'],
        ['id' => 'visit', 'label' => 'Ziyaret / yüz yüze'],
        ['id' => 'online', 'label' => 'Çevrim içi form'],
        ['id' => 'meeting', 'label' => 'Toplantı / değerlendirme'],
    ];

    public const NPS_GROUPS = [
        ['id' => 'promoter', 'label' => 'Destekçi (9-10)', 'color' => 'green'],
        ['id' => 'passive', 'label' => 'Pasif (7-8)', 'color' => 'amber'],
        ['id' => 'detractor', 'label' => 'Eleştirmen (0-6)', 'color' => 'red'],
    ];

    public function key(): string
    {
        return 'customer-survey';
    }

    public function model(): string
    {
        return CustomerSurvey::class;
    }

    public function title(): string
    {
        return 'Müşteri Memnuniyeti';
    }

    public function singular(): string
    {
        return 'Memnuniyet Anketi';
    }

    public function subtitle(): string
    {
        return 'Müşteri memnuniyet anketleri, kriter ortalamaları ve NPS';
    }

    public function icon(): string
    {
        return 'face-smile';
    }

    public function titleField(): string
    {
        return 'code';
    }

    public function help(): string
    {
        return '<p class="mb-2">Müşterinin ihtiyaç ve beklentilerinin ne ölçüde karşılandığına dair algısı izlenir (ISO 9001 9.1.2).</p>'
            .'<ul class="list-disc pl-5 space-y-1"><li>Her müşteri yanıtı ayrı kayıttır; kriterler 1 (çok kötü) – 5 (çok iyi) arası puanlanır, boş bırakılan kriter ortalamaya girmez.</li>'
            .'<li>"Bizi tavsiye eder misiniz?" sorusu 0–10 arası puanlanır; NPS = destekçi oranı − eleştirmen oranı.</li>'
            .'<li>Ortalaması 3\'ün altında kalan yanıtlar için DÖF açılabilir. Sonuçlar kalite hedeflerine ve yönetimin gözden geçirmesine otomatik aktarılır.</li></ul>';
    }

    public function fields(): array
    {
        $fields = [
            Field::model('customer_id', 'Müşteri', Customer::class)->required()->table()->section('Anket'),
            Field::date('survey_date', 'Anket tarihi')->required()->default('today')->table()->section('Anket'),
            Field::select('channel', 'Kanal', self::CHANNELS)->required()->default('email')->section('Anket'),
            Field::text('respondent', 'Yanıtlayan kişi')->section('Anket'),
        ];
        foreach (self::CRITERIA as $key => $label) {
            $fields[] = Field::number('score_'.$key, $label.' (1-5)')->between(1, 5)->rules(['integer'])->section('Puanlar');
        }

        return [
            ...$fields,
            Field::number('average', 'Ortalama')->readonly()->table()->section('Puanlar'),
            Field::number('nps', 'Bizi tavsiye eder misiniz? (0-10)')->between(0, 10)->rules(['integer'])->table()->section('Puanlar'),
            Field::select('nps_group', 'NPS grubu', self::NPS_GROUPS)->readonly()->table()->section('Puanlar'),
            Field::textarea('comments', 'Müşteri görüşleri')->section('Değerlendirme'),
            Field::textarea('improvements', 'İyileştirme fırsatları')->section('Değerlendirme'),
            Field::user('responsible_id', 'Takip eden')->section('Değerlendirme'),
        ];
    }

    public function prepare(array $data, ?Model $record, User $user): array
    {
        $scores = array_filter(array_map(fn ($k) => $data['score_'.$k] ?? null, array_keys(self::CRITERIA)), fn ($v) => $v !== null && $v !== '');
        $data['average'] = $scores ? round(array_sum($scores) / count($scores), 2) : null;
        $nps = $data['nps'] ?? null;
        $data['nps_group'] = $nps === null || $nps === '' ? null : ((int) $nps >= 9 ? 'promoter' : ((int) $nps >= 7 ? 'passive' : 'detractor'));

        return $data;
    }

    public function indexExtensions(): array
    {
        return ['SurveySummary'];
    }

    public function indexData(Builder $query, User $user): array
    {
        return app(ImsMetrics::class)->surveySummary(today()->subYear(), today());
    }

    public function capaSource(): array
    {
        return ['key' => 'customer_survey', 'name' => 'Müşteri Memnuniyet Anketi'];
    }

    public function capaTitle(Model $record): string
    {
        /** @var CustomerSurvey $record */
        return 'Düşük memnuniyet: '.($record->customer->name ?? $record->code);
    }
}
