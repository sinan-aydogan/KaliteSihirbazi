<?php

namespace App\Registers\Process;

use App\Models\Document\Document;
use App\Models\Process\Process;
use App\Models\QualityObjective;
use App\Models\Risk;
use App\Models\User;
use App\Registers\Field;
use App\Registers\Register;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** Process cards and the process map (ISO 9001 4.4, ISO 14001 / 45001 4.4). */
class ProcessRegister extends Register
{
    public const TYPES = [
        ['id' => 'management', 'label' => 'Yönetim süreci', 'color' => 'purple'],
        ['id' => 'core', 'label' => 'Ana (operasyonel) süreç', 'color' => 'blue'],
        ['id' => 'support', 'label' => 'Destek süreci', 'color' => 'green'],
    ];

    public function key(): string
    {
        return 'process';
    }

    public function model(): string
    {
        return Process::class;
    }

    public function title(): string
    {
        return 'Süreçler';
    }

    public function singular(): string
    {
        return 'Süreç Kartı';
    }

    public function subtitle(): string
    {
        return 'Süreç haritası ve süreç kartları';
    }

    public function icon(): string
    {
        return 'diagram-project';
    }

    public function titleField(): string
    {
        return 'name';
    }

    public function help(): string
    {
        return '<p class="mb-2">Yönetim sisteminin süreçleri ve birbirleriyle etkileşimi burada tanımlanır (ISO 9001 madde 4.4).</p>'
            .'<ul class="list-disc pl-5 space-y-1"><li>Her süreç için amaç, girdiler (ve sağlayıcıları), faaliyetler, çıktılar (ve müşterileri), kaynaklar ve süreç sahibi yazılır.</li>'
            .'<li>Süreç performansı <b>Kalite Hedefleri</b> ile, süreç riskleri <b>Risk</b> kayıtlarıyla, süreci yöneten prosedür ve talimatlar <b>Dokümanlar</b> ile ilişkilendirilir.</li>'
            .'<li>Önceki ve sonraki süreçler seçilerek süreç etkileşimi kurulur; liste sayfasındaki süreç haritası bu kayıtlardan oluşur.</li></ul>';
    }

    public function fields(): array
    {
        return [
            Field::text('name', 'Süreç adı')->required()->table()->section('Tanım'),
            Field::select('process_type', 'Süreç türü', self::TYPES)->required()->default('core')->table()->section('Tanım'),
            Field::number('sort_order', 'Haritadaki sıra')->default(0)->between(0, 999)->section('Tanım'),
            Field::department('department_id', 'Birim')->section('Tanım'),
            Field::user('owner_id', 'Süreç sahibi')->table()->section('Tanım'),
            Field::textarea('purpose', 'Amaç')->required()->section('Tanım'),
            Field::textarea('scope', 'Kapsam')->section('Tanım'),

            Field::textarea('inputs', 'Girdiler ve sağlayıcıları')->section('Girdi, faaliyet, çıktı'),
            Field::textarea('activities', 'Temel faaliyetler')->section('Girdi, faaliyet, çıktı'),
            Field::textarea('outputs', 'Çıktılar ve müşterileri')->section('Girdi, faaliyet, çıktı'),
            Field::textarea('resources', 'Kaynaklar (insan, altyapı, ortam)')->section('Girdi, faaliyet, çıktı'),

            Field::textarea('criteria', 'İzleme ve ölçme kriterleri')->section('Performans ve risk'),
            Field::models('objective_ids', 'Performans göstergeleri (kalite hedefleri)', QualityObjective::class, 'title')->section('Performans ve risk'),
            Field::models('risk_ids', 'Süreç riskleri', Risk::class, 'title')->section('Performans ve risk'),
            Field::models('document_ids', 'Süreci yöneten dokümanlar', Document::class, 'name')->section('Performans ve risk'),

            Field::models('upstream_ids', 'Önceki süreçler (girdi aldığı)', Process::class, 'name')->section('Etkileşim'),
            Field::models('downstream_ids', 'Sonraki süreçler (çıktı verdiği)', Process::class, 'name')->section('Etkileşim'),
            Field::date('review_date', 'Gözden geçirme tarihi')->section('Etkileşim'),
            Field::boolean('is_active', 'Geçerli')->default(true)->section('Etkileşim'),
        ];
    }

    public function prepare(array $data, ?Model $record, User $user): array
    {
        $data['review_date'] ??= today()->addYear()->toDateString();
        // A process does not feed itself
        if ($record !== null) {
            foreach (['upstream_ids', 'downstream_ids'] as $key) {
                $data[$key] = array_values(array_filter($data[$key] ?? [], fn ($id) => (int) $id !== $record->getKey()));
            }
        }

        return $data;
    }

    public function indexExtensions(): array
    {
        return ['ProcessMap'];
    }

    public function indexData(Builder $query, User $user): array
    {
        $processes = $query->where('is_active', true)->orderBy('sort_order')->orderBy('name')
            ->get(['id', 'code', 'name', 'process_type', 'upstream_ids', 'downstream_ids']);

        return [
            'map' => collect(self::TYPES)->map(fn ($t) => [...$t, 'items' => $processes->where('process_type', $t['id'])->values()->all()])->all(),
        ];
    }

    public function myWork(User $user): array
    {
        $items = [];
        foreach (Process::where('owner_id', $user->id)->where('is_active', true)->whereDate('review_date', '<=', today()->addDays(30))->get() as $p) {
            $items[] = ['code' => $p->code, 'title' => $p->name, 'reason' => 'Süreç kartı gözden geçirmesi', 'due' => $p->review_date, 'url' => route('process.show', $p->id)];
        }

        return $items;
    }
}
