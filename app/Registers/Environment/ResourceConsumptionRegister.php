<?php

namespace App\Registers\Environment;

use App\Models\Environment\ResourceConsumption;
use App\Models\User;
use App\Registers\Field;
use App\Registers\Register;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/** Monthly energy, water and fuel consumption (ISO 14001 9.1, ISO 50001). */
class ResourceConsumptionRegister extends Register
{
    public const RESOURCES = [
        ['id' => 'electricity', 'label' => 'Elektrik', 'unit' => 'kWh'],
        ['id' => 'natural_gas', 'label' => 'Doğal gaz', 'unit' => 'Sm³'],
        ['id' => 'water', 'label' => 'Su', 'unit' => 'm³'],
        ['id' => 'diesel', 'label' => 'Motorin', 'unit' => 'lt'],
        ['id' => 'gasoline', 'label' => 'Benzin', 'unit' => 'lt'],
        ['id' => 'lpg', 'label' => 'LPG', 'unit' => 'kg'],
        ['id' => 'steam', 'label' => 'Buhar', 'unit' => 'ton'],
        ['id' => 'compressed_air', 'label' => 'Basınçlı hava', 'unit' => 'm³'],
        ['id' => 'paper', 'label' => 'Kâğıt', 'unit' => 'paket'],
    ];

    public function key(): string
    {
        return 'consumption';
    }

    public function model(): string
    {
        return ResourceConsumption::class;
    }

    public function title(): string
    {
        return 'Kaynak Tüketimleri';
    }

    public function singular(): string
    {
        return 'Tüketim Kaydı';
    }

    public function subtitle(): string
    {
        return 'Aylık elektrik, doğal gaz, su ve yakıt tüketimi';
    }

    public function icon(): string
    {
        return 'bolt';
    }

    public function titleField(): string
    {
        return 'resource';
    }

    public function help(): string
    {
        return '<ul class="list-disc pl-5 space-y-1"><li>Her kaynak için ayda bir kayıt girilir (fatura veya sayaç okuması). Birim kaynağa göre kendiliğinden yazılır.</li>'
            .'<li>Tüketimler kalite/çevre hedeflerinde gösterge olarak kullanılabilir ve yönetimin gözden geçirmesine girdi olur.</li></ul>';
    }

    public function fields(): array
    {
        return [
            Field::date('period', 'Dönem (ay)')->required()->table()->help('Ayın herhangi bir günü; ayın ilk gününe çevrilir'),
            Field::select('resource', 'Kaynak', array_map(fn ($r) => ['id' => $r['id'], 'label' => $r['label']], self::RESOURCES))->required()->table(),
            Field::number('quantity', 'Miktar')->required()->between(0, null)->table(),
            Field::text('unit', 'Birim')->readonly()->table(),
            Field::number('cost', 'Tutar (₺)')->between(0, null)->table(),
            Field::department('department_id', 'Birim / tesis')->table(),
            Field::textarea('note', 'Not'),
        ];
    }

    public function prepare(array $data, ?Model $record, User $user): array
    {
        $data['period'] = Carbon::parse($data['period'])->startOfMonth()->toDateString();
        $data['unit'] = array_column(self::RESOURCES, 'unit', 'id')[$data['resource']];

        return $data;
    }
}
