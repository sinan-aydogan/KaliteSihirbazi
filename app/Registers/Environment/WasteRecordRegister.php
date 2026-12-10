<?php

namespace App\Registers\Environment;

use App\Models\Environment\WasteRecord;
use App\Models\User;
use App\Registers\Field;
use App\Registers\Register;
use Illuminate\Database\Eloquent\Model;

/** Waste generated, stored and handed over (Atık Yönetimi Yönetmeliği, ISO 14001 8.1). */
class WasteRecordRegister extends Register
{
    /** Hazardous waste may be kept in temporary storage this many months */
    public const HAZARDOUS_STORAGE_MONTHS = 6;

    public const CATEGORIES = [
        ['id' => 'packaging', 'label' => 'Ambalaj'],
        ['id' => 'metal', 'label' => 'Metal / hurda'],
        ['id' => 'plastic', 'label' => 'Plastik'],
        ['id' => 'paper', 'label' => 'Kâğıt / karton'],
        ['id' => 'oil', 'label' => 'Atık yağ'],
        ['id' => 'chemical', 'label' => 'Kimyasal'],
        ['id' => 'electronic', 'label' => 'Elektronik (AEEE)'],
        ['id' => 'battery', 'label' => 'Pil / akü'],
        ['id' => 'medical', 'label' => 'Tıbbi'],
        ['id' => 'domestic', 'label' => 'Evsel nitelikli'],
        ['id' => 'other', 'label' => 'Diğer'],
    ];

    public const UNITS = [
        ['id' => 'kg', 'label' => 'kg'],
        ['id' => 'ton', 'label' => 'ton'],
        ['id' => 'lt', 'label' => 'litre'],
        ['id' => 'm3', 'label' => 'm³'],
        ['id' => 'adet', 'label' => 'adet'],
    ];

    public const DISPOSAL_METHODS = [
        ['id' => 'recycling', 'label' => 'Geri dönüşüm (R)'],
        ['id' => 'recovery', 'label' => 'Enerji geri kazanımı (R1)'],
        ['id' => 'incineration', 'label' => 'Yakma (D10)'],
        ['id' => 'landfill', 'label' => 'Düzenli depolama (D1)'],
        ['id' => 'treatment', 'label' => 'Arıtma / ön işlem (D9)'],
        ['id' => 'municipal', 'label' => 'Belediye toplama'],
        ['id' => 'other', 'label' => 'Diğer'],
    ];

    public const HAZARD = [
        ['id' => 1, 'label' => 'Tehlikeli', 'color' => 'red'],
        ['id' => 0, 'label' => 'Tehlikesiz', 'color' => 'gray'],
    ];

    public function key(): string
    {
        return 'waste';
    }

    public function model(): string
    {
        return WasteRecord::class;
    }

    public function title(): string
    {
        return 'Atık Kayıtları';
    }

    public function singular(): string
    {
        return 'Atık Kaydı';
    }

    public function subtitle(): string
    {
        return 'Atık kodu, miktar, geçici depolama ve lisanslı firmaya teslim';
    }

    public function icon(): string
    {
        return 'recycle';
    }

    public function titleField(): string
    {
        return 'waste_name';
    }

    public function help(): string
    {
        return '<ul class="list-disc pl-5 space-y-1"><li>Atık kodu Atık Yönetimi Yönetmeliği Ek-4 listesinden yazılır (örn. <b>15 01 10*</b>). Sonu <b>*</b> ile biten kodlar tehlikeli atık olarak işaretlenir.</li>'
            .'<li>Tehlikeli atıklar geçici depolamada en fazla '.self::HAZARDOUS_STORAGE_MONTHS.' ay kalabilir; süresi yaklaşan ve teslim edilmemiş tehlikeli atıklar yetkililerin ana sayfasında görünür.</li>'
            .'<li>Teslimde lisanslı firma ve UATF / MoTAT belge numarası girilir.</li></ul>';
    }

    public function fields(): array
    {
        return [
            Field::text('waste_code', 'Atık kodu')->required()->table()->rules(['regex:/^\d{2} ?\d{2} ?\d{2}\*?$/'])->help('6 hane, tehlikeli ise sonunda *'),
            Field::text('waste_name', 'Atığın adı')->required()->table(),
            Field::select('category', 'Kategori', self::CATEGORIES)->required()->table(),
            Field::select('hazardous', 'Tehlike', self::HAZARD)->readonly()->table(),
            Field::number('quantity', 'Miktar')->required()->between(0, null)->table(),
            Field::select('unit', 'Birim', self::UNITS)->required()->default('kg'),
            Field::department('department_id', 'Kaynak birim'),
            Field::date('stored_at', 'Depoya alınış')->required()->table(),
            Field::date('disposed_at', 'Teslim tarihi')->table(),
            Field::select('disposal_method', 'Bertaraf / geri kazanım', self::DISPOSAL_METHODS),
            Field::text('contractor', 'Lisanslı firma'),
            Field::text('manifest_no', 'UATF / MoTAT belge no'),
            Field::textarea('note', 'Not'),
        ];
    }

    public function prepare(array $data, ?Model $record, User $user): array
    {
        $code = preg_replace('/\D/', '', $data['waste_code']) ?? '';
        $data['hazardous'] = str_ends_with(trim($data['waste_code']), '*');
        $data['waste_code'] = trim(chunk_split($code, 2, ' ')).($data['hazardous'] ? '*' : '');

        return $data;
    }

    public function myWork(User $user): array
    {
        if (! $this->canManage($user)) {
            return [];
        }
        $items = [];
        $limit = today()->subMonthsNoOverflow(self::HAZARDOUS_STORAGE_MONTHS)->addDays(30);
        foreach (WasteRecord::where('hazardous', true)->whereNull('disposed_at')->whereDate('stored_at', '<=', $limit)->get() as $w) {
            $items[] = ['code' => $w->code, 'title' => $w->waste_code.' '.$w->waste_name, 'reason' => 'Tehlikeli atık depolama süresi', 'due' => $w->stored_at->copy()->addMonthsNoOverflow(self::HAZARDOUS_STORAGE_MONTHS), 'url' => route('waste.show', $w->id)];
        }

        return $items;
    }
}
