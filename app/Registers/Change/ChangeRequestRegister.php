<?php

namespace App\Registers\Change;

use App\Enums\Compliance\ManagementSystem;
use App\Models\Change\ChangeRequest;
use App\Models\User;
use App\Registers\Field;
use App\Registers\Register;
use App\Support\ModulePermission;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use RuntimeException;

/**
 * Planned changes (ISO 9001 6.3, 8.5.6; ISO 45001 8.1.3; ISO 14001 8.1):
 * request → impact analysis → approval → implementation → verification.
 * Anyone with the module may request; the change owner analyses, the
 * named approver decides.
 */
class ChangeRequestRegister extends Register
{
    public const TYPES = [
        ['id' => 'process', 'label' => 'Proses / yöntem'],
        ['id' => 'product', 'label' => 'Ürün / tasarım'],
        ['id' => 'equipment', 'label' => 'Makine / ekipman / tesis'],
        ['id' => 'material', 'label' => 'Malzeme / tedarikçi'],
        ['id' => 'document', 'label' => 'Doküman / yönetim sistemi'],
        ['id' => 'organization', 'label' => 'Organizasyon / kadro'],
        ['id' => 'legal', 'label' => 'Mevzuat / müşteri şartı'],
        ['id' => 'software', 'label' => 'Yazılım / bilgi sistemi'],
    ];

    public const PRIORITIES = [
        ['id' => 'low', 'label' => 'Düşük', 'color' => 'gray'],
        ['id' => 'normal', 'label' => 'Normal', 'color' => 'blue'],
        ['id' => 'urgent', 'label' => 'Acil', 'color' => 'red'],
    ];

    public const STATUSES = [
        ['id' => 'requested', 'label' => 'Talep edildi', 'color' => 'amber'],
        ['id' => 'analysis', 'label' => 'Etki analizi', 'color' => 'blue'],
        ['id' => 'awaiting_approval', 'label' => 'Onay bekliyor', 'color' => 'purple'],
        ['id' => 'approved', 'label' => 'Uygulanıyor', 'color' => 'blue'],
        ['id' => 'verifying', 'label' => 'Doğrulama bekliyor', 'color' => 'orange'],
        ['id' => 'closed', 'label' => 'Tamamlandı', 'color' => 'green'],
        ['id' => 'rejected', 'label' => 'Reddedildi', 'color' => 'red'],
        ['id' => 'cancelled', 'label' => 'İptal', 'color' => 'gray'],
    ];

    public const DECISIONS = [
        ['id' => 'pending', 'label' => 'Bekliyor', 'color' => 'gray'],
        ['id' => 'approved', 'label' => 'Onaylandı', 'color' => 'green'],
        ['id' => 'rejected', 'label' => 'Reddedildi', 'color' => 'red'],
    ];

    public function key(): string
    {
        return 'change-request';
    }

    public function model(): string
    {
        return ChangeRequest::class;
    }

    public function title(): string
    {
        return 'Değişiklik Yönetimi';
    }

    public function singular(): string
    {
        return 'Değişiklik Talebi';
    }

    public function subtitle(): string
    {
        return 'Talep, etki analizi, onay, uygulama ve doğrulama';
    }

    public function icon(): string
    {
        return 'code-branch';
    }

    public function help(): string
    {
        return '<p class="mb-2">Proses, ürün, ekipman, malzeme, organizasyon veya mevzuattaki planlı değişiklikler kontrollü yapılır (ISO 9001 6.3 ve 8.5.6, ISO 45001 8.1.3, ISO 14001 8.1).</p>'
            .'<ol class="list-decimal pl-5 space-y-1"><li><b>Talep</b>: Herkes gerekçe ve açıklamayla talep açar.</li>'
            .'<li><b>Etki analizi</b>: Değişiklik sorumlusu kaliteye, İSG\'ye ve çevreye etkisini, etkilenen dokümanları, kaynakları ve riskleri yazar; müşteri onayı veya eğitim gerekip gerekmediğini işaretler, onaylayacak kişiyi seçip onaya gönderir.</li>'
            .'<li><b>Onay</b>: Seçilen onaylayıcı ana sayfasında görür, gerekçesiyle onaylar veya reddeder.</li>'
            .'<li><b>Uygulama</b>: Uygulayıcı, değişiklik yapıldığında "Uygulandı" der.</li>'
            .'<li><b>Doğrulama</b>: Sorumlu, değişikliğin istenen sonucu verdiğini doğrular ve talebi kapatır. Sorun çıkarsa DÖF açılır.</li></ol>';
    }

