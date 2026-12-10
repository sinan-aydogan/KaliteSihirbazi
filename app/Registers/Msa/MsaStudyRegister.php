<?php

namespace App\Registers\Msa;

use App\Models\MeasurementDevice\MeasurementDevice;
use App\Models\Msa\MsaStudy;
use App\Models\User;
use App\Registers\Field;
use App\Registers\Register;
use App\Services\Quality\GageRrService;
use Illuminate\Database\Eloquent\Model;
use RuntimeException;

/** Measurement system analysis (IATF 16949 7.1.5.1.1): gauge R&R studies of the measuring devices. */
class MsaStudyRegister extends Register
{
    public const DECISIONS = [
        ['id' => 'acceptable', 'label' => 'Kabul edilebilir', 'color' => 'green'],
        ['id' => 'conditional', 'label' => 'Şartlı kabul', 'color' => 'amber'],
        ['id' => 'unacceptable', 'label' => 'Kabul edilemez', 'color' => 'red'],
    ];

    public function key(): string
    {
        return 'msa-study';
    }

    public function model(): string
    {
        return MsaStudy::class;
    }

    public function title(): string
    {
        return 'Ölçüm Sistemi Analizi (MSA)';
    }

    public function singular(): string
    {
        return 'MSA Çalışması';
    }

    public function subtitle(): string
    {
        return 'Ölçüm cihazlarının tekrarlanabilirlik ve tekrar üretilebilirlik (GR&R) çalışmaları';
    }

    public function icon(): string
    {
        return 'ruler-combined';
    }

    public function help(): string
    {
        return '<p class="mb-2">Ölçüm sisteminin kendisinden gelen değişkenlik, ölçülen parçaların değişkenliğiyle karşılaştırılır (IATF 16949 7.1.5.1.1, AIAG MSA ortalama ve açıklık yöntemi).</p>'
            .'<ul class="list-disc pl-5 space-y-1"><li>Çalışmada genellikle 10 parça, 3 operatör ve 3 tekrar kullanılır; her operatör her parçayı karışık sırayla ölçer.</li>'
            .'<li>Kayıt açıldıktan sonra detay sayfasındaki tabloya ölçümler girilir; tablo tamamlanınca <b>EV</b> (tekrarlanabilirlik), <b>AV</b> (tekrar üretilebilirlik), <b>%GRR</b> ve <b>ndc</b> (ayırt edilebilir kategori sayısı) hesaplanır.</li>'
            .'<li>Tolerans girilmişse karar toleransa göre, girilmemişse toplam değişkenliğe göre verilir: %10 ve altı kabul, %10–30 şartlı kabul, %30 üstü kabul edilemez. ndc en az 5 olmalıdır.</li>'
            .'<li>Kabul edilemeyen sonuçlar için kayıttan DÖF açılabilir.</li></ul>';
    }

    public function fields(): array
    {
        $sizes = GageRrService::sizes();
        $opts = fn (array $values): array => array_values(array_map(fn (int $v) => ['id' => $v, 'label' => (string) $v], $values));

        return [
            Field::text('title', 'Çalışma adı')->required()->table()->wide(),
            Field::model('measurement_device_id', 'Ölçüm cihazı', MeasurementDevice::class, 'code')->required()->table(),
            Field::text('characteristic', 'Ölçülen karakteristik')->table(),
            Field::number('tolerance', 'Tolerans aralığı (ÜTS − ATS)')->help('Boş bırakılırsa karar toplam değişkenliğe göre verilir.'),
            Field::select('operator_count', 'Operatör sayısı', $opts($sizes['operators']))->required()->default(3),
            Field::select('part_count', 'Parça sayısı', $opts($sizes['parts']))->required()->default(10),
            Field::select('trial_count', 'Tekrar sayısı', $opts($sizes['trials']))->required()->default(3),
            Field::text('operator_names', 'Operatörler')->help('Virgülle ayırın; boşsa A, B, C olarak adlandırılır.'),
            Field::user('owner_id', 'Sorumlu')->table(),
            Field::date('study_date', 'Çalışma tarihi')->default('today')->table(),
            Field::date('next_study_date', 'Sonraki çalışma tarihi'),
            Field::number('grr_percent', '%GRR')->readonly()->table(),
            Field::select('decision', 'Sonuç', self::DECISIONS)->readonly()->table(),
            Field::textarea('note', 'Not'),
        ];
    }

