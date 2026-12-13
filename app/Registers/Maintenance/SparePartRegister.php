<?php

namespace App\Registers\Maintenance;

use App\Models\Maintenance\SparePart;
use App\Models\Supplier;
use App\Models\User;
use App\Registers\Field;
use App\Registers\Register;
use App\Services\Maintenance\SparePartStockService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/** Spare-part / consumable master data used on maintenance records, with stock. */
class SparePartRegister extends Register
{
    public function key(): string
    {
        return 'spare-part';
    }

    public function model(): string
    {
        return SparePart::class;
    }

    public function title(): string
    {
        return 'Yedek Parçalar';
    }

    public function singular(): string
    {
        return 'Yedek Parça';
    }

    public function subtitle(): string
    {
        return 'Bakımda kullanılan yedek parça ve sarf malzemeleri, stok takibi';
    }

    public function icon(): string
    {
        return 'boxes-stacked';
    }

    public function help(): string
    {
        return '<p class="mb-2">Bakım kayıtlarında kullanılan parçalar burada tanımlanır. Bir bakım kaydı tamamlandığında kullanılan miktar stoktan otomatik düşer ve bir stok hareketi oluşur.</p>'
            .'<p class="mb-2"><b>Stok girişi</b> (satın alma) parça detayından eklenir; girilen fiyat, maliyet takibi açıksa birim maliyete ağırlıklı ortalama olarak yansır.</p>'
            .'<p>Kritik stok seviyesinin altına düşen parçalar listede dikkat çeker.</p>';
    }

    public function fields(): array
    {
        return [
            Field::text('name', 'Parça adı')->required()->table()->wide(),
            Field::text('unit', 'Birim')->required()->default('Adet'),
            Field::number('stock_quantity', 'Stok miktarı')->required()->default(0)->table()->readonly()->help('Stok girişi ve bakım kullanımıyla kendiliğinden değişir.'),
            Field::number('critical_stock_level', 'Kritik stok seviyesi')->help('Bu seviyenin altına düşünce stoğu uyarılır.'),
            Field::number('unit_cost', 'Birim maliyet (TL)')->between(0, null)->table()->help('Maliyet takibi açıksa stok girişlerinden otomatik hesaplanır.'),
            Field::boolean('track_cost', 'Maliyet takibini etkinleştir')->default(true)->help('Açıksa, stok girişinde girilen fiyatla ağırlıklı ortalama birim maliyet otomatik güncellenir.'),
            Field::model('supplier_id', 'Tedarikçi', Supplier::class)->table(),
            Field::boolean('is_active', 'Aktif')->default(true)->table(),
            Field::textarea('notes', 'Notlar'),
        ];
    }

    public function actions(): array
    {
        return [
            'stockin' => [
                'quantity' => ['required', 'numeric', 'min:0.001'],
                'unit_cost' => ['nullable', 'numeric', 'min:0'],
                'moved_at' => ['nullable', 'date'],
                'note' => ['nullable', 'string', 'max:500'],
            ],
        ];
    }

    public function runAction(string $action, Model $record, array $data, User $user): string
    {
        /** @var SparePart $record */
        if ($action !== 'stockin') {
            return '';
        }

        app(SparePartStockService::class)->stockIn(
            $record,
            (float) $data['quantity'],
            isset($data['unit_cost']) ? (float) $data['unit_cost'] : null,
            $data['note'] ?? null,
            $user,
            isset($data['moved_at']) ? Carbon::parse($data['moved_at']) : null,
        );

        return 'Stok girişi kaydedildi.';
    }

    public function extensions(): array
    {
        return ['SparePartStockMovements'];
    }

    public function showData(Model $record, User $user): array
    {
        /** @var SparePart $record */
        $record->load(['stockMovements.movedBy:id,name', 'stockMovements.maintenanceRecordPart.maintenanceRecord:id,code']);

        return [
            'canEdit' => $this->canManage($user),
            'movements' => $record->stockMovements->map(fn ($m) => [
                'id' => $m->id, 'type' => $m->type, 'quantity' => $m->quantity, 'unit_cost' => $m->unit_cost,
                'total_cost' => $m->total_cost, 'balance_after' => $m->balance_after, 'note' => $m->note,
                'moved_by' => $m->movedBy?->name, 'moved_at' => $m->moved_at,
                'source' => $m->maintenanceRecordPart?->maintenanceRecord?->code,
            ])->values(),
            'usageSummary' => app(SparePartStockService::class)->usageSummary($record),
        ];
    }
}
