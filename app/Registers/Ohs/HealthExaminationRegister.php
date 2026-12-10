<?php

namespace App\Registers\Ohs;

use App\Models\Ohs\HealthExamination;
use App\Models\User;
use App\Registers\Field;
use App\Registers\Register;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Employee health examinations (6331 md. 15, İşyeri Hekimi Yönetmeliği).
 * Health data: employees see only their own records.
 */
class HealthExaminationRegister extends Register
{
    public const TYPES = [
        ['id' => 'pre_employment', 'label' => 'İşe giriş'],
        ['id' => 'periodic', 'label' => 'Periyodik'],
        ['id' => 'return_to_work', 'label' => 'İşe dönüş'],
        ['id' => 'job_change', 'label' => 'İş değişikliği'],
        ['id' => 'other', 'label' => 'Diğer'],
    ];

    /** Periodic examination interval in years by the workplace hazard class */
    public const HAZARD_CLASSES = [
        ['id' => 'low', 'label' => 'Az tehlikeli (5 yılda bir)', 'years' => 5],
        ['id' => 'medium', 'label' => 'Tehlikeli (3 yılda bir)', 'years' => 3],
        ['id' => 'high', 'label' => 'Çok tehlikeli (yılda bir)', 'years' => 1],
    ];

    public const RESULTS = [
        ['id' => 'fit', 'label' => 'Çalışmaya elverişli', 'color' => 'green'],
        ['id' => 'conditional', 'label' => 'Kısıtlı / şartlı elverişli', 'color' => 'amber'],
        ['id' => 'unfit', 'label' => 'Elverişsiz', 'color' => 'red'],
    ];

    public function key(): string
    {
        return 'health-examination';
    }

    public function model(): string
    {
        return HealthExamination::class;
    }

    public function title(): string
    {
        return 'Sağlık Muayeneleri';
    }

    public function singular(): string
    {
        return 'Sağlık Muayenesi';
    }

    public function subtitle(): string
    {
        return 'İşe giriş ve periyodik muayeneler, sonraki muayene tarihleri';
    }

    public function icon(): string
    {
        return 'stethoscope';
    }

    public function titleField(): string
    {
        return 'type';
    }

    public function help(): string
    {
        return '<ul class="list-disc pl-5 space-y-1"><li>Periyodik muayene sıklığı işyerinin tehlike sınıfına bağlıdır: az tehlikeli 5, tehlikeli 3, çok tehlikeli 1 yıl.</li>'
            .'<li>Sonraki muayene tarihi boş bırakılırsa tehlike sınıfına göre hesaplanır. Tarihi yaklaşan çalışanlar yetkililerin ana sayfasında listelenir (yalnızca çalışanın son muayenesi dikkate alınır).</li>'
            .'<li>Sağlık bilgileri gizlidir: çalışanlar yalnızca kendi kayıtlarını görür.</li></ul>';
    }

    public function fields(): array
    {
        return [
            Field::employee('employee_id', 'Çalışan')->required()->table(),
            Field::select('type', 'Muayene türü', self::TYPES)->required()->default('periodic')->table(),
            Field::date('examined_at', 'Muayene tarihi')->required()->table(),
            Field::text('doctor', 'İşyeri hekimi / sağlık kuruluşu'),
            Field::select('hazard_class', 'Tehlike sınıfı', array_map(fn ($h) => ['id' => $h['id'], 'label' => $h['label']], self::HAZARD_CLASSES)),
            Field::select('result', 'Sonuç', self::RESULTS)->required()->default('fit')->table(),
            Field::textarea('restrictions', 'Kısıtlamalar / öneriler'),
            Field::date('next_exam_date', 'Sonraki muayene')->table(),
            Field::textarea('note', 'Not'),
        ];
    }

    public function scope(Builder $query, User $user): Builder
    {
        return $this->canManage($user) ? $query : $query->where('employee_id', $this->employeeIdOf($user) ?? 0);
    }

    public function prepare(array $data, ?Model $record, User $user): array
    {
        if (empty($data['next_exam_date']) && ! empty($data['hazard_class'])) {
            $years = array_column(self::HAZARD_CLASSES, 'years', 'id')[$data['hazard_class']] ?? null;
            if ($years) {
                $data['next_exam_date'] = Carbon::parse($data['examined_at'])->addYearsNoOverflow($years)->toDateString();
            }
        }

        return $data;
    }

    public function myWork(User $user): array
    {
        if (! $this->canManage($user)) {
            return [];
        }
        $items = [];
        $records = HealthExamination::with('employee:id,name')
            ->whereDate('next_exam_date', '<=', today()->addDays(30))
            // only the employee's latest examination counts
            ->whereNotExists(fn ($q) => $q->from('health_examinations as later')
                ->whereColumn('later.employee_id', 'health_examinations.employee_id')
                ->whereColumn('later.examined_at', '>', 'health_examinations.examined_at'))
            ->get();
        foreach ($records as $h) {
            $items[] = ['code' => $h->code, 'title' => $h->employee->name ?? '', 'reason' => 'Periyodik sağlık muayenesi', 'due' => $h->next_exam_date, 'url' => route('health-examination.show', $h->id)];
        }

        return $items;
    }
}
