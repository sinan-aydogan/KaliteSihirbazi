<?php

namespace App\Registers\Environment;

use App\Models\Compliance\LegalRequirement;
use App\Models\Environment\EnvironmentalAspect;
use App\Models\User;
use App\Registers\Field;
use App\Registers\Register;
use Illuminate\Database\Eloquent\Model;

/** Environmental aspects and impacts with their significance (ISO 14001 6.1.2). */
class EnvironmentalAspectRegister extends Register
{
    /** Score from which an aspect is significant (severity × probability × frequency, max 125) */
    public const SIGNIFICANCE_THRESHOLD = 27;

    public const CONDITIONS = [
        ['id' => 'normal', 'label' => 'Normal'],
        ['id' => 'abnormal', 'label' => 'Anormal (bakım, devreye alma)'],
        ['id' => 'emergency', 'label' => 'Acil durum'],
    ];

    public const SEVERITY = [
        ['id' => 1, 'label' => '1 — Önemsiz (etki yok denecek kadar az)'],
        ['id' => 2, 'label' => '2 — Düşük (işletme içinde, kısa süreli)'],
        ['id' => 3, 'label' => '3 — Orta (işletme içinde, giderilebilir)'],
        ['id' => 4, 'label' => '4 — Yüksek (işletme dışına taşar)'],
        ['id' => 5, 'label' => '5 — Çok yüksek (kalıcı / geniş alan)'],
    ];

    public const PROBABILITY = [
        ['id' => 1, 'label' => '1 — Çok düşük'],
        ['id' => 2, 'label' => '2 — Düşük'],
        ['id' => 3, 'label' => '3 — Orta'],
        ['id' => 4, 'label' => '4 — Yüksek'],
        ['id' => 5, 'label' => '5 — Çok yüksek / sürekli'],
    ];

    public const FREQUENCY = [
        ['id' => 1, 'label' => '1 — Yılda bir veya daha az'],
        ['id' => 2, 'label' => '2 — Yılda birkaç kez'],
        ['id' => 3, 'label' => '3 — Ayda bir'],
        ['id' => 4, 'label' => '4 — Haftada bir'],
        ['id' => 5, 'label' => '5 — Her gün / sürekli'],
    ];

    public const SIGNIFICANCE = [
        ['id' => 1, 'label' => 'Önemli', 'color' => 'red'],
        ['id' => 0, 'label' => 'Önemsiz', 'color' => 'green'],
    ];

    public const STATUSES = [
        ['id' => 'open', 'label' => 'Kontrol bekliyor', 'color' => 'amber'],
        ['id' => 'controlled', 'label' => 'Kontrol altında', 'color' => 'green'],
    ];

    public function key(): string
    {
        return 'environmental-aspect';
    }

    public function model(): string
    {
        return EnvironmentalAspect::class;
    }

    public function title(): string
    {
        return 'Çevre Boyutları ve Etkileri';
    }

    public function singular(): string
    {
        return 'Çevre Boyutu';
    }

    public function subtitle(): string
    {
        return 'Faaliyetlerin çevre boyutları, etkileri ve önem değerlendirmesi';
    }

    public function icon(): string
    {
        return 'leaf';
    }

    public function titleField(): string
    {
        return 'aspect';
    }

    public function help(): string
    {
        return '<p class="mb-2">Her faaliyetin <b>çevre boyutu</b> (emisyon, atık, deşarj, kaynak kullanımı...) ve doğurduğu <b>etki</b> kaydedilir (ISO 14001 6.1.2).</p>'
            .'<ul class="list-disc pl-5 space-y-1"><li>Önem puanı = Şiddet × Olasılık × Sıklık (1–125). '.self::SIGNIFICANCE_THRESHOLD.' ve üzeri veya ilgili bir yasal şartı olan boyutlar <b>önemli</b> sayılır.</li>'
            .'<li>Önemli boyutlar için operasyonel kontrol, sorumlu ve termin girilir; termin sorumlunun ana sayfasına düşer.</li>'
            .'<li>Normal, anormal (bakım, devreye alma) ve acil durum koşulları ayrı ayrı değerlendirilmelidir.</li></ul>';
    }

    public function fields(): array
    {
        return [
            Field::department('department_id', 'Birim / bölüm')->table()->section('Boyut'),
            Field::text('activity', 'Faaliyet / ürün / hizmet')->required()->table()->section('Boyut'),
            Field::text('aspect', 'Çevre boyutu')->required()->table()->help('Örn. boya kabininden VOC emisyonu')->section('Boyut'),
            Field::textarea('impact', 'Çevresel etki')->required()->section('Boyut'),
            Field::select('condition', 'Koşul', self::CONDITIONS)->required()->default('normal')->section('Boyut'),
            Field::model('legal_requirement_id', 'İlgili yasal şart', LegalRequirement::class, 'title')->section('Boyut'),

            Field::select('severity', 'Şiddet', self::SEVERITY)->required()->section('Önem değerlendirmesi'),
            Field::select('probability', 'Olasılık', self::PROBABILITY)->required()->section('Önem değerlendirmesi'),
            Field::select('frequency', 'Sıklık', self::FREQUENCY)->required()->section('Önem değerlendirmesi'),
            Field::number('score', 'Önem puanı')->readonly()->table()->section('Önem değerlendirmesi'),
            Field::select('significant', 'Önem', self::SIGNIFICANCE)->readonly()->table()->section('Önem değerlendirmesi'),

            Field::textarea('controls', 'Operasyonel kontroller')->section('Kontrol'),
            Field::user('responsible_id', 'Sorumlu')->table()->section('Kontrol'),
            Field::date('due_date', 'Termin')->section('Kontrol'),
            Field::select('status', 'Durum', self::STATUSES)->required()->default('open')->table()->section('Kontrol'),
            Field::date('review_date', 'Gözden geçirme tarihi')->section('Kontrol'),
        ];
    }

    public function prepare(array $data, ?Model $record, User $user): array
    {
        $data['score'] = (int) $data['severity'] * (int) $data['probability'] * (int) $data['frequency'];
        $data['significant'] = $data['score'] >= self::SIGNIFICANCE_THRESHOLD || ! empty($data['legal_requirement_id']);

        return $data;
    }

    public function capaSource(): array
    {
        return ['key' => 'environmental_aspect', 'name' => 'Çevre Boyutu'];
    }

    public function capaTitle(Model $record): string
    {
        return 'Çevre boyutu: '.$record->getAttribute('aspect');
    }

    public function myWork(User $user): array
    {
        $items = [];
        foreach (EnvironmentalAspect::where('responsible_id', $user->id)->where('status', 'open')->where('significant', true)->get() as $a) {
            $items[] = ['code' => $a->code, 'title' => $a->aspect, 'reason' => 'Önemli çevre boyutu kontrolü', 'due' => $a->due_date, 'url' => route('environmental-aspect.show', $a->id)];
        }
        foreach (EnvironmentalAspect::where('responsible_id', $user->id)->whereDate('review_date', '<=', today()->addDays(30))->get() as $a) {
            $items[] = ['code' => $a->code, 'title' => $a->aspect, 'reason' => 'Çevre boyutu gözden geçirmesi', 'due' => $a->review_date, 'url' => route('environmental-aspect.show', $a->id)];
        }

        return $items;
    }
}
