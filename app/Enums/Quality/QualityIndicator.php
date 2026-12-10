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
    case CustomerSatisfactionScore = 'customer_satisfaction_score';
    case NetPromoterScore = 'net_promoter_score';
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

    // Occupational health and safety
    case WorkAccidentCount = 'work_accident_count';
    case NearMissCount = 'near_miss_count';
    case LostWorkDays = 'lost_work_days';
    case HighOhsRiskCount = 'high_ohs_risk_count';

    // Environment and compliance
    case WasteQuantity = 'waste_quantity';
    case HazardousWasteQuantity = 'hazardous_waste_quantity';
    case RecycledWasteRate = 'recycled_waste_rate';
    case ElectricityConsumption = 'electricity_consumption';
    case NaturalGasConsumption = 'natural_gas_consumption';
    case WaterConsumption = 'water_consumption';
    case LegalComplianceRate = 'legal_compliance_rate';

    public function label(): string
    {
        return match ($this) {
            self::Manual => 'Elle girilen değer',
            self::ComplaintCount => 'Müşteri şikâyeti sayısı',
            self::ComplaintOnTimeResponseRate => 'Şikâyetlere zamanında yanıt oranı',
            self::CustomerSatisfactionScore => 'Müşteri memnuniyeti ortalaması (1-5)',
            self::NetPromoterScore => 'Net tavsiye skoru (NPS)',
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
            self::WorkAccidentCount => 'İSG: iş kazası sayısı',
            self::NearMissCount => 'İSG: ramak kala bildirimi sayısı',
            self::LostWorkDays => 'İSG: kayıp iş günü',
            self::HighOhsRiskCount => 'İSG: açık yüksek / kabul edilemez risk sayısı',
            self::WasteQuantity => 'Çevre: atık miktarı',
            self::HazardousWasteQuantity => 'Çevre: tehlikeli atık miktarı',
            self::RecycledWasteRate => 'Çevre: geri kazanılan atık oranı',
            self::ElectricityConsumption => 'Çevre: elektrik tüketimi',
            self::NaturalGasConsumption => 'Çevre: doğal gaz tüketimi',
            self::WaterConsumption => 'Çevre: su tüketimi',
            self::LegalComplianceRate => 'Yasal şartlara uyum oranı',
        };
    }

    public function unit(): string
    {
        return match ($this) {
            self::Manual => '',
            self::ComplaintOnTimeResponseRate, self::CapaOnTimeClosureRate, self::CapaEffectivenessRate,
            self::ProductConformityRate, self::CalibrationOnTimeRate, self::TrainingCompletionRate => '%',
            self::SupplierAverageScore, self::CustomerSatisfactionScore, self::NetPromoterScore => 'puan',
            self::RecycledWasteRate, self::LegalComplianceRate => '%',
            self::LostWorkDays => 'gün',
            self::WasteQuantity, self::HazardousWasteQuantity => 'kg',
            self::ElectricityConsumption => 'kWh',
            self::NaturalGasConsumption => 'Sm³',
            self::WaterConsumption => 'm³',
            default => 'adet',
        };
    }

    /** "higher" when more is better, "lower" when less is better. */
    public function direction(): string
    {
        return match ($this) {
            self::ComplaintCount, self::NonconformityCount, self::SupplierNonconformityCount,
            self::AuditFindingCount, self::OverdueCapaCount,
            self::WorkAccidentCount, self::LostWorkDays, self::HighOhsRiskCount, self::WasteQuantity, self::HazardousWasteQuantity,
            self::ElectricityConsumption, self::NaturalGasConsumption, self::WaterConsumption => 'lower',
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
