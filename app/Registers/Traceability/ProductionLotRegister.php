<?php

namespace App\Registers\Traceability;

use App\Models\Customer;
use App\Models\Machine;
use App\Models\Problem;
use App\Models\QualityForm\QualityMeasurement;
use App\Models\Supplier;
use App\Models\Traceability\ProductionLot;
use App\Models\Traceability\ProductionLotInput;
use App\Models\Traceability\ProductionLotShipment;
use App\Models\User;
use App\Registers\Field;
use App\Registers\Register;
use App\Services\Traceability\LotTraceService;
use App\Support\ModulePermission;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;
use RuntimeException;

/** Lot traceability (ISO 9001 8.5.2): what a lot was made from, where it went, and its quality records. */
class ProductionLotRegister extends Register
{
    public const TYPES = [
        ['id' => 'raw', 'label' => 'Hammadde', 'color' => 'blue'],
        ['id' => 'semi', 'label' => 'Yarı mamul', 'color' => 'amber'],
        ['id' => 'product', 'label' => 'Ürün', 'color' => 'green'],
    ];

    public const STATUSES = [
        ['id' => 'quarantine', 'label' => 'Karantina', 'color' => 'amber'],
        ['id' => 'released', 'label' => 'Serbest', 'color' => 'green'],
        ['id' => 'rejected', 'label' => 'Ret', 'color' => 'red'],
    ];

    public function __construct(private readonly LotTraceService $trace = new LotTraceService) {}

    public function key(): string
    {
        return 'production-lot';
    }

    public function model(): string
    {
        return ProductionLot::class;
    }

    public function title(): string
    {
        return 'Lot İzlenebilirliği';
    }

    public function singular(): string
    {
        return 'Lot';
    }

    public function subtitle(): string
    {
        return 'Hammaddeden müşteriye lotların izlenmesi';
    }

    public function icon(): string
    {
        return 'barcode';
    }

    public function help(): string
    {
        return '<p class="mb-2">Her lotun hangi lotlardan üretildiği ve hangi müşterilere gittiği kaydedilir (ISO 9001 8.5.2).</p>'
            .'<ul class="list-disc pl-5 space-y-1"><li><b>Geriye izleme</b> lotun hammaddelerini ve tedarikçilerini, <b>ileriye izleme</b> lotun girdiği ürünleri ve sevk edildiği müşterileri gösterir.</li>'
            .'<li>Yalnızca <b>Serbest</b> durumdaki lotlar üretimde kullanılabilir veya sevk edilebilir.</li>'
            .'<li>Kalite formlarına "Lot numarası" alanı eklenirse ölçümler, uygunsuzluk kaydına lot numarası yazılırsa uygunsuzluklar lot sayfasında görünür. Lot numaraları birebir aynı yazılmalıdır.</li></ul>';
    }

    public function fields(): array
    {
        return [
            Field::text('lot_number', 'Lot numarası')->required()->table()->rules(['max:100']),
            Field::text('title', 'Malzeme / ürün')->required()->table(),
            Field::select('lot_type', 'Tür', self::TYPES)->required()->default('product')->table(),
            Field::select('status', 'Durum', self::STATUSES)->required()->default('quarantine')->table(),
            Field::number('quantity', 'Miktar')->between(0, null)->table(),
            Field::text('unit', 'Birim')->rules(['max:20'])->help('Örnek: kg, adet'),
            Field::date('lot_date', 'Üretim / giriş tarihi')->default('today')->table(),
            Field::date('expiry_date', 'Son kullanma tarihi'),
            Field::model('supplier_id', 'Tedarikçi', Supplier::class)->help('Satın alınan lotlar için'),
            Field::text('supplier_lot', 'Tedarikçi lot numarası')->rules(['max:100']),
            Field::model('machine_id', 'Makine', Machine::class),
            Field::textarea('note', 'Not'),
        ];
    }

    public function prepare(array $data, ?Model $record, User $user): array
    {
        $data['lot_number'] = trim((string) $data['lot_number']);
        if (ProductionLot::where('lot_number', $data['lot_number'])->when($record, fn ($q) => $q->whereKeyNot($record?->getKey()))->exists()) {
            throw ValidationException::withMessages(['lot_number' => 'Bu lot numarası zaten kayıtlı.']);
        }
        if ($record instanceof ProductionLot && isset($data['quantity'])) {
            $used = (float) $record->usages()->sum('quantity') + (float) $record->shipments()->sum('quantity');
            if ((float) $data['quantity'] < $used) {
                throw ValidationException::withMessages(['quantity' => "Kullanılan ve sevk edilen miktardan ({$used}) az olamaz."]);
            }
        }

        return $data;
    }

    public function actions(): array
    {
        return [
            'addinput' => ['lot_number' => ['required', 'string', 'max:100'], 'quantity' => ['nullable', 'numeric', 'gt:0']],
            'removeinput' => ['id' => ['required', 'integer']],
            'addshipment' => [
                'customer_id' => ['required', 'integer', 'exists:customers,id'],
                'quantity' => ['nullable', 'numeric', 'gt:0'],
                'shipped_at' => ['required', 'date'],
                'reference' => ['nullable', 'string', 'max:100'],
            ],
            'removeshipment' => ['id' => ['required', 'integer']],
        ];
    }

