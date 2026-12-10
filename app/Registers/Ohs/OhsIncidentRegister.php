<?php

namespace App\Registers\Ohs;

use App\Models\Ohs\OhsIncident;
use App\Models\User;
use App\Registers\Field;
use App\Registers\Register;
use App\Support\ModulePermission;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Work accidents, near misses and dangerous situations (ISO 45001 10.2,
 * 6331 md. 14). Every employee can report; investigation fields are for
 * users who may update the register.
 */
class OhsIncidentRegister extends Register
{
    public const TYPES = [
        ['id' => 'accident', 'label' => 'İş kazası', 'color' => 'red'],
        ['id' => 'near_miss', 'label' => 'Ramak kala', 'color' => 'amber'],
        ['id' => 'dangerous_situation', 'label' => 'Tehlikeli durum / davranış', 'color' => 'orange'],
        ['id' => 'occupational_disease', 'label' => 'Meslek hastalığı şüphesi', 'color' => 'purple'],
        ['id' => 'environmental', 'label' => 'Çevre olayı (döküntü, sızıntı)', 'color' => 'green'],
    ];

    public const SEVERITIES = [
        ['id' => 'none', 'label' => 'Yaralanma yok', 'color' => 'gray'],
        ['id' => 'first_aid', 'label' => 'İlk yardım', 'color' => 'blue'],
        ['id' => 'medical', 'label' => 'Tıbbi müdahale', 'color' => 'amber'],
        ['id' => 'lost_time', 'label' => 'İş günü kayıplı', 'color' => 'orange'],
        ['id' => 'fatal', 'label' => 'Ölümlü', 'color' => 'red'],
    ];

    public const STATUSES = [
        ['id' => 'reported', 'label' => 'Bildirildi', 'color' => 'amber'],
        ['id' => 'investigating', 'label' => 'İnceleniyor', 'color' => 'blue'],
        ['id' => 'closed', 'label' => 'Kapatıldı', 'color' => 'green'],
    ];

    public function key(): string
    {
        return 'ohs-incident';
    }

    public function model(): string
    {
        return OhsIncident::class;
    }

    public function title(): string
    {
        return 'Kaza ve Ramak Kala Bildirimleri';
    }

    public function singular(): string
    {
        return 'İSG Olayı';
    }

    public function subtitle(): string
    {
        return 'İş kazası, ramak kala, tehlikeli durum ve çevre olayı bildirimi ve incelemesi';
    }

    public function icon(): string
    {
        return 'triangle-exclamation';
    }

    public function help(): string
    {
        return '<p class="mb-2">Her çalışan gördüğü kazayı, ramak kala olayı veya tehlikeli durumu buradan bildirebilir. Çalışanlar yalnızca kendi bildirimlerini görür.</p>'
            .'<ul class="list-disc pl-5 space-y-1"><li>İSG sorumlusu olaya bir <b>inceleyici</b> atar; inceleyicinin ana sayfasına iş olarak düşer.</li>'
            .'<li><b>İş kazaları</b> kazadan sonraki 3 iş günü içinde SGK\'ya bildirilmelidir (6331 md. 14). Bildirim tarihi girilmeyen kazalar İSG yetkililerinin ana sayfasında termin ile görünür.</li>'
            .'<li>Kök neden bulunduktan sonra kayıt sayfasından <b>DÖF</b> açılır; çıkarılan dersler kayda yazılır.</li></ul>';
    }

