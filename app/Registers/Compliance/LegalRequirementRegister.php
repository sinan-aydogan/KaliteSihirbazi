<?php

namespace App\Registers\Compliance;

use App\Enums\Compliance\ComplianceStatus;
use App\Enums\Compliance\ManagementSystem;
use App\Models\Compliance\LegalRequirement;
use App\Models\User;
use App\Registers\Field;
use App\Registers\Register;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/** Legal and other requirements, shared by quality, OHS and environment. */
class LegalRequirementRegister extends Register
{
    public const TYPES = [
        ['id' => 'law', 'label' => 'Kanun'],
        ['id' => 'regulation', 'label' => 'Yönetmelik'],
        ['id' => 'communique', 'label' => 'Tebliğ / Genelge'],
        ['id' => 'permit', 'label' => 'İzin / Lisans / Ruhsat'],
        ['id' => 'standard', 'label' => 'Standart'],
        ['id' => 'customer', 'label' => 'Müşteri şartı'],
        ['id' => 'other', 'label' => 'Diğer'],
    ];

    public function key(): string
    {
        return 'legal-requirement';
    }

    public function model(): string
    {
        return LegalRequirement::class;
    }

    public function title(): string
    {
        return 'Yasal Şartlar';
    }

    public function singular(): string
    {
        return 'Yasal Şart';
    }

    public function subtitle(): string
    {
        return 'Kalite, İSG ve çevre mevzuatı, izinler ve uyum değerlendirmesi';
    }

    public function icon(): string
    {
        return 'gavel';
    }

    public function help(): string
    {
        return '<p class="mb-2">Kuruluşa uygulanan kanun, yönetmelik, tebliğ, izin/ruhsat ve müşteri şartları burada tutulur (ISO 9001 4.2, ISO 45001 ve ISO 14001 6.1.3).</p>'
            .'<ul class="list-disc pl-5 space-y-1"><li><b>Kapsam</b> şartın hangi sisteme ait olduğunu gösterir; ortak şartlar her üç sistemde de geçerlidir.</li>'
            .'<li><b>Uyum değerlendirmesi</b>: Değerlendirme yapıldığında durum ve tarih girilir; bir sonraki değerlendirme tarihi, boş bırakılırsa periyoda göre hesaplanır (9.1.2).</li>'
            .'<li>Sorumlu kişinin ana sayfasında, değerlendirme tarihi yaklaşan ve <b>geçerlilik süresi</b> dolmak üzere olan izinler listelenir.</li>'
            .'<li>Uygun olmayan bir şart için kayıt sayfasından DÖF açılabilir.</li></ul>';
    }

    public function fields(): array
    {
        return [
            Field::text('title', 'Şartın adı')->required()->table()->wide()->section('Mevzuat'),
            Field::select('scope', 'Kapsam', ManagementSystem::class)->required()->table()->default('integrated')->section('Mevzuat'),
            Field::select('type', 'Tür', self::TYPES)->required()->table()->default('regulation')->section('Mevzuat'),
            Field::text('reference', 'Dayanak / Resmî Gazete')->help('Örn. RG 30.06.2012/28339, md. 5')->section('Mevzuat'),
            Field::text('issuer', 'Yayımlayan kurum')->section('Mevzuat'),
            Field::date('publication_date', 'Yayım tarihi')->section('Mevzuat'),
            Field::text('url', 'Bağlantı')->rules(['url'])->section('Mevzuat'),
            Field::textarea('requirement', 'Şartın özeti / getirdiği yükümlülükler')->section('Mevzuat'),
            Field::textarea('applicability', 'Kuruluşa uygulanışı')->help('Hangi faaliyet, süreç veya alanda nasıl karşılanıyor?')->section('Uygulama'),
            Field::department('department_id', 'İlgili birim')->section('Uygulama'),
            Field::user('owner_id', 'Sorumlu')->table()->section('Uygulama'),
            Field::date('valid_until', 'Geçerlilik bitişi')->help('İzin, ruhsat veya lisanslar için')->table()->section('Uygulama'),
            Field::select('compliance_status', 'Uyum durumu', ComplianceStatus::class)->required()->table()->default('not_evaluated')->section('Uyum değerlendirmesi'),
            Field::date('last_evaluated_at', 'Son değerlendirme')->section('Uyum değerlendirmesi'),
            Field::number('evaluation_interval_months', 'Değerlendirme periyodu (ay)')->required()->between(1, 60)->default(12)->section('Uyum değerlendirmesi'),
            Field::date('next_evaluation_date', 'Sonraki değerlendirme')->table()->section('Uyum değerlendirmesi'),
            Field::textarea('evaluation_note', 'Değerlendirme notu / kanıt')->section('Uyum değerlendirmesi'),
            Field::boolean('is_active', 'Yürürlükte')->default(true)->section('Uyum değerlendirmesi'),
        ];
    }

    public function prepare(array $data, ?Model $record, User $user): array
    {
        if (empty($data['next_evaluation_date']) && ! empty($data['last_evaluated_at'])) {
            $data['next_evaluation_date'] = Carbon::parse($data['last_evaluated_at'])
                ->addMonthsNoOverflow((int) $data['evaluation_interval_months'])->toDateString();
        }
        // A new evaluation date moves the next one, unless it was entered by hand
        if ($record instanceof LegalRequirement && ! empty($data['last_evaluated_at'])
            && $record->last_evaluated_at?->toDateString() !== Carbon::parse($data['last_evaluated_at'])->toDateString()
            && $record->next_evaluation_date?->toDateString() === ($data['next_evaluation_date'] ?? null)) {
            $data['next_evaluation_date'] = Carbon::parse($data['last_evaluated_at'])
                ->addMonthsNoOverflow((int) $data['evaluation_interval_months'])->toDateString();
        }

        return $data;
    }

    public function capaSource(): array
    {
        return ['key' => 'legal_requirement', 'name' => 'Yasal Şart Uygunsuzluğu'];
    }

    public function capaTitle(Model $record): string
    {
        return 'Yasal şart uygunsuzluğu: '.$record->getAttribute('title');
    }

    public function deleteBlocker(Model $record): ?string
    {
        return null;
    }

    public function myWork(User $user): array
    {
        $soon = today()->addDays(30);
        $items = [];
        $records = LegalRequirement::query()
            ->where('owner_id', $user->id)
            ->where('is_active', true)
            ->where(fn ($q) => $q->whereDate('next_evaluation_date', '<=', $soon)->orWhereDate('valid_until', '<=', $soon))
            ->get();

        foreach ($records as $r) {
            if ($r->next_evaluation_date && $r->next_evaluation_date->lte($soon)) {
                $items[] = ['code' => $r->code, 'title' => $r->title, 'reason' => 'Uyum değerlendirmesi', 'due' => $r->next_evaluation_date, 'url' => route('legal-requirement.show', $r->id)];
            }
            if ($r->valid_until && $r->valid_until->lte($soon)) {
                $items[] = ['code' => $r->code, 'title' => $r->title, 'reason' => 'İzin / belge geçerliliği bitiyor', 'due' => $r->valid_until, 'url' => route('legal-requirement.show', $r->id)];
            }
        }

        return $items;
    }
}
