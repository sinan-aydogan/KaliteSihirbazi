<?php

namespace App\Registers\Maintenance;

use App\Models\Maintenance\SparePart;
use App\Models\Supplier;
use App\Registers\Field;
use App\Registers\Register;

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
        return '<p class="mb-2">Bakım kayıtlarında kullanılan parçalar burada tanımlanır. Bir bakım kaydı tamamlandığında kullanılan miktar stoktan otomatik düşer.</p>'
            .'<p>Kritik stok seviyesinin altına düşen parçalar listede dikkat çeker.</p>';
    }

    public function fields(): array
    {
        return [
            Field::text('name', 'Parça adı')->required()->table()->wide(),
            Field::text('unit', 'Birim')->required()->default('Adet'),
            Field::number('stock_quantity', 'Stok miktarı')->required()->default(0)->table(),
            Field::number('critical_stock_level', 'Kritik stok seviyesi')->help('Bu seviyenin altına düşünce stoğu uyarılır.'),
            Field::number('unit_cost', 'Birim maliyet (TL)')->between(0, null)->table(),
            Field::model('supplier_id', 'Tedarikçi', Supplier::class)->table(),
            Field::boolean('is_active', 'Aktif')->default(true)->table(),
            Field::textarea('notes', 'Notlar'),
        ];
    }
}
