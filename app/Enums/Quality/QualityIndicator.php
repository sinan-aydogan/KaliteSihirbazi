<?php

namespace App\Enums\Quality;

/**
 * What a quality objective measures: entered by hand, or computed by the
 * system for a period from the records it already holds.
 */
enum QualityIndicator: string
{
    case Manual = 'manual';
    case ComplaintCount = 'complaint_count';
    case ComplaintOnTimeResponseRate = 'complaint_on_time_response_rate';
    case NonconformityCount = 'nonconformity_count';
    case SupplierNonconformityCount = 'supplier_nonconformity_count';
    case AuditFindingCount = 'audit_finding_count';
    case CapaOnTimeClosureRate = 'capa_on_time_closure_rate';
    case CapaEffectivenessRate = 'capa_effectiveness_rate';
    case OverdueCapaCount = 'overdue_capa_count';
    case ProductConformityRate = 'product_conformity_rate';
    case CalibrationOnTimeRate = 'calibration_on_time_rate';
    case TrainingCompletionRate = 'training_completion_rate';
    case SupplierAverageScore = 'supplier_average_score';
    case KaizenSuggestionCount = 'kaizen_suggestion_count';

    public function label(): string
    {
        return match ($this) {
            self::Manual => 'Elle girilen değer',
            self::ComplaintCount => 'Müşteri şikâyeti sayısı',
            self::ComplaintOnTimeResponseRate => 'Şikâyetlere zamanında yanıt oranı',
            self::NonconformityCount => 'Uygunsuzluk sayısı',
            self::SupplierNonconformityCount => 'Tedarikçi kaynaklı uygunsuzluk sayısı',
            self::AuditFindingCount => 'Denetim bulgusu sayısı',
            self::CapaOnTimeClosureRate => 'DÖF\'lerin zamanında kapanma oranı',
            self::CapaEffectivenessRate => 'DÖF etkinlik oranı',
            self::OverdueCapaCount => 'Termini geçmiş açık DÖF sayısı',
            self::ProductConformityRate => 'Ürün uygunluk oranı (kalite ölçümleri)',
            self::CalibrationOnTimeRate => 'Kalibrasyonların zamanında yapılma oranı',
            self::TrainingCompletionRate => 'Planlı eğitimlerin tamamlanma oranı',
            self::SupplierAverageScore => 'Ortalama tedarikçi değerlendirme puanı',
            self::KaizenSuggestionCount => 'Kaizen önerisi sayısı',
        };
    }

    public function unit(): string
    {
        return match ($this) {
            self::Manual => '',
            self::ComplaintOnTimeResponseRate, self::CapaOnTimeClosureRate, self::CapaEffectivenessRate,
            self::ProductConformityRate, self::CalibrationOnTimeRate, self::TrainingCompletionRate => '%',
            self::SupplierAverageScore => 'puan',
            default => 'adet',
        };
    }

    /** "higher" when more is better, "lower" when less is better. */
    public function direction(): string
    {
        return match ($this) {
            self::ComplaintCount, self::NonconformityCount, self::SupplierNonconformityCount,
            self::AuditFindingCount, self::OverdueCapaCount => 'lower',
            default => 'higher',
        };
    }

    public function isAutomatic(): bool
    {
        return $this !== self::Manual;
    }

    /** @return list<array{id: string, label: string, unit: string, direction: string}> */
    public static function options(): array
    {
        return array_map(fn (self $i) => [
            'id' => $i->value, 'label' => $i->label(), 'unit' => $i->unit(), 'direction' => $i->direction(),
        ], self::cases());
    }
}
