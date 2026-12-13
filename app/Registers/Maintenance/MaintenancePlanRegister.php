<?php

namespace App\Registers\Maintenance;

use App\Models\Machine;
use App\Models\Maintenance\MaintenancePlan;
use App\Models\User;
use App\Registers\Field;
use App\Registers\Register;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/** Preventive maintenance plans of the machines (ISO 9001 7.1.3). */
class MaintenancePlanRegister extends Register
{
    public const TYPES = [
        ['id' => 'preventive', 'label' => 'Periyodik (önleyici) bakım'],
        ['id' => 'autonomous', 'label' => 'Otonom bakım (operatör)'],
        ['id' => 'lubrication', 'label' => 'Yağlama'],
        ['id' => 'inspection', 'label' => 'Kontrol / muayene'],
        ['id' => 'predictive', 'label' => 'Kestirimci (ölçüm, titreşim...)'],
        ['id' => 'legal', 'label' => 'Yasal periyodik kontrol'],
    ];

    public const UNITS = [
        ['id' => 'day', 'label' => 'Gün'],
        ['id' => 'week', 'label' => 'Hafta'],
        ['id' => 'month', 'label' => 'Ay'],
        ['id' => 'year', 'label' => 'Yıl'],
    ];

    public function key(): string
    {
        return 'maintenance-plan';
    }

    public function model(): string
    {
        return MaintenancePlan::class;
    }

    public function title(): string
    {
        return 'Bakım Planları';
    }

    public function singular(): string
    {
        return 'Bakım Planı';
    }

    public function subtitle(): string
    {
        return 'Makinelerin periyodik, otonom ve yasal bakım/kontrol planları';
    }

    public function icon(): string
    {
        return 'calendar-check';
    }

    public function help(): string
    {
        return '<p class="mb-2">Ürün ve hizmet uygunluğu için gereken altyapının bakımı planlanır (ISO 9001 7.1.3). İş ekipmanlarının yasal periyodik kontrolleri de burada izlenebilir.</p>'
            .'<ul class="list-disc pl-5 space-y-1"><li>Her plan bir makine, bakım türü ve periyot içerir. Talimat ve kontrol maddeleri plana yazılır.</li>'
            .'<li>Plana bağlı bir bakım kaydı tamamlandığında son yapılma tarihi ve bir sonraki bakım tarihi kendiliğinden güncellenir.</li>'
            .'<li>Vadesi yaklaşan ve geçen bakımlar sorumlusunun ana sayfasında görünür.</li></ul>';
    }

    public function fields(): array
    {
        return [
            Field::model('machine_id', 'Makine', Machine::class)->required()->table(),
            Field::text('title', 'Bakım')->required()->table()->wide(),
            Field::select('maintenance_type', 'Bakım türü', self::TYPES)->required()->default('preventive')->table(),
            Field::number('interval_value', 'Periyot')->required()->between(1, 999)->default(1),
            Field::select('interval_unit', 'Periyot birimi', self::UNITS)->required()->default('month'),
            Field::user('responsible_id', 'Sorumlu')->table(),
            Field::number('estimated_minutes', 'Tahmini süre (dk)')->between(0, 10000),
            Field::textarea('instructions', 'Talimat / kontrol maddeleri'),
            Field::date('last_done_at', 'Son yapıldığı tarih')->help('İlk kayıtta biliniyorsa girin; sonra bakım kayıtlarından güncellenir.'),
            Field::date('next_due_at', 'Sonraki bakım')->readonly()->table(),
            Field::boolean('is_active', 'Aktif')->default(true),
        ];
    }

    public function prepare(array $data, ?Model $record, User $user): array
    {
        /** @var MaintenancePlan $plan */
        $plan = (new MaintenancePlan)->forceFill($data);
        $from = ! empty($data['last_done_at']) ? Carbon::parse($data['last_done_at']) : null;
        // Without a past date the first maintenance is due now
        $data['next_due_at'] = $from ? $plan->dueAfter($from)->toDateString() : ($record?->getAttribute('next_due_at') ?? today()->toDateString());

        return $data;
    }

    public function myWork(User $user): array
    {
        $items = [];
        $plans = MaintenancePlan::with('machine:id,name')->where('responsible_id', $user->id)->where('is_active', true)
            ->whereDate('next_due_at', '<=', today()->addDays(7))->orderBy('next_due_at')->get();
        foreach ($plans as $p) {
            $items[] = ['code' => $p->code, 'title' => $p->machine?->name.': '.$p->title, 'reason' => 'Planlı bakım', 'due' => $p->next_due_at,
                'url' => route('maintenance-record.index', ['new' => 1, 'machine_id' => $p->machine_id, 'maintenance_plan_id' => $p->id, 'record_type' => 'planned', 'description' => $p->title])];
        }

        return $items;
    }

    public function extensions(): array
    {
        return ['MaintenanceChecklistTemplate'];
    }

    public function showData(Model $record, User $user): array
    {
        /** @var MaintenancePlan $record */
        return [
            'canEdit' => $this->canManage($user),
            'checklistItems' => $record->checklistItems->map(fn ($i) => [
                'id' => $i->id, 'sort_order' => $i->sort_order, 'description' => $i->description, 'result_type' => $i->result_type,
                'expected_min' => $i->expected_min, 'expected_max' => $i->expected_max, 'unit' => $i->unit, 'is_required' => $i->is_required,
            ])->values(),
        ];
    }

    public function actions(): array
    {
        return [
            'additem' => [
                'description' => ['required', 'string', 'max:255'],
                'result_type' => ['required', 'in:ok_nok,measurement'],
                'expected_min' => ['nullable', 'numeric'],
                'expected_max' => ['nullable', 'numeric'],
                'unit' => ['nullable', 'string', 'max:30'],
                'is_required' => ['boolean'],
            ],
            'removeitem' => ['id' => ['required', 'integer']],
        ];
    }

    public function runAction(string $action, Model $record, array $data, User $user): string
    {
        /** @var MaintenancePlan $record */
        return match ($action) {
            'additem' => $this->addItem($record, $data),
            'removeitem' => $this->removeItem($record, $data),
            default => '',
        };
    }

    private function addItem(MaintenancePlan $record, array $data): string
    {
        $record->checklistItems()->create([
            ...$data,
            'sort_order' => ((int) $record->checklistItems()->max('sort_order')) + 1,
            'is_required' => $data['is_required'] ?? true,
        ]);

        return 'Kontrol maddesi eklendi.';
    }

    private function removeItem(MaintenancePlan $record, array $data): string
    {
        $record->checklistItems()->whereKey($data['id'])->delete();

        return 'Kontrol maddesi kaldırıldı.';
    }
}
