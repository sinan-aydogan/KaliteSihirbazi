<?php

namespace App\Registers\Fmea;

use App\Models\Fmea\Fmea;
use App\Models\Fmea\FmeaItem;
use App\Models\User;
use App\Registers\Field;
use App\Registers\Register;
use Illuminate\Database\Eloquent\Model;

/** Failure mode rows of an FMEA: S/O/D, RPN, action priority and actions. */
class FmeaItemRegister extends Register
{
    public const PRIORITIES = [
        ['id' => 'H', 'label' => 'Yüksek', 'color' => 'red'],
        ['id' => 'M', 'label' => 'Orta', 'color' => 'amber'],
        ['id' => 'L', 'label' => 'Düşük', 'color' => 'green'],
    ];

    public function key(): string
    {
        return 'fmea-item';
    }

    public function module(): string
    {
        return 'fmea';
    }

    public function model(): string
    {
        return FmeaItem::class;
    }

    public function title(): string
    {
        return 'FMEA Satırları';
    }

    public function singular(): string
    {
        return 'FMEA Satırı';
    }

    public function subtitle(): string
    {
        return 'Tüm FMEA çalışmalarındaki hata türleri ve aksiyonlar';
    }

    public function icon(): string
    {
        return 'list-check';
    }

    public function titleField(): string
    {
        return 'failure_mode';
    }

    public function fields(): array
    {
        $score = fn (string $key, string $label) => Field::number($key, $label)->required()->between(1, 10);
        $after = fn (string $key, string $label) => Field::number($key, $label)->between(1, 10)->section('Aksiyon sonrası');

        return [
            Field::model('fmea_id', 'FMEA çalışması', Fmea::class, 'title')->required()->table()->section('Hata türü'),
            Field::text('step', 'Proses adımı / eleman')->required()->table()->section('Hata türü'),
            Field::textarea('function', 'Fonksiyon / gereklilik')->section('Hata türü'),
            Field::text('failure_mode', 'Hata türü')->required()->table()->section('Hata türü'),
            Field::textarea('effect', 'Hatanın etkisi')->required()->section('Hata türü'),
            $score('severity', 'Şiddet (S)')->table()->section('Hata türü'),
            Field::boolean('special_characteristic', 'Özel karakteristik')->section('Hata türü'),
            Field::textarea('cause', 'Hatanın nedeni')->required()->section('Neden ve kontroller'),
            Field::textarea('prevention_controls', 'Mevcut önleme kontrolleri')->section('Neden ve kontroller'),
            $score('occurrence', 'Oluşma (O)')->table()->section('Neden ve kontroller'),
            Field::textarea('detection_controls', 'Mevcut tespit kontrolleri')->section('Neden ve kontroller'),
            $score('detection', 'Tespit (D)')->table()->section('Neden ve kontroller'),
            Field::number('rpn', 'RPN')->readonly()->table()->section('Neden ve kontroller'),
            Field::select('action_priority', 'Eylem önceliği (AP)', self::PRIORITIES)->readonly()->table()->section('Neden ve kontroller'),

            Field::textarea('recommended_action', 'Önerilen aksiyon')->section('Aksiyon'),
            Field::user('responsible_id', 'Sorumlu')->table()->section('Aksiyon'),
            Field::date('target_date', 'Hedef tarih')->section('Aksiyon'),
            Field::textarea('action_taken', 'Alınan aksiyon')->section('Aksiyon'),
            Field::date('completed_at', 'Tamamlanma tarihi')->section('Aksiyon'),
            $after('new_severity', 'Yeni S'),
            $after('new_occurrence', 'Yeni O'),
            $after('new_detection', 'Yeni D'),
            Field::number('new_rpn', 'Yeni RPN')->readonly()->section('Aksiyon sonrası'),
            Field::select('new_action_priority', 'Yeni AP', self::PRIORITIES)->readonly()->section('Aksiyon sonrası'),
        ];
    }

    public function prepare(array $data, ?Model $record, User $user): array
    {
        [$s, $o, $d] = [(int) $data['severity'], (int) $data['occurrence'], (int) $data['detection']];
        $data['rpn'] = $s * $o * $d;
        $data['action_priority'] = FmeaItem::actionPriority($s, $o, $d);

        if (! empty($data['new_severity']) && ! empty($data['new_occurrence']) && ! empty($data['new_detection'])) {
            [$s, $o, $d] = [(int) $data['new_severity'], (int) $data['new_occurrence'], (int) $data['new_detection']];
            $data['new_rpn'] = $s * $o * $d;
            $data['new_action_priority'] = FmeaItem::actionPriority($s, $o, $d);
        } else {
            $data['new_rpn'] = $data['new_action_priority'] = null;
        }

        return $data;
    }

    public function capaSource(): array
    {
        return ['key' => 'fmea', 'name' => 'FMEA'];
    }

    public function capaTitle(Model $record): string
    {
        return 'FMEA: '.$record->getAttribute('failure_mode');
    }

    public function myWork(User $user): array
    {
        $items = [];
        $rows = FmeaItem::where('responsible_id', $user->id)->whereNotNull('recommended_action')->whereNull('completed_at')->orderBy('target_date')->get();
        foreach ($rows as $r) {
            $items[] = ['code' => $r->code, 'title' => $r->step.': '.$r->failure_mode, 'reason' => 'FMEA aksiyonu (AP '.$r->action_priority.')', 'due' => $r->target_date, 'url' => route('fmea-item.show', $r->id)];
        }

        return $items;
    }
}