    public function prepare(array $data, ?Model $record, User $user): array
    {
        /** @var ?MsaStudy $record */
        return [...$data, ...$this->evaluate($record->measurements ?? [], $data)];
    }

    /**
     * @param  array<int, mixed>  $measurements
     * @param  array<string, mixed>  $data
     * @return array{results: ?array<string, mixed>, grr_percent: ?float, decision: ?string}
     */
    private function evaluate(array $measurements, array $data): array
    {
        $results = app(GageRrService::class)->analyse($measurements, (int) $data['operator_count'], (int) $data['part_count'], (int) $data['trial_count'],
            isset($data['tolerance']) && $data['tolerance'] !== '' ? (float) $data['tolerance'] : null);

        return ['results' => $results, 'grr_percent' => $results['judged_pct'] ?? null, 'decision' => $results['decision'] ?? null];
    }

    public function actions(): array
    {
        return [
            'measurements' => [
                'measurements' => ['present', 'array'],
                'measurements.*' => ['array'],
                'measurements.*.*' => ['array'],
                'measurements.*.*.*' => ['nullable', 'numeric'],
            ],
        ];
    }

    public function runAction(string $action, Model $record, array $data, User $user): string
    {
        /** @var MsaStudy $record */
        if ($action !== 'measurements') {
            throw new RuntimeException('Bilinmeyen işlem.');
        }

        // Keep only the cells of the study's grid
        $grid = [];
        for ($o = 0; $o < $record->operator_count; $o++) {
            for ($p = 0; $p < $record->part_count; $p++) {
                for ($t = 0; $t < $record->trial_count; $t++) {
                    $v = $data['measurements'][$o][$p][$t] ?? null;
                    $grid[$o][$p][$t] = is_numeric($v) ? (float) $v : null;
                }
            }
        }

        $record->update(['measurements' => $grid, ...$this->evaluate($grid, $record->only('operator_count', 'part_count', 'trial_count', 'tolerance'))]);

        return $record->results ? 'Ölçümler kaydedildi; GR&R hesaplandı.' : 'Ölçümler kaydedildi; tablo tamamlanınca sonuç hesaplanacak.';
    }

    public function extensions(): array
    {
        return ['MsaGrid'];
    }

    public function showData(Model $record, User $user): array
    {
        /** @var MsaStudy $record */
        return [
            'operators' => $record->operatorLabels(),
            'parts' => $record->part_count,
            'trials' => $record->trial_count,
            'hasTolerance' => $record->tolerance !== null,
            'measurements' => $record->measurements ?? [],
            'results' => $record->results,
            'decisions' => self::DECISIONS,
            'canEdit' => $this->canManage($user),
        ];
    }

    public function capaSource(): array
    {
        return ['key' => 'msa', 'name' => 'Ölçüm Sistemi Analizi (MSA)'];
    }

    public function capaTitle(Model $record): string
    {
        /** @var MsaStudy $record */
        return 'Yetersiz ölçüm sistemi: '.($record->measurementDevice->code ?? $record->code).' '.($record->characteristic ?? '');
    }

    public function myWork(User $user): array
    {
        $items = [];
        $due = MsaStudy::with('measurementDevice:id,code')->where('owner_id', $user->id)->whereNotNull('next_study_date')
            ->whereDate('next_study_date', '<=', today()->addDays(30))->get();
        foreach ($due as $study) {
            // Only the latest study of the device and characteristic is due
            $newer = MsaStudy::where('measurement_device_id', $study->measurement_device_id)->where('characteristic', $study->characteristic)
                ->where('id', '!=', $study->id)->whereDate('study_date', '>', $study->study_date ?? '1900-01-01')->exists();
            if (! $newer) {
                $items[] = ['code' => $study->code, 'title' => ($study->measurementDevice->code ?? '').' '.$study->characteristic, 'reason' => 'MSA çalışması tekrarı', 'due' => $study->next_study_date, 'url' => route('msa-study.show', $study->id)];
            }
        }

        return $items;
    }
}