    public function fields(): array
    {
        return [
            Field::select('type', 'Olay türü', self::TYPES)->required()->table()->default('near_miss')->section('Olay'),
            Field::text('title', 'Kısa tanım')->required()->table()->wide()->section('Olay'),
            Field::datetime('occurred_at', 'Olay zamanı')->required()->table()->section('Olay'),
            Field::text('location', 'Yer')->section('Olay'),
            Field::department('department_id', 'Birim')->section('Olay'),
            Field::employee('employee_id', 'Etkilenen çalışan')->section('Olay'),
            Field::textarea('description', 'Ne oldu?')->required()->section('Olay'),
            Field::textarea('immediate_action', 'Yapılan ilk müdahale')->section('Olay'),
            Field::user('reported_by_id', 'Bildiren')->readonly()->section('Olay'),

            Field::select('severity', 'Sonuç / ağırlık', self::SEVERITIES)->manager()->table()->section('İnceleme'),
            Field::text('body_part', 'Yaralanan vücut bölgesi')->manager()->section('İnceleme'),
            Field::number('lost_days', 'Kayıp iş günü')->between(0, 9999)->manager()->section('İnceleme'),
            Field::date('sgk_notified_at', 'SGK bildirim tarihi')->manager()->section('İnceleme'),
            Field::user('investigator_id', 'İnceleyen')->manager()->table()->section('İnceleme'),
            Field::date('investigation_due', 'İnceleme termini')->manager()->section('İnceleme'),
            Field::textarea('root_cause', 'Kök neden')->manager()->section('İnceleme'),
            Field::textarea('lessons_learned', 'Çıkarılan dersler')->manager()->section('İnceleme'),
            Field::select('status', 'Durum', self::STATUSES)->required()->manager()->table()->default('reported')->section('İnceleme'),
            Field::date('closed_at', 'Kapanış tarihi')->manager()->section('İnceleme'),
        ];
    }

    public function scope(Builder $query, User $user): Builder
    {
        if ($this->canManage($user)) {
            return $query;
        }
        $employeeId = $this->employeeIdOf($user);

        return $query->where(fn (Builder $q) => $q->where('reported_by_id', $user->id)
            ->when($employeeId, fn (Builder $q) => $q->orWhere('employee_id', $employeeId)));
    }

    public function prepare(array $data, ?Model $record, User $user): array
    {
        if ($record === null) {
            $data['reported_by_id'] = $user->id;
            $data['status'] ??= 'reported';
        }
        if (($data['status'] ?? null) === 'reported' && ! empty($data['investigator_id'])) {
            $data['status'] = 'investigating';
        }
        if (($data['status'] ?? null) === 'closed' && empty($data['closed_at'])) {
            $data['closed_at'] = today()->toDateString();
        }

        return $data;
    }

    public function capaSource(): array
    {
        return ['key' => 'ohs_incident', 'name' => 'İSG Olayı (kaza / ramak kala)'];
    }

    /** Third working day after the accident: the SGK notification deadline */
    public static function sgkDeadline(Carbon $occurredAt): Carbon
    {
        $day = $occurredAt->copy()->startOfDay();
        for ($added = 0; $added < 3;) {
            $day->addDay();
            if (! $day->isWeekend()) {
                $added++;
            }
        }

        return $day;
    }

    public function myWork(User $user): array
    {
        $items = [];
        foreach (OhsIncident::where('investigator_id', $user->id)->where('status', '!=', 'closed')->get() as $i) {
            $items[] = ['code' => $i->code, 'title' => $i->title, 'reason' => 'Olay incelemesi', 'due' => $i->investigation_due, 'url' => route('ohs-incident.show', $i->id)];
        }

        // OHS officers (full rights on the register): new reports and SGK deadlines
        if (ModulePermission::allows($user, $this->module(), 'delete')) {
            foreach (OhsIncident::whereNull('investigator_id')->where('status', 'reported')->get() as $i) {
                $items[] = ['code' => $i->code, 'title' => $i->title, 'reason' => 'Yeni bildirim, inceleyici atanmalı', 'due' => $i->occurred_at, 'url' => route('ohs-incident.show', $i->id)];
            }
            foreach (OhsIncident::where('type', 'accident')->whereNull('sgk_notified_at')->get() as $i) {
                $items[] = ['code' => $i->code, 'title' => $i->title, 'reason' => 'SGK iş kazası bildirimi', 'due' => self::sgkDeadline($i->occurred_at), 'url' => route('ohs-incident.show', $i->id)];
            }
        }

        return $items;
    }
}