    public function fields(): array
    {
        return [
            Field::text('title', 'Değişiklik')->required()->table()->wide()->section('Talep'),
            Field::select('change_type', 'Değişiklik türü', self::TYPES)->required()->table()->section('Talep'),
            Field::select('scope', 'Etkilenen sistem', ManagementSystem::class)->required()->default('quality')->section('Talep'),
            Field::department('department_id', 'Birim')->section('Talep'),
            Field::select('priority', 'Öncelik', self::PRIORITIES)->required()->default('normal')->table()->section('Talep'),
            Field::textarea('reason', 'Gerekçe')->required()->section('Talep'),
            Field::textarea('description', 'Değişikliğin açıklaması')->required()->section('Talep'),
            Field::user('requested_by_id', 'Talep eden')->readonly()->section('Talep'),

            Field::user('owner_id', 'Değişiklik sorumlusu')->manager()->table()->section('Etki analizi'),
            Field::textarea('impact_quality', 'Ürün / hizmet kalitesine etkisi')->manager()->section('Etki analizi'),
            Field::textarea('impact_ohs', 'İSG\'ye etkisi (yeni tehlikeler)')->manager()->section('Etki analizi'),
            Field::textarea('impact_environment', 'Çevreye etkisi')->manager()->section('Etki analizi'),
            Field::textarea('affected_documents', 'Etkilenen dokümanlar')->manager()->section('Etki analizi'),
            Field::textarea('resources', 'Gereken kaynaklar')->manager()->section('Etki analizi'),
            Field::textarea('risks', 'Riskler ve önlemler')->manager()->section('Etki analizi'),
            Field::boolean('customer_approval_required', 'Müşteri onayı gerekli')->manager()->section('Etki analizi'),
            Field::boolean('training_required', 'Eğitim gerekli')->manager()->section('Etki analizi'),
            Field::user('approver_id', 'Onaylayacak kişi')->manager()->section('Etki analizi'),
            Field::user('implementer_id', 'Uygulayıcı')->manager()->section('Etki analizi'),
            Field::date('planned_date', 'Planlanan uygulama tarihi')->manager()->table()->section('Etki analizi'),

            Field::select('decision', 'Karar', self::DECISIONS)->readonly()->section('Onay ve uygulama'),
            Field::textarea('decision_note', 'Karar notu')->readonly()->section('Onay ve uygulama'),
            Field::datetime('decided_at', 'Karar zamanı')->readonly()->section('Onay ve uygulama'),
            Field::date('implemented_at', 'Uygulandığı tarih')->readonly()->section('Onay ve uygulama'),
            Field::textarea('verification_note', 'Doğrulama')->readonly()->section('Onay ve uygulama'),
            Field::date('verified_at', 'Doğrulama tarihi')->readonly()->section('Onay ve uygulama'),
            Field::select('status', 'Durum', self::STATUSES)->readonly()->table()->section('Onay ve uygulama'),
        ];
    }

    public function scope(Builder $query, User $user): Builder
    {
        if ($this->canManage($user)) {
            return $query;
        }

        return $query->where(fn (Builder $q) => $q->where('requested_by_id', $user->id)
            ->orWhere('approver_id', $user->id)->orWhere('implementer_id', $user->id)->orWhere('owner_id', $user->id));
    }

    public function prepare(array $data, ?Model $record, User $user): array
    {
        if ($record === null) {
            $data['requested_by_id'] = $user->id;
            $data['status'] = 'requested';
        } elseif ($record->getAttribute('status') === 'requested' && ! empty($data['owner_id'])) {
            $data['status'] = 'analysis';
        }

        return $data;
    }

    public function extensions(): array
    {
        return ['ChangeWorkflow'];
    }

    public function meta(): array
    {
        return ['extensionsOnTop' => ['ChangeWorkflow']];
    }

