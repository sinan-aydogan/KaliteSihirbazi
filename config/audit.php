<?php

use App\Models;
use Spatie\Permission\Models\Role;

/*
 * General audit trail (see App\Models\Concerns\Auditable).
 *
 * `models` lists every audited record type:
 *   alias  – short name used in URLs (audit-trail/{alias}/{id})
 *   label  – shown in the history ("Uygunsuzluk", "DÖF Aksiyonu")
 *   module – permission module whose ".view" lets a user read the history
 *   parent – (child records) relation path to the record whose history the
 *            change belongs to, e.g. a CAPA action appears in its CAPA's history
 *
 * A model gets audited by using the Auditable trait AND being listed here.
 */
return [
    // Never stored: noise or secrets
    'exclude' => [
        'created_at', 'updated_at', 'deleted_at', 'password', 'remember_token',
        'two_factor_secret', 'two_factor_recovery_codes', 'two_factor_confirmed_at',
    ],

    'models' => [
        // CAPA system
        Models\Problem::class => ['alias' => 'problem', 'label' => 'Uygunsuzluk', 'module' => 'problem'],
        Models\Capa::class => ['alias' => 'capa', 'label' => 'DÖF', 'module' => 'capa'],
        Models\CapaAction::class => ['alias' => 'capa-action', 'label' => 'DÖF Aksiyonu', 'module' => 'capa', 'parent' => 'capa'],
        Models\CapaVerification::class => ['alias' => 'capa-verification', 'label' => 'DÖF Etkinlik Doğrulaması', 'module' => 'capa', 'parent' => 'capa'],

        // Risk
        Models\Risk::class => ['alias' => 'risk', 'label' => 'Risk', 'module' => 'risk'],
        Models\RiskControl::class => ['alias' => 'risk-control', 'label' => 'Risk Kontrolü', 'module' => 'risk', 'parent' => 'risk'],
        Models\RiskReview::class => ['alias' => 'risk-review', 'label' => 'Risk Gözden Geçirmesi', 'module' => 'risk', 'parent' => 'risk'],

        // Audits and certification
        Models\Audit::class => ['alias' => 'audit', 'label' => 'Denetim', 'module' => 'audit'],
        Models\AuditChecklistAnswer::class => ['alias' => 'audit-answer', 'label' => 'Denetim Sorusu Cevabı', 'module' => 'audit', 'parent' => 'checklist.audit'],
        Models\Certificate::class => ['alias' => 'certificate', 'label' => 'Sertifika', 'module' => 'certificate'],

        // Customers and suppliers
        Models\CustomerComplaint::class => ['alias' => 'customer-complaint', 'label' => 'Müşteri Şikayeti', 'module' => 'customer-complaint'],
        Models\Customer::class => ['alias' => 'customer', 'label' => 'Müşteri', 'module' => 'customer'],
        Models\Supplier::class => ['alias' => 'supplier', 'label' => 'Tedarikçi', 'module' => 'supplier'],
        Models\SupplierEvaluation::class => ['alias' => 'supplier-evaluation', 'label' => 'Tedarikçi Değerlendirmesi', 'module' => 'supplier', 'parent' => 'supplier'],
        Models\QualityObjective::class => ['alias' => 'quality-objective', 'label' => 'Kalite Hedefi', 'module' => 'quality-objective'],
        Models\QualityObjectiveMeasurement::class => ['alias' => 'quality-objective-measurement', 'label' => 'Hedef Ölçümü', 'module' => 'quality-objective', 'parent' => 'objective'],
        Models\ManagementReview::class => ['alias' => 'management-review', 'label' => 'Yönetimin Gözden Geçirmesi', 'module' => 'management-review'],
        Models\ManagementReviewDecision::class => ['alias' => 'management-review-decision', 'label' => 'YGG Kararı', 'module' => 'management-review', 'parent' => 'review'],
        Models\SupplierEvaluationCriterion::class => ['alias' => 'supplier-criterion', 'label' => 'Tedarikçi Değerlendirme Kriteri', 'module' => 'supplier-evaluation'],

        // Documents
        Models\Document\Document::class => ['alias' => 'document', 'label' => 'Doküman', 'module' => 'document'],
        Models\Document\DocumentVersion::class => ['alias' => 'document-version', 'label' => 'Doküman Revizyonu', 'module' => 'document', 'parent' => 'document'],
        Models\Document\DocumentCriteriaSet::class => ['alias' => 'document-criteria-set', 'label' => 'Doküman Kalite Kriter Seti', 'module' => 'document-criteria'],
        Models\Document\DocumentApprovalRule::class => ['alias' => 'document-approval-rule', 'label' => 'Doküman Otomatik Onay Kuralı', 'module' => 'document-approval-rule'],

        // Measurement devices and calibration
        Models\MeasurementDevice\MeasurementDevice::class => ['alias' => 'measurement-device', 'label' => 'Ölçüm Cihazı', 'module' => 'measurement-device'],
        Models\MeasurementDevice\Calibration\MeasurementDeviceCalibrationTask::class => ['alias' => 'calibration-task', 'label' => 'Kalibrasyon Emri', 'module' => 'measurement-device', 'parent' => 'device'],
        Models\MeasurementDevice\Action\MeasurementDeviceAction::class => ['alias' => 'measurement-device-action', 'label' => 'Cihaz Aksiyonu', 'module' => 'measurement-device', 'parent' => 'device'],

        // Production quality
        Models\QualityForm\QualityForm::class => ['alias' => 'quality-form', 'label' => 'Kalite Formu', 'module' => 'quality-form'],
        Models\QualityForm\QualityFormVersion::class => ['alias' => 'quality-form-version', 'label' => 'Form Sürümü', 'module' => 'quality-form', 'parent' => 'form'],
        Models\QualityForm\QualityPoint::class => ['alias' => 'quality-point', 'label' => 'Kalite Noktası', 'module' => 'quality-point'],
        Models\QualityForm\QualityMeasurement::class => ['alias' => 'quality-measurement', 'label' => 'Ölçüm Kaydı', 'module' => 'quality-measurement'],

        Models\Traceability\ProductionLotInput::class => ['alias' => 'production-lot-input', 'label' => 'Lot Girdisi', 'module' => 'production-lot', 'parent' => 'lot'],
        Models\Traceability\ProductionLotShipment::class => ['alias' => 'production-lot-shipment', 'label' => 'Lot Sevkiyatı', 'module' => 'production-lot', 'parent' => 'lot'],

        // Organisation and people
        Models\Department::class => ['alias' => 'department', 'label' => 'Departman', 'module' => 'department'],
        Models\Machine::class => ['alias' => 'machine', 'label' => 'Makine', 'module' => 'machine'],
        Models\HumanResources\Employee\Employee::class => ['alias' => 'employee', 'label' => 'Çalışan', 'module' => 'employee'],
        Models\HumanResources\JobDescription\JobDescription::class => ['alias' => 'job-description', 'label' => 'Görev Tanımı', 'module' => 'job-description'],
        Models\HumanResources\Education\Education::class => ['alias' => 'education', 'label' => 'Eğitim', 'module' => 'education'],
        Models\HumanResources\Education\EducationQuiz::class => ['alias' => 'education-quiz', 'label' => 'Eğitim Sınavı', 'module' => 'education', 'parent' => 'education'],
        Models\HumanResources\Education\EducationPlan::class => ['alias' => 'education-plan', 'label' => 'Eğitim Planı', 'module' => 'education-plan'],
        Models\HumanResources\JobPosting\JobPosting::class => ['alias' => 'job-posting', 'label' => 'İş İlanı', 'module' => 'job-posting'],
        Models\HumanResources\JobApplication\JobApplication::class => ['alias' => 'job-application', 'label' => 'İş Başvurusu', 'module' => 'job-application'],
        Models\HumanResources\JobApplication\Interview::class => ['alias' => 'job-application-interview', 'label' => 'Görüşme', 'module' => 'job-application', 'parent' => 'application'],
        Models\EquipmentOperatorAuthorization::class => ['alias' => 'operator-authorization', 'label' => 'Ekipman Operatör Yetkisi', 'module' => 'employee'],
        Models\User::class => ['alias' => 'user', 'label' => 'Kullanıcı', 'module' => 'user'],

        // Continuous improvement
        Models\ContinuousImprovement\KaizenSuggestion::class => ['alias' => 'kaizen-suggestion', 'label' => 'Kaizen Önerisi', 'module' => 'kaizen-suggestion'],
        Models\ContinuousImprovement\FiveSAudit::class => ['alias' => 'five-s-audit', 'label' => '5S Denetimi', 'module' => 'five-s-audit'],
        Models\ContinuousImprovement\FiveSAuditFinding::class => ['alias' => 'five-s-finding', 'label' => '5S Bulgusu', 'module' => 'five-s-audit', 'parent' => 'audit'],
        Models\ContinuousImprovement\GembaWalk::class => ['alias' => 'gemba-walk', 'label' => 'Gemba Yürüyüşü', 'module' => 'gemba-walk'],
        Models\ContinuousImprovement\GembaWalkFinding::class => ['alias' => 'gemba-finding', 'label' => 'Gemba Bulgusu', 'module' => 'gemba-walk', 'parent' => 'walk'],

        // Access control (recorded by the role screens, not by the trait)
        Role::class => ['alias' => 'role', 'label' => 'Rol', 'module' => 'role'],

        // AI agent management (Sistem Yöneticisi only, see Gate::before)
        Models\AiProvider::class => ['alias' => 'ai-provider', 'label' => 'AI Servisi', 'module' => 'ai-provider'],
        Models\AiAgent::class => ['alias' => 'ai-agent', 'label' => 'AI Ajanı', 'module' => 'ai-agent'],
        Models\AiLimit::class => ['alias' => 'ai-limit', 'label' => 'AI Limiti', 'module' => 'ai-agent'],
    ],
];
