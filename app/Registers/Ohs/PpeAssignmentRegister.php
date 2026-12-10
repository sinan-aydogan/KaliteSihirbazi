<?php

namespace App\Registers\Ohs;

use App\Models\Ohs\PpeAssignment;
use App\Models\User;
use App\Registers\Field;
use App\Registers\Register;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/** Personal protective equipment issued to employees (KKD Kullanımı Hakkında Yönetmelik). */
class PpeAssignmentRegister extends Register
{
    public const TYPES = [
        ['id' => 'helmet', 'label' => 'Baret'],
        ['id' => 'safety_shoes', 'label' => 'İş ayakkabısı'],
        ['id' => 'gloves', 'label' => 'İş eldiveni'],
        ['id' => 'glasses', 'label' => 'Koruyucu gözlük'],
        ['id' => 'face_shield', 'label' => 'Yüz siperi / kaynak maskesi'],
        ['id' => 'ear_protection', 'label' => 'Kulak koruyucu'],
        ['id' => 'respirator', 'label' => 'Toz / gaz maskesi'],
        ['id' => 'harness', 'label' => 'Paraşüt tipi emniyet kemeri'],
        ['id' => 'vest', 'label' => 'Reflektörlü yelek'],
        ['id' => 'workwear', 'label' => 'İş elbisesi'],
        ['id' => 'apron', 'label' => 'Koruyucu önlük'],
        ['id' => 'other', 'label' => 'Diğer'],
    ];

    public function key(): string
    {
        return 'ppe';
    }

    public function model(): string
    {
        return PpeAssignment::class;
    }

    public function title(): string
    {
        return 'KKD Zimmetleri';
    }

    public function singular(): string
    {
        return 'KKD Zimmeti';
    }

    public function subtitle(): string
    {
        return 'Çalışanlara verilen kişisel koruyucu donanımlar ve yenileme tarihleri';
    }

    public function icon(): string
    {
        return 'mitten';
    }

    public function titleField(): string
    {
        return 'ppe_type';
    }

    public function help(): string
    {
        return '<ul class="list-disc pl-5 space-y-1"><li>Her teslim ayrı kayıttır: çalışan, donanım, beden, adet ve teslim tarihi.</li>'
            .'<li><b>Yenileme süresi</b> girilirse sonraki yenileme tarihi hesaplanır; yaklaşan yenilemeler KKD yetkililerinin ana sayfasında görünür.</li>'
            .'<li>Çalışanlar yalnızca kendilerine verilen KKD\'leri görür.</li></ul>';
    }

    public function fields(): array
    {
        return [
            Field::employee('employee_id', 'Çalışan')->required()->table(),
            Field::select('ppe_type', 'Donanım', self::TYPES)->required()->table(),
            Field::text('description', 'Marka / model / standart')->help('Örn. EN 397, EN ISO 20345 S3'),
            Field::text('size', 'Beden / numara'),
            Field::number('quantity', 'Adet')->required()->between(1, 1000)->default(1)->table(),
            Field::date('issued_at', 'Teslim tarihi')->required()->table(),
            Field::user('issued_by_id', 'Teslim eden')->readonly(),
            Field::number('replacement_months', 'Yenileme süresi (ay)')->between(1, 120),
            Field::date('next_replacement_date', 'Sonraki yenileme')->table(),
            Field::boolean('acknowledged', 'Çalışan teslim tutanağını imzaladı')->table(),
            Field::date('returned_at', 'İade tarihi'),
            Field::textarea('note', 'Not'),
        ];
    }

    public function scope(Builder $query, User $user): Builder
    {
        return $this->canManage($user) ? $query : $query->where('employee_id', $this->employeeIdOf($user) ?? 0);
    }

    public function prepare(array $data, ?Model $record, User $user): array
    {
        if ($record === null) {
            $data['issued_by_id'] = $user->id;
        }
        if (empty($data['next_replacement_date']) && ! empty($data['replacement_months'])) {
            $data['next_replacement_date'] = Carbon::parse($data['issued_at'])->addMonthsNoOverflow((int) $data['replacement_months'])->toDateString();
        }

        return $data;
    }

    public function myWork(User $user): array
    {
        if (! $this->canManage($user)) {
            return [];
        }
        $items = [];
        $records = PpeAssignment::with('employee:id,name')->whereNull('returned_at')
            ->whereDate('next_replacement_date', '<=', today()->addDays(15))->get();
        $labels = array_column(self::TYPES, 'label', 'id');
        foreach ($records as $p) {
            $items[] = ['code' => $p->code, 'title' => ($p->employee->name ?? '').' — '.($labels[$p->ppe_type] ?? $p->ppe_type), 'reason' => 'KKD yenileme', 'due' => $p->next_replacement_date, 'url' => route('ppe.show', $p->id)];
        }

        return $items;
    }
}
