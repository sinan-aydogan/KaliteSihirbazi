<?php

namespace App\Registers\Maintenance;

use App\Models\HumanResources\Employee\Employee;
use App\Models\Machine;
use App\Models\Maintenance\MaintenancePlan;
use App\Models\Maintenance\MaintenanceRecord;
use App\Models\Maintenance\MaintenanceRecordChecklistResult;
use App\Models\Maintenance\SparePart;
use App\Models\User;
use App\Registers\Field;
use App\Registers\Register;
use App\Services\Maintenance\SparePartStockService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Maintenance and breakdown records with downtime. Operators report
 * breakdowns; maintenance staff record the work, the parts used, who did it
 * and close the record.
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
            .'<li>Bakım ekibi yapılan işi, arıza nedenini ve bitiş zamanını girer; kayıt detayından <b>kullanılan parçaları</b> ve <b>görevli teknisyenleri</b> ekler.</li>'
            .'<li>Planlı bir bakımda, planın kontrol listesi kayda kopyalanır; teknisyen her maddeyi OK/NOK veya ölçüm değeriyle işaretler.</li>'
            .'<li><b>Duruş süresi</b> kendiliğinden hesaplanır; kayıt tamamlanınca kullanılan parçaların stoğu otomatik düşer.</li>'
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
            Field::textarea('work_done', 'Yapılan iş')->manager()->section('Bakım'),
            Field::textarea('failure_cause', 'Arıza nedeni')->manager()->section('Bakım'),
            Field::boolean('is_outsourced', 'Dışarıdan hizmet alındı')->manager()->section('Bakım'),
            Field::text('external_firm_name', 'Dış firma adı')->manager()->help('Dışarıdan hizmet alındıysa firma adı')->section('Bakım'),
            Field::number('labor_cost', 'İşçilik / diğer maliyet (TL)')->manager()->between(0, null)->section('Bakım'),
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
        if ($created && $record->maintenance_plan_id) {
            $this->snapshotChecklist($record);
        }

        if ($record->status !== 'done') {
            return;
        }

        if (! $record->stock_deducted_at) {
            $stock = app(SparePartStockService::class);
            foreach ($record->parts as $part) {
                if ($part->sparePart) {
                    $stock->recordUsage($part, $user);
                }
            }
            $record->update(['stock_deducted_at' => now()]);
        }

        if (! $record->maintenance_plan_id) {
            return;
        }
        $plan = MaintenancePlan::find($record->maintenance_plan_id);
        $done = $record->finished_at?->copy()->startOfDay();
        if ($plan && $done && (! $plan->last_done_at || $done->gte($plan->last_done_at))) {
            $plan->update(['last_done_at' => $done->toDateString(), 'next_due_at' => $plan->dueAfter($done)->toDateString()]);
        }
    }

    private function snapshotChecklist(MaintenanceRecord $record): void
    {
        $plan = MaintenancePlan::with('checklistItems')->find($record->maintenance_plan_id);
        foreach ($plan?->checklistItems ?? [] as $item) {
            MaintenanceRecordChecklistResult::create([
                'maintenance_record_id' => $record->id,
                'maintenance_checklist_item_id' => $item->id,
                'sort_order' => $item->sort_order,
                'description' => $item->description,
                'result_type' => $item->result_type,
                'expected_min' => $item->expected_min,
                'expected_max' => $item->expected_max,
                'unit' => $item->unit,
            ]);
        }
    }

    public function extensions(): array
    {
        return ['MaintenanceChecklist', 'MaintenanceParts', 'MaintenanceTechnicians'];
    }

    public function showData(Model $record, User $user): array
    {
        /** @var MaintenanceRecord $record */
        $record->load(['checklistResults', 'parts.sparePart:id,code,name,unit,unit_cost', 'technicians.employee:id,name']);

        return [
            'canEdit' => $this->canManage($user),
            'checklistResults' => $record->checklistResults->map(fn (MaintenanceRecordChecklistResult $r) => [
                'id' => $r->id, 'sort_order' => $r->sort_order, 'description' => $r->description, 'result_type' => $r->result_type,
                'expected_min' => $r->expected_min, 'expected_max' => $r->expected_max, 'unit' => $r->unit,
                'result' => $r->result, 'measurement_value' => $r->measurement_value, 'note' => $r->note,
                'out_of_range' => $r->isOutOfRange(),
            ])->values(),
            'parts' => $record->parts->map(fn ($p) => [
                'id' => $p->id, 'spare_part_id' => $p->spare_part_id, 'code' => $p->sparePart->code, 'name' => $p->sparePart->name,
                'unit' => $p->sparePart->unit, 'quantity' => $p->quantity, 'unit_cost' => $p->unit_cost, 'total_cost' => $p->totalCost(),
            ])->values(),
            'technicians' => $record->technicians->map(fn ($t) => [
                'id' => $t->id, 'employee_id' => $t->employee_id, 'employee' => $t->employee?->name, 'role' => $t->role, 'spent_minutes' => $t->spent_minutes,
            ])->values(),
            'totalCost' => $record->totalCost(),
            'spareParts' => SparePart::query()->active()->orderBy('name')->get(['id', 'code', 'name', 'unit', 'unit_cost', 'stock_quantity']),
            'employees' => Employee::query()->orderBy('name')->limit(500)->get(['id', 'name']),
        ];
    }

    public function actions(): array
    {
        return [
            'addpart' => ['spare_part_id' => ['required', 'exists:spare_parts,id'], 'quantity' => ['required', 'numeric', 'min:0.001']],
            'removepart' => ['id' => ['required', 'integer']],
            'addtechnician' => ['employee_id' => ['required', 'exists:employees,id'], 'role' => ['nullable', 'string', 'max:50'], 'spent_minutes' => ['nullable', 'integer', 'min:0']],
            'removetechnician' => ['id' => ['required', 'integer']],
            'savechecklist' => [
                'results' => ['required', 'array'],
                'results.*.id' => ['required', 'integer'],
                'results.*.result' => ['nullable', 'in:ok,nok,na'],
                'results.*.measurement_value' => ['nullable', 'numeric'],
                'results.*.note' => ['nullable', 'string', 'max:2000'],
            ],
        ];
    }

    public function runAction(string $action, Model $record, array $data, User $user): string
    {
        /** @var MaintenanceRecord $record */
        return match ($action) {
            'addpart' => $this->addPart($record, $data, $user),
            'removepart' => $this->removePart($record, $data),
            'addtechnician' => $this->addTechnician($record, $data),
            'removetechnician' => $this->removeTechnician($record, $data),
            'savechecklist' => $this->saveChecklist($record, $data),
            default => '',
        };
    }

    private function addPart(MaintenanceRecord $record, array $data, User $user): string
    {
        $part = SparePart::findOrFail($data['spare_part_id']);
        $recordPart = $record->parts()->create(['spare_part_id' => $part->id, 'quantity' => $data['quantity'], 'unit_cost' => $part->unit_cost]);
        // A part added to an already-closed record adjusts stock right away (the bulk deduction already ran)
        if ($record->status === 'done' && $record->stock_deducted_at) {
            app(SparePartStockService::class)->recordUsage($recordPart, $user);
        }

        return 'Parça eklendi.';
    }

    private function removePart(MaintenanceRecord $record, array $data): string
    {
        $row = $record->parts()->findOrFail($data['id']);
        if ($record->status === 'done' && $record->stock_deducted_at) {
            app(SparePartStockService::class)->reverseUsage($row);
        }
        $row->delete();

        return 'Parça kaldırıldı.';
    }

    private function addTechnician(MaintenanceRecord $record, array $data): string
    {
        $record->technicians()->create($data);

        return 'Teknisyen eklendi.';
    }

    private function removeTechnician(MaintenanceRecord $record, array $data): string
    {
        $record->technicians()->whereKey($data['id'])->delete();

        return 'Teknisyen kaldırıldı.';
    }

    private function saveChecklist(MaintenanceRecord $record, array $data): string
    {
        foreach ($data['results'] as $row) {
            $record->checklistResults()->whereKey($row['id'])->update([
                'result' => $row['result'] ?? null,
                'measurement_value' => $row['measurement_value'] ?? null,
                'note' => $row['note'] ?? null,
            ]);
        }

        return 'Kontrol listesi kaydedildi.';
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
        foreach (MaintenanceRecord::with('machine:id,name')->where('status', 'open')->orderBy('started_at')->get() as $r) {
            $items[] = ['code' => $r->code, 'title' => $r->machine?->name.': '.str($r->getAttribute('description'))->limit(60), 'reason' => 'Açık arıza / bakım', 'due' => $r->started_at, 'url' => route('maintenance-record.show', $r->id)];
        }

        return $items;
    }
}
