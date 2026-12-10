<?php

namespace App\Registers\Fmea;

use App\Models\Fmea\Fmea;
use App\Models\Fmea\FmeaItem;
use App\Models\Process\Process;
use App\Models\User;
use App\Registers\Field;
use App\Registers\Register;
use Illuminate\Database\Eloquent\Model;

/** FMEA studies: process (PFMEA) or design (DFMEA), with their failure mode rows. */
class FmeaRegister extends Register
{
    public const TYPES = [
        ['id' => 'process', 'label' => 'Proses FMEA (PFMEA)'],
        ['id' => 'design', 'label' => 'Tasarım FMEA (DFMEA)'],
    ];

    public const STATUSES = [
        ['id' => 'draft', 'label' => 'Hazırlanıyor', 'color' => 'amber'],
        ['id' => 'active', 'label' => 'Yürürlükte', 'color' => 'green'],
        ['id' => 'obsolete', 'label' => 'Geçersiz', 'color' => 'gray'],
    ];

    public function key(): string
    {
        return 'fmea';
    }

    public function model(): string
    {
        return Fmea::class;
    }

    public function title(): string
    {
        return 'FMEA';
    }

    public function singular(): string
    {
        return 'FMEA Çalışması';
    }

    public function subtitle(): string
    {
        return 'Hata türleri ve etkileri analizi (PFMEA / DFMEA)';
    }

    public function icon(): string
    {
        return 'table-list';
    }

    public function help(): string
    {
        return '<p class="mb-2">Proses veya tasarımdaki olası hata türleri, etkileri ve nedenleri sistematik olarak değerlendirilir (ISO 9001 6.1, IATF 16949 8.3.3.2 / 8.3.5.2).</p>'
            .'<ul class="list-disc pl-5 space-y-1"><li>Çalışma kaydı açıldıktan sonra detay sayfasından hata türü satırları eklenir.</li>'
            .'<li>Her satırda şiddet (S), oluşma (O) ve tespit (D) 1–10 arası puanlanır; <b>RPN</b> (S×O×D) ve <b>eylem önceliği (AP: Yüksek/Orta/Düşük)</b> kendiliğinden hesaplanır.</li>'
            .'<li>Önerilen aksiyonun sorumlusu ana sayfasında görür; aksiyon sonrası yeni S/O/D ile risk azalımı izlenir.</li></ul>';
    }

    public function fields(): array
    {
        return [
            Field::text('title', 'Çalışma adı')->required()->table()->wide(),
            Field::select('fmea_type', 'Tür', self::TYPES)->required()->default('process')->table(),
            Field::model('process_id', 'Süreç', Process::class),
            Field::text('product', 'Ürün / parça')->table(),
            Field::user('owner_id', 'Sorumlu')->table(),
            Field::textarea('team', 'Ekip'),
            Field::text('revision', 'Revizyon'),
            Field::date('started_at', 'Başlama tarihi')->default('today'),
            Field::date('review_date', 'Gözden geçirme tarihi'),
            Field::select('status', 'Durum', self::STATUSES)->required()->default('draft')->table(),
        ];
    }

    public function extensions(): array
    {
        return ['FmeaItems'];
    }

    public function showData(Model $record, User $user): array
    {
        $items = FmeaItem::with('responsible:id,name')->where('fmea_id', $record->getKey())
            ->orderByRaw("case action_priority when 'H' then 0 when 'M' then 1 else 2 end")->orderByDesc('rpn')->get();

        return ['items' => $items, 'canAddItems' => $this->canManage($user)];
    }

    public function deleteBlocker(Model $record): ?string
    {
        return FmeaItem::where('fmea_id', $record->getKey())->exists() ? 'Önce FMEA satırlarını silin.' : null;
    }

    public function myWork(User $user): array
    {
        $items = [];
        foreach (Fmea::where('owner_id', $user->id)->where('status', 'active')->whereDate('review_date', '<=', today()->addDays(30))->get() as $f) {
            $items[] = ['code' => $f->code, 'title' => $f->title, 'reason' => 'FMEA gözden geçirmesi', 'due' => $f->review_date, 'url' => route('fmea.show', $f->id)];
        }

        return $items;
    }
}
