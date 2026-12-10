<?php

namespace App\Registers\Context;

use App\Enums\Compliance\ManagementSystem;
use App\Models\Compliance\LegalRequirement;
use App\Models\Context\InterestedParty;
use App\Models\User;
use App\Registers\Field;
use App\Registers\Register;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** Interested parties, their needs and expectations (ISO 9001 / 14001 / 45001 4.2). */
class InterestedPartyRegister extends Register
{
    public const CATEGORIES = [
        ['id' => 'customer', 'label' => 'Müşteri'],
        ['id' => 'employee', 'label' => 'Çalışanlar'],
        ['id' => 'shareholder', 'label' => 'Ortaklar / yönetim'],
        ['id' => 'supplier', 'label' => 'Tedarikçi / taşeron'],
        ['id' => 'regulator', 'label' => 'Kamu kurumu / denetleyici'],
        ['id' => 'community', 'label' => 'Komşular / yerel halk'],
        ['id' => 'certification', 'label' => 'Belgelendirme kuruluşu'],
        ['id' => 'finance', 'label' => 'Banka / sigorta'],
        ['id' => 'union', 'label' => 'Sendika / meslek örgütü'],
        ['id' => 'ngo', 'label' => 'Sivil toplum'],
        ['id' => 'other', 'label' => 'Diğer'],
    ];

    public const LEVELS = [
        ['id' => 'low', 'label' => 'Düşük'],
        ['id' => 'medium', 'label' => 'Orta'],
        ['id' => 'high', 'label' => 'Yüksek'],
    ];

    /** Influence / interest grid (Mendelow) */
    public const STRATEGIES = [
        ['id' => 'manage_closely', 'label' => 'Yakından yönet', 'color' => 'red'],
        ['id' => 'keep_satisfied', 'label' => 'Memnun tut', 'color' => 'orange'],
        ['id' => 'keep_informed', 'label' => 'Bilgilendir', 'color' => 'blue'],
        ['id' => 'monitor', 'label' => 'İzle', 'color' => 'gray'],
    ];

    public function key(): string
    {
        return 'interested-party';
    }

    public function model(): string
    {
        return InterestedParty::class;
    }

    public function title(): string
    {
        return 'İlgili Taraflar';
    }

    public function singular(): string
    {
        return 'İlgili Taraf';
    }

    public function subtitle(): string
    {
        return 'İlgili tarafların ihtiyaç ve beklentileri, etki / ilgi matrisi';
    }

    public function icon(): string
    {
        return 'people-arrows';
    }

    public function titleField(): string
    {
        return 'name';
    }

    public function help(): string
    {
        return '<p class="mb-2">Yönetim sistemiyle ilgili tarafların ihtiyaç ve beklentileri belirlenir ve izlenir (madde 4.2).</p>'
            .'<ul class="list-disc pl-5 space-y-1"><li>Etki (güç) ve ilgi düzeyine göre strateji kendiliğinden belirlenir: ikisi de yüksekse <b>yakından yönet</b>, etki yüksek ilgi düşükse <b>memnun tut</b>, ilgi yüksek etki düşükse <b>bilgilendir</b>, ikisi de düşükse <b>izle</b>.</li>'
            .'<li>Beklentilerden uyulması zorunlu olanlar (mevzuat, sözleşme) <b>uyum yükümlülüğü</b> olarak işaretlenir ve Yasal Şartlar kaydıyla ilişkilendirilir (ISO 14001 / 45001).</li>'
            .'<li>Liste yılda en az bir kez gözden geçirilir.</li></ul>';
    }

    public function fields(): array
    {
        return [
            Field::text('name', 'İlgili taraf')->required()->table(),
            Field::select('category', 'Kategori', self::CATEGORIES)->required()->table(),
            Field::select('origin', 'İç / dış', ContextIssueRegister::ORIGINS)->required()->default('external'),
            Field::select('scope', 'Sistem', ManagementSystem::class)->required()->default('integrated'),
            Field::textarea('needs', 'İhtiyaç ve beklentileri')->required(),
            Field::boolean('compliance_obligation', 'Uyulması zorunlu (uyum yükümlülüğü)')->table(),
            Field::model('legal_requirement_id', 'İlgili yasal şart', LegalRequirement::class, 'title'),
            Field::select('influence', 'Etkisi (gücü)', self::LEVELS)->required()->default('medium'),
            Field::select('interest', 'İlgisi', self::LEVELS)->required()->default('medium'),
            Field::select('strategy', 'Strateji', self::STRATEGIES)->readonly()->table(),
            Field::textarea('monitoring', 'Nasıl izleniyor / iletişim')->help('Örn. yıllık müşteri anketi, çalışan temsilcisi toplantısı'),
            Field::user('owner_id', 'Takip eden')->table(),
            Field::date('review_date', 'Gözden geçirme tarihi'),
            Field::boolean('is_active', 'Geçerli')->default(true),
        ];
    }

    public static function strategy(string $influence, string $interest): string
    {
        $highInfluence = $influence === 'high';
        $highInterest = $interest === 'high';

        return match (true) {
            $highInfluence && $highInterest => 'manage_closely',
            $highInfluence => 'keep_satisfied',
            $highInterest => 'keep_informed',
            default => 'monitor',
        };
    }

    public function prepare(array $data, ?Model $record, User $user): array
    {
        $data['strategy'] = self::strategy($data['influence'], $data['interest']);
        $data['review_date'] ??= today()->addYear()->toDateString();

        return $data;
    }

    public function indexExtensions(): array
    {
        return ['PartyGrid'];
    }

    public function indexData(Builder $query, User $user): array
    {
        $parties = $query->where('is_active', true)->get(['id', 'name', 'strategy']);

        return [
            'grid' => collect(self::STRATEGIES)->map(fn ($s) => [...$s, 'items' => $parties->where('strategy', $s['id'])->values()->all()])->all(),
        ];
    }

    public function myWork(User $user): array
    {
        $items = [];
        foreach (InterestedParty::where('owner_id', $user->id)->where('is_active', true)->whereDate('review_date', '<=', today()->addDays(30))->get() as $p) {
            $items[] = ['code' => $p->code, 'title' => $p->name, 'reason' => 'İlgili taraf gözden geçirmesi', 'due' => $p->review_date, 'url' => route('interested-party.show', $p->id)];
        }

        return $items;
    }
}
