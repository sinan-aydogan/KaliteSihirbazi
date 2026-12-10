<?php

namespace App\Registers\Ohs;

use App\Models\Ohs\EmergencyDrill;
use App\Models\User;
use App\Registers\Field;
use App\Registers\Register;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/** Emergency preparedness drills (ISO 45001 / 14001 8.2, Acil Durumlar Hakkında Yönetmelik). */
class EmergencyDrillRegister extends Register
{
    public const TYPES = [
        ['id' => 'fire', 'label' => 'Yangın'],
        ['id' => 'earthquake', 'label' => 'Deprem'],
        ['id' => 'evacuation', 'label' => 'Tahliye'],
        ['id' => 'chemical', 'label' => 'Kimyasal döküntü / sızıntı'],
        ['id' => 'first_aid', 'label' => 'İlk yardım'],
        ['id' => 'flood', 'label' => 'Sel / su baskını'],
        ['id' => 'other', 'label' => 'Diğer'],
    ];

    public const RESULTS = [
        ['id' => 'successful', 'label' => 'Başarılı', 'color' => 'green'],
        ['id' => 'needs_improvement', 'label' => 'İyileştirme gerekli', 'color' => 'amber'],
        ['id' => 'failed', 'label' => 'Başarısız', 'color' => 'red'],
    ];

    public const STATUSES = [
        ['id' => 'planned', 'label' => 'Planlandı', 'color' => 'blue'],
        ['id' => 'done', 'label' => 'Yapıldı', 'color' => 'green'],
        ['id' => 'cancelled', 'label' => 'İptal', 'color' => 'gray'],
    ];

    public function key(): string
    {
        return 'emergency-drill';
    }

    public function model(): string
    {
        return EmergencyDrill::class;
    }

    public function title(): string
    {
        return 'Acil Durum Tatbikatları';
    }

    public function singular(): string
    {
        return 'Tatbikat';
    }

    public function subtitle(): string
    {
        return 'Yangın, deprem, tahliye ve çevre acil durum tatbikatları';
    }

    public function icon(): string
    {
        return 'fire-extinguisher';
    }

    public function help(): string
    {
        return '<ul class="list-disc pl-5 space-y-1"><li>Tatbikatlar en az yılda bir yapılmalıdır. Tatbikat yapıldığında sonraki tatbikat tarihi boşsa bir yıl sonrası olarak önerilir.</li>'
            .'<li>Planlanan tatbikat sorumlunun ana sayfasına düşer.</li>'
            .'<li>Tatbikatta görülen eksikler için kayıt sayfasından DÖF açılabilir.</li></ul>';
    }

    public function fields(): array
    {
        return [
            Field::text('title', 'Tatbikat')->required()->table()->wide()->section('Plan'),
            Field::select('type', 'Senaryo türü', self::TYPES)->required()->table()->section('Plan'),
            Field::date('planned_date', 'Planlanan tarih')->required()->table()->section('Plan'),
            Field::text('location', 'Yer')->section('Plan'),
            Field::user('responsible_id', 'Sorumlu')->table()->section('Plan'),
            Field::textarea('scenario', 'Senaryo')->section('Plan'),
            Field::select('status', 'Durum', self::STATUSES)->required()->default('planned')->table()->section('Sonuç'),
            Field::date('performed_at', 'Yapıldığı tarih')->section('Sonuç'),
            Field::number('participants', 'Katılımcı sayısı')->between(0, 100000)->section('Sonuç'),
            Field::number('duration_minutes', 'Tahliye / müdahale süresi (dk)')->between(0, 10000)->section('Sonuç'),
            Field::select('result', 'Değerlendirme', self::RESULTS)->table()->section('Sonuç'),
            Field::textarea('observations', 'Gözlemler ve eksikler')->section('Sonuç'),
            Field::date('next_drill_date', 'Sonraki tatbikat')->section('Sonuç'),
        ];
    }

    public function prepare(array $data, ?Model $record, User $user): array
    {
        if (! empty($data['performed_at']) && $data['status'] === 'planned') {
            $data['status'] = 'done';
        }
        if ($data['status'] === 'done' && empty($data['performed_at'])) {
            $data['performed_at'] = today()->toDateString();
        }
        if ($data['status'] === 'done' && empty($data['next_drill_date'])) {
            $data['next_drill_date'] = Carbon::parse($data['performed_at'])->addYear()->toDateString();
        }

        return $data;
    }

    public function capaSource(): array
    {
        return ['key' => 'emergency_drill', 'name' => 'Acil Durum Tatbikatı'];
    }

    public function myWork(User $user): array
    {
        $items = [];
        foreach (EmergencyDrill::where('responsible_id', $user->id)->where('status', 'planned')->get() as $d) {
            $items[] = ['code' => $d->code, 'title' => $d->title, 'reason' => 'Planlanan tatbikat', 'due' => $d->planned_date, 'url' => route('emergency-drill.show', $d->id)];
        }

        return $items;
    }
}