    public function runAction(string $action, Model $record, array $data, User $user): string
    {
        /** @var ProductionLot $record */
        switch ($action) {
            case 'addinput':
                $input = ProductionLot::where('lot_number', trim($data['lot_number']))->lockForUpdate()->first()
                    ?? throw ValidationException::withMessages(['lot_number' => 'Bu numarayla kayıtlı lot yok.']);
                if ($input->id === $record->id || isset($this->trace->related($record->id, true)[$input->id])) {
                    throw ValidationException::withMessages(['lot_number' => 'Bu lot, bu lottan üretilmiş; girdi olarak eklenemez.']);
                }
                if ($record->inputs()->where('input_lot_id', $input->id)->exists()) {
                    throw ValidationException::withMessages(['lot_number' => 'Bu lot zaten ekli.']);
                }
                $this->assertAvailable($input, $data['quantity'] ?? null, 'lot_number');
                $record->inputs()->create(['input_lot_id' => $input->id, 'quantity' => $data['quantity'] ?? null]);

                return "{$input->lot_number} girdi olarak eklendi.";
            case 'removeinput':
                $record->inputs()->whereKey($data['id'])->firstOrFail()->delete();

                return 'Girdi lotu çıkarıldı.';
            case 'addshipment':
                $locked = ProductionLot::whereKey($record->id)->lockForUpdate()->firstOrFail();
                $this->assertAvailable($locked, $data['quantity'] ?? null, 'customer_id');
                $record->shipments()->create($data);

                return 'Sevkiyat kaydedildi.';
            case 'removeshipment':
                $record->shipments()->whereKey($data['id'])->firstOrFail()->delete();

                return 'Sevkiyat silindi.';
        }

        throw new RuntimeException('Bilinmeyen işlem.');
    }

    /** Only released lots may be used or shipped, and not more than is left */
    private function assertAvailable(ProductionLot $lot, mixed $quantity, string $errorKey): void
    {
        if ($lot->status !== 'released') {
            throw ValidationException::withMessages([$errorKey => "{$lot->lot_number} serbest durumda değil; kullanılamaz ve sevk edilemez."]);
        }
        $remaining = $this->trace->remaining($lot);
        if ($quantity !== null && $remaining !== null && round((float) $quantity, 3) > $remaining) {
            throw ValidationException::withMessages(['quantity' => "Lotta kalan miktar: {$remaining} {$lot->unit}"]);
        }
    }

    public function deleteBlocker(Model $record): ?string
    {
        /** @var ProductionLot $record */
        return $record->usages()->exists() || $record->shipments()->exists()
            ? 'Başka bir lotta kullanılmış veya sevk edilmiş lot silinemez.' : null;
    }

    public function extensions(): array
    {
        return ['LotTrace'];
    }

    public function showData(Model $record, User $user): array
    {
        /** @var ProductionLot $record */
        $back = $this->trace->related($record->id, false);
        $forward = $this->trace->related($record->id, true);
        $lots = ProductionLot::with('supplier:id,name')->whereIn('id', [...array_keys($back), ...array_keys($forward)])->get()->keyBy('id');
        $rows = fn (array $levels): array => array_map(fn (int $id, int $level): array => $this->lotRow($lots[$id], $level), array_keys($levels), $levels);
        $numbers = [$record->lot_number, ...$lots->pluck('lot_number')->all()];
        $canManage = $this->canManage($user);

        return [
            'remaining' => $this->trace->remaining($record),
            'inputs' => $record->inputs()->with('inputLot:id,lot_number,title,unit')->get()
                ->map(fn (ProductionLotInput $i) => ['id' => $i->id, 'lot_id' => $i->input_lot_id, 'lot_number' => $i->inputLot->lot_number, 'title' => $i->inputLot->title, 'quantity' => $i->quantity, 'unit' => $i->inputLot->unit])->all(),
            'back' => $rows($back),
            'forward' => $rows($forward),
            // Of this lot and of every lot it went into: the recall list
            'shipments' => ProductionLotShipment::with('customer:id,name', 'lot:id,lot_number,unit')
                ->whereIn('production_lot_id', [$record->id, ...array_keys($forward)])->orderBy('shipped_at')->get()
                ->map(fn (ProductionLotShipment $s) => ['id' => $s->id, 'own' => $s->production_lot_id === $record->id, 'lot_id' => $s->production_lot_id, 'lot_number' => $s->lot->lot_number, 'customer' => $s->customer->name, 'quantity' => $s->quantity, 'unit' => $s->lot->unit, 'shipped_at' => $s->shipped_at->toDateString(), 'reference' => $s->reference])->all(),
            'problems' => ModulePermission::allows($user, 'problem', 'view')
                ? Problem::whereIn('lot_number', $numbers)->latest('id')->limit(50)->get(['id', 'code', 'title', 'lot_number'])->toArray() : null,
            'measurements' => ModulePermission::allows($user, 'quality-measurement', 'view')
                ? QualityMeasurement::with('form:id,name')->whereIn('lot_number', $numbers)->latest('measured_at')->limit(50)->get()
                    ->map(fn (QualityMeasurement $m) => ['id' => $m->getKey(), 'lot_number' => $m->getAttribute('lot_number'), 'form' => $m->form?->getAttribute('name'), 'status' => $m->status->value, 'status_label' => $m->status->label(), 'measured_at' => $m->measured_at])->all() : null,
            'customers' => $canManage ? Customer::where('is_active', true)->orderBy('name')->get(['id', 'name'])->toArray() : [],
            'types' => self::TYPES,
            'statuses' => self::STATUSES,
            'canEdit' => $canManage,
        ];
    }

    /** @return array<string, mixed> */
    private function lotRow(ProductionLot $lot, int $level): array
    {
        return [
            ...$lot->only('id', 'lot_number', 'title', 'lot_type', 'status', 'supplier_lot'),
            'supplier' => $lot->supplier?->getAttribute('name'),
            'level' => $level,
        ];
    }
}
