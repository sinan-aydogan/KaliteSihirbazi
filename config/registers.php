<?php

use App\Registers\Change\ChangeRequestRegister;
use App\Registers\Compliance\LegalRequirementRegister;
use App\Registers\Context\ContextIssueRegister;
use App\Registers\Context\InterestedPartyRegister;
use App\Registers\Customer\CustomerSurveyRegister;
use App\Registers\Environment\EnvironmentalAspectRegister;
use App\Registers\Environment\ResourceConsumptionRegister;
use App\Registers\Environment\WasteRecordRegister;
use App\Registers\Fmea\FmeaItemRegister;
use App\Registers\Fmea\FmeaRegister;
use App\Registers\Knowledge\KnowledgeArticleRegister;
use App\Registers\Maintenance\MaintenancePlanRegister;
use App\Registers\Maintenance\MaintenanceRecordRegister;
use App\Registers\Maintenance\SparePartRegister;
use App\Registers\Msa\MsaStudyRegister;
use App\Registers\Ohs\EmergencyDrillRegister;
use App\Registers\Ohs\HealthExaminationRegister;
use App\Registers\Ohs\OhsIncidentRegister;
use App\Registers\Ohs\OhsRiskAssessmentRegister;
use App\Registers\Ohs\PpeAssignmentRegister;
use App\Registers\Process\ProcessRegister;
use App\Registers\Traceability\ProductionLotRegister;

/*
 * Registers: modules made of one record type, described by a class in
 * App\Registers and served by RegisterController. Each needs its model and
 * migration, a permission module (config/permission_modules.php), a menu
 * link (resources/js/Sources/mainMenu.js) and, for roles, an entry in
 * config/role_templates.php.
 */
return [
    LegalRequirementRegister::class,

    // Occupational health and safety (ISO 45001)
    OhsIncidentRegister::class,
    OhsRiskAssessmentRegister::class,
    PpeAssignmentRegister::class,
    HealthExaminationRegister::class,
    EmergencyDrillRegister::class,

    // Environment (ISO 14001)
    EnvironmentalAspectRegister::class,
    WasteRecordRegister::class,
    ResourceConsumptionRegister::class,

    // Organizational knowledge (ISO 9001 7.1.6)
    KnowledgeArticleRegister::class,

    // Change management (ISO 9001 6.3, 8.5.6)
    ChangeRequestRegister::class,

    // Context of the organization (4.1–4.2)
    ContextIssueRegister::class,
    InterestedPartyRegister::class,

    // Processes (4.4)
    ProcessRegister::class,

    // Machine maintenance (7.1.3)
    MaintenancePlanRegister::class,
    MaintenanceRecordRegister::class,
    SparePartRegister::class,

    // FMEA (6.1, IATF 16949)
    FmeaRegister::class,
    FmeaItemRegister::class,

    // Customer satisfaction (9.1.2)
    CustomerSurveyRegister::class,

    // Measurement system analysis (IATF 16949 7.1.5.1.1)
    MsaStudyRegister::class,

    // Lot traceability (8.5.2)
    ProductionLotRegister::class,
];
