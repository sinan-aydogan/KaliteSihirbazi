<?php

namespace App\Registers\Context;

use App\Enums\Compliance\ManagementSystem;
use App\Models\Context\ContextIssue;
use App\Models\Risk;
use App\Models\User;
use App\Registers\Field;
use App\Registers\Register;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** Internal and external issues of the organization's context, SWOT and PESTLE (ISO 9001 4.1). */
class ContextIssueRegister extends Register
{
    public const ORIGINS = [
        ['id' => 'internal', 'label' => 'İç husus'],
        ['id' => 'external', 'label' => 'Dış husus'],
    ];

    public const SWOT = [
        ['id' => 'strength', 'label' => 'Güçlü yön', 'color' => 'green'],
        ['id' => 'weakness', 'label' => 'Zayıf yön', 'color' => 'orange'],
        ['id' => 'opportunity', 'label' => 'Fırsat', 'color' => 'blue'],
        ['id' => 'threat', 'label' => 'Tehdit', 'color' => 'red'],
    ];

    public const PESTLE = [
        ['id' => 'political', 'label' => 'Politik'],
        ['id' => 'economic', 'label' => 'Ekonomik'],
        ['id' => 'social', 'label' => 'Sosyal'],
        ['id' => 'technological', 'label' => 'Teknolojik'],
        ['id' => 'legal', 'label' => 'Yasal'],
        ['id' => 'environmental', 'label' => 'Çevresel'],
    ];

    public const IMPACTS = [
        ['id' => 'low', 'label' => 'Düşük', 'color' => 'gray'],
        ['id' => 'medium', 'label' => 'Orta', 'color' => 'amber'],
        ['id' => 'high', 'label' => 'Yüksek', 'color' => 'red'],
    ];

    public function key(): string
    {
        return 'context-issue';
    }

    public function model(): string
    {
        return ContextIssue::class;
    }

    public function title(): string
    {
        return 'Kuruluşun Bağlamı (SWOT / PESTLE)';
    }

    public function singular(): string
    {
        return 'Bağlam Hususu';
    }

    public function subtitle(): string
    {
        return 'Stratejik yönü etkileyen iç ve dış hususlar';
    }

    public function icon(): string
    {
        return 'compass';
    }

    public function help(): string
    {
        return '<p class="mb-2">Kuruluşun amacını ve yönetim sisteminin hedeflenen sonuçlarını etkileyen <b>iç ve dış hususlar</b> burada tutulur (ISO 9001, 14001, 45001 madde 4.1).</p>'
            .'<ul class="list-disc pl-5 space-y-1"><li>İç hususlar güçlü/zayıf yön, dış hususlar fırsat/tehdit olarak sınıflanır; dış hususlar için PESTLE boyutu seçilir.</li>'
            .'<li>Önemli hususlar için bir yanıt (strateji) yazılır ve gerekiyorsa <b>Risk</b> kaydıyla ilişkilendirilir (6.1).</li>'
            .'<li>Hususlar yılda en az bir kez gözden geçirilir; değişiklikler yönetimin gözden geçirmesine (9.3.2 b) otomatik girdi olur.</li></ul>';
    }

    public function fields(): array
    {
        return [
            Field::text('title', 'Husus')->required()->table()->wide(),
            Field::select('origin', 'İç / dış', self::ORIGINS)->required()->default('external')->table(),
            Field::select('swot', 'SWOT', self::SWOT)->required()->table(),
            Field::select('pestle', 'PESTLE boyutu', self::PESTLE)->table()->help('Dış hususlar için'),
            Field::select('scope', 'Sistem', ManagementSystem::class)->required()->default('integrated'),
            Field::textarea('description', 'Açıklama'),
            Field::select('impact', 'Etkisi', self::IMPACTS)->required()->default('medium')->table(),
            Field::textarea('response', 'Yanıt / strateji'),
            Field::model('risk_id', 'İlişkili risk', Risk::class, 'title'),
            Field::user('owner_id', 'Takip eden')->table(),
            Field::date('review_date', 'Gözden geçirme tarihi'),
            Field::boolean('is_active', 'Geçerli')->default(true),
        ];
    }

    public function prepare(array $data, ?Model $record, User $user): array
    {
        // Strengths and weaknesses are internal, opportunities and threats external
        $data['origin'] = in_array($data['swot'], ['strength', 'weakness'], true) ? 'internal' : 'external';
        if ($data['origin'] === 'internal') {
            $data['pestle'] = null;
        }
        $data['review_date'] ??= today()->addYear()->toDateString();

        return $data;
    }

    public function indexExtensions(): array
    {
        return ['SwotMatrix'];
    }

    public function indexData(Builder $query, User $user): array
    {
        $issues = $query->where('is_active', true)->orderByRaw("case impact when 'high' then 0 when 'medium' then 1 else 2 end")->get(['id', 'title', 'swot', 'impact']);

        return [
            'swot' => collect(self::SWOT)->map(fn ($q) => [...$q, 'items' => $issues->where('swot', $q['id'])->values()->all()])->all(),
        ];
    }

    public function myWork(User $user): array
    {
        $items = [];
        foreach (ContextIssue::where('owner_id', $user->id)->where('is_active', true)->whereDate('review_date', '<=', today()->addDays(30))->get() as $i) {
            $items[] = ['code' => $i->code, 'title' => $i->title, 'reason' => 'Bağlam hususu gözden geçirmesi', 'due' => $i->review_date, 'url' => route('context-issue.show', $i->id)];
        }

        return $items;
    }
}