    public function showData(Model $record, User $user): array
    {
        $allowed = [];
        foreach (array_keys($this->actions()) as $action) {
            if ($this->canRunAction($action, $record, $user)) {
                $allowed[] = $action;
            }
        }

        return ['allowedActions' => $allowed, 'statuses' => self::STATUSES];
    }

    public function actions(): array
    {
        return [
            'submit' => [],
            'decide' => ['decision' => ['required', 'in:approved,rejected'], 'decision_note' => ['required_if:decision,rejected', 'nullable', 'string', 'max:5000']],
            'implemented' => ['implemented_at' => ['required', 'date']],
            'verify' => ['verification_note' => ['required', 'string', 'max:5000']],
            'cancel' => [],
        ];
    }

    public function canRunAction(string $action, Model $record, User $user): bool
    {
        /** @var ChangeRequest $record */
        $manager = $this->canManage($user);

        return match ($action) {
            'submit' => $manager && in_array($record->status, ['requested', 'analysis'], true),
            // The named approver, or someone with full rights on the module
            'decide' => $record->status === 'awaiting_approval'
                && ($record->approver_id === $user->id || ModulePermission::allows($user, $this->module(), 'delete')),
            'implemented' => $record->status === 'approved' && ($manager || $record->implementer_id === $user->id),
            'verify' => $record->status === 'verifying' && ($manager || $record->owner_id === $user->id),
            'cancel' => $manager && ! in_array($record->status, ['closed', 'rejected', 'cancelled'], true),
            default => false,
        };
    }

    public function runAction(string $action, Model $record, array $data, User $user): string
    {
        /** @var ChangeRequest $record */
        switch ($action) {
            case 'submit':
                if (! $record->approver_id || ! $record->owner_id) {
                    throw new RuntimeException('Onaya göndermeden önce değişiklik sorumlusu ve onaylayacak kişi seçilmelidir.');
                }
                $record->update(['status' => 'awaiting_approval', 'decision' => 'pending']);

                return 'Değişiklik onaya gönderildi.';
            case 'decide':
                $approved = $data['decision'] === 'approved';
                $record->update([
                    'decision' => $data['decision'],
                    'decision_note' => $data['decision_note'] ?? null,
                    'decided_at' => now(),
                    'status' => $approved ? 'approved' : 'rejected',
                ]);

                return $approved ? 'Değişiklik onaylandı.' : 'Değişiklik reddedildi.';
            case 'implemented':
                $record->update(['implemented_at' => $data['implemented_at'], 'status' => 'verifying']);

                return 'Değişiklik uygulandı; doğrulama bekleniyor.';
            case 'verify':
                $record->update(['verification_note' => $data['verification_note'], 'verified_at' => today(), 'status' => 'closed']);

                return 'Değişiklik doğrulandı ve kapatıldı.';
            default:
                $record->update(['status' => 'cancelled']);

                return 'Değişiklik talebi iptal edildi.';
        }
    }

    public function capaSource(): array
    {
        return ['key' => 'change_request', 'name' => 'Değişiklik Talebi'];
    }

    public function myWork(User $user): array
    {
        $items = [];
        $add = function ($records, string $reason, string $dueField = 'planned_date') use (&$items) {
            foreach ($records as $c) {
                $items[] = ['code' => $c->code, 'title' => $c->title, 'reason' => $reason, 'due' => $c->getAttribute($dueField), 'url' => route('change-request.show', $c->id)];
            }
        };

        $add(ChangeRequest::where('approver_id', $user->id)->where('status', 'awaiting_approval')->get(), 'Değişiklik onayı');
        $add(ChangeRequest::where('implementer_id', $user->id)->where('status', 'approved')->get(), 'Değişikliği uygula');
        $add(ChangeRequest::where('owner_id', $user->id)->whereIn('status', ['analysis', 'verifying'])->get(), 'Değişiklik: etki analizi / doğrulama');
        if (ModulePermission::allows($user, $this->module(), 'delete')) {
            $add(ChangeRequest::where('status', 'requested')->whereNull('owner_id')->get(), 'Yeni değişiklik talebi, sorumlu atanmalı', 'created_at');
        }

        return $items;
    }
}
