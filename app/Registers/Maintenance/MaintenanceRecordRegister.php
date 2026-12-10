<?php

namespace App\Registers\Maintenance;

use App\Models\Machine;
use App\Models\Maintenance\MaintenancePlan;
use App\Models\Maintenance\MaintenanceRecord;
use App\Models\User;
use App\Registers\Field;
use App\Registers\Register;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Maintenance and breakdown records with downtime. Operators report
 * breakdowns; maintenance staff record the work and close them.
 */
class MaintenanceRecordRegister extends Register
{
    public const TYPES = [
        ['id' => 'breakdown', 'label' => 'Arıza', 'color' => 'red'],
        ['id' => 'planned', 'label' => 'Planlı bakım', 'color' => 'blue'],
        ['id' => 'repair', 'label' => 'Onarım', 'color' => 'orange'],
        ['id' => 'improvement', 'label' => 'İyileştirme / modifikasyon', 'color' => 'green'],
    ];

    public const STATUSES = [
        ['id' => 'open', 'label' => 'Açık', 'color' => 'red'],
        ['id' => 'done', 'label' => 'Tamamlandı', 'color' => 'green'],
    ];

    public function key(): string
    {
        return 'maintenance-record';
    }

    public function model(): string
    {
        return MaintenanceRecord::class;
    }

    public function title(): string
    {
        return 'Bakım ve Arıza Kayıtları';
    }

    public function singular(): string
    {
        return 'Bakım / Arıza Kaydı';
    }

    public function subtitle(): string
    {
        return 'Arıza bildirimleri, yapılan bakımlar ve duruş süreleri';
    }

    public function icon(): string
    {
        return 'screwdriver-wrench';
    }

    public function titleField(): string
    {
        return 'description';
    }

    public function help(): string
    {
        return '<ul class="list-disc pl-5 space-y-1"><li><b>Arıza bildir</b>: Operatör makineyi, başlama zamanını ve arızayı yazar; kayıt bakım ekibine açık olarak düşer.</li>'
            .'<li>Bakım ekibi yapılan işi, arıza nedenini, kullanılan parçaları ve bitiş zamanını girer; <b>duruş süresi</b> kendiliğinden hesaplanır ve kayıt tamamlanır.</li>'
            .'<li>Bir bakım planına bağlı kayıt tamamlandığında planın sonraki bakım tarihi ileri alınır.</li>'
            .'<li>Tekrarlayan veya kaliteyi etkileyen arızalar için DÖF açılabilir.</li></ul>';
    }

    public function fields(): array
    {
        return [
            Field::model('machine_id', 'Makine', Machine::class)->required()->table()->section('Bildirim'),
            Field::select('record_type', 'Kayıt türü', self::TYPES)->required()->default('breakdown')->table()->section('Bildirim'),
            Field::textarea('description', 'Arıza / iş tanımı')->required()->section('Bildirim'),
            Field::datetime('started_at', 'Başlangıç (duruş başladı)')->required()->default('now')->table()->section('Bildirim'),
            Field::user('reported_by_id', 'Bildiren')->readonly()->section('Bildirim'),

            Field::model('maintenance_plan_id', 'Bakım planı', MaintenancePlan::class, 'title')->manager()->section('Bakım'),
            Field::user('performed_by_id', 'Yapan')->manager()->table()->section('Bakım'),
            Field::textarea('work_done', 'Yapılan iş')->manager()->section('Bakım'),
            Field::textarea('failure_cause', 'Arıza nedeni')->manager()->section('Bakım'),
            Field::textarea('spare_parts', 'Kullanılan yedek parçalar')->manager()->section('Bakım'),
            Field::number('cost', 'Maliyet (TL)')->manager()->between(0, null)->section('Bakım'),
            Field::datetime('finished_at', 'Bitiş (makine çalışıyor)')->manager()->rules(['after_or_equal:started_at'])->section('Bakım'),
            Field::number('downtime_minutes', 'Duruş süresi (dk)')->readonly()->table()->section('Bakım'),
            Field::select('status', 'Durum', self::STATUSES)->readonly()->table()->section('Bakım'),
        ];
    }

    public function scope(Builder $query, User $user): Builder
    {
        return $this->canManage($user) ? $query : $query->where('reported_by_id', $user->id);
    }

    public function prepare(array $data, ?Model $record, User $user): array
    {
        if ($record === null) {
            $data['reported_by_id'] = $user->id;
        }
        // finished_at is manager-only: when it is not posted the stored value counts
        $finished = array_key_exists('finished_at', $data) ? $data['finished_at'] : $record?->getAttribute('finished_at');
        $started = $data['started_at'] ?? $record?->getAttribute('started_at');
        if ($finished && $started) {
            $data['downtime_minutes'] = (int) Carbon::parse($started)->diffInMinutes(Carbon::parse($finished));
            $data['status'] = 'done';
        } else {
            $data['downtime_minutes'] = null;
            $data['status'] = 'open';
        }

        return $data;
    }

    public function saved(Model $record, bool $created, User $user): void
    {
        /** @var MaintenanceRecord $record */
        if ($record->status !== 'done' || ! $record->maintenance_plan_id) {
            return;
        }
        $plan = MaintenancePlan::find($record->maintenance_plan_id);
        $done = $record->finished_at?->copy()->startOfDay();
        if ($plan && $done && (! $plan->last_done_at || $done->gte($plan->last_done_at))) {
            $plan->update(['last_done_at' => $done->toDateString(), 'next_due_at' => $plan->dueAfter($done)->toDateString()]);
        }
    }

    public function capaSource(): array
    {
        return ['key' => 'maintenance', 'name' => 'Makine Arızası'];
    }

    public function myWork(User $user): array
    {
        if (! $this->canManage($user)) {
            return [];
        }
        $items = [];
        foreach (MaintenanceRecord::with('machine:id,name')->where('status', 'open')->where(fn ($q) => $q->whereNull('performed_by_id')->orWhere('performed_by_id', $user->id))->orderBy('started_at')->get() as $r) {
            $items[] = ['code' => $r->code, 'title' => $r->machine?->name.': '.str($r->getAttribute('description'))->limit(60), 'reason' => 'Açık arıza / bakım', 'due' => $r->started_at, 'url' => route('maintenance-record.show', $r->id)];
        }

        return $items;
    }
}
