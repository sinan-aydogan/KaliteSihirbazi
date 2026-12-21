<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AiAgentComparisonController;
use App\Http\Controllers\AiAgentContextController;
use App\Http\Controllers\AiAgentController;
use App\Http\Controllers\AiAgentDocumentController;
use App\Http\Controllers\AiAgentDraftController;
use App\Http\Controllers\AiAgentEvaluationController;
use App\Http\Controllers\AiAgentPlaygroundController;
use App\Http\Controllers\AiAgentSuggestionController;
use App\Http\Controllers\AiAgentVersionController;
use App\Http\Controllers\AiAuditController;
use App\Http\Controllers\AiLimitController;
use App\Http\Controllers\AiProviderController;
use App\Http\Controllers\AiUsageController;
use App\Http\Controllers\ApiTokenController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\AuditChecklistAnswerController;
use App\Http\Controllers\AuditChecklistController;
use App\Http\Controllers\AuditChecklistPrintController;
use App\Http\Controllers\AuditChecklistQuestionController;
use App\Http\Controllers\AuditChecklistTemplateController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\AuditFirmAuditorController;
use App\Http\Controllers\AuditFirmController;
use App\Http\Controllers\AuditScopeController;
use App\Http\Controllers\AuditSettingController;
use App\Http\Controllers\AuditTypeController;
use App\Http\Controllers\AuditWorkflowController;
use App\Http\Controllers\Auth\ChangeTemporaryPasswordController;
use App\Http\Controllers\BusinessManagement\Vehicle\VehicleSettingController;
use App\Http\Controllers\BusinessManagement\Vehicle\VehicleStatusController;
use App\Http\Controllers\BusinessManagement\Vehicle\VehicleTypeController;
use App\Http\Controllers\CalibrationTechnicianController;
use App\Http\Controllers\CapaActionController;
use App\Http\Controllers\CapaController;
use App\Http\Controllers\CapaRootCauseController;
use App\Http\Controllers\CapaSignatureSettingController;
use App\Http\Controllers\CapaSourceTypeController;
use App\Http\Controllers\CapaWorkflowController;
use App\Http\Controllers\CompanyAccreditationController;
use App\Http\Controllers\ComplaintSourceTypeController;
use App\Http\Controllers\ComplaintSubjectController;
use App\Http\Controllers\ContinuousImprovement\ContinuousImprovementController;
use App\Http\Controllers\ContinuousImprovement\FiveSAuditController;
use App\Http\Controllers\ContinuousImprovement\FiveSAuditFindingController;
use App\Http\Controllers\ContinuousImprovement\GembaWalkController;
use App\Http\Controllers\ContinuousImprovement\GembaWalkFindingController;
use App\Http\Controllers\ContinuousImprovement\KaizenCategoryController;
use App\Http\Controllers\ContinuousImprovement\KaizenSuggestionController;
use App\Http\Controllers\ContinuousImprovement\KaizenWorkflowController;
use App\Http\Controllers\CustomerComplaintAnalyticsController;
use App\Http\Controllers\CustomerComplaintController;
use App\Http\Controllers\CustomerComplaintSettingController;
use App\Http\Controllers\CustomerComplaintWorkflowController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\DeviceTypeController;
use App\Http\Controllers\DistributorController;
use App\Http\Controllers\Document\DistributionPointController;
use App\Http\Controllers\Document\DocumentAccessController;
use App\Http\Controllers\Document\DocumentActionController;
use App\Http\Controllers\Document\DocumentFileController;
use App\Http\Controllers\Document\DocumentPrintController;
use App\Http\Controllers\Document\DocumentController;
use App\Http\Controllers\Document\DocumentRetentionController;
use App\Http\Controllers\Document\DocumentRevisionRequestController;
use App\Http\Controllers\Document\DocumentSettingController;
use App\Http\Controllers\Document\DocumentAiController;
use App\Http\Controllers\Document\DocumentApprovalRuleController;
use App\Http\Controllers\Document\DocumentAssistantController;
use App\Http\Controllers\Document\DocumentCriteriaController;
use App\Http\Controllers\Document\DocumentTagSettingController;
use App\Http\Controllers\Document\DocumentTypeAuthorityController;
use App\Http\Controllers\Document\DocumentTypeController;
use App\Http\Controllers\Document\DocumentVersionController;
use App\Http\Controllers\Document\DocumentVersionWorkflowController;
use App\Http\Controllers\EquipmentAreaController;
use App\Http\Controllers\EquipmentOperatorAuthorizationController;
use App\Http\Controllers\HumanResources\Education\EducationController;
use App\Http\Controllers\HumanResources\Education\EducationInstructorController;
use App\Http\Controllers\HumanResources\Education\EducationPlanController;
use App\Http\Controllers\HumanResources\Education\EducationQuizController;
use App\Http\Controllers\HumanResources\Education\EducationSettingController;
use App\Http\Controllers\HumanResources\Education\EducationTypeController;
use App\Http\Controllers\HumanResources\Employee\DebtController;
use App\Http\Controllers\HumanResources\Employee\EmployeeAccountController;
use App\Http\Controllers\HumanResources\Employee\EmployeeController;
use App\Http\Controllers\HumanResources\Employee\EmploymentInfo;
use App\Http\Controllers\HumanResources\Employee\JobAssignmentController;
use App\Http\Controllers\HumanResources\Employee\PersonalInfo;
use App\Http\Controllers\HumanResources\Employee\TimeOffController;
use App\Http\Controllers\HumanResources\JobApplication\InterviewInvitationMethodController;
use App\Http\Controllers\HumanResources\JobApplication\InterviewOutcomeReasonController;
use App\Http\Controllers\HumanResources\JobApplication\InterviewTypeController;
use App\Http\Controllers\HumanResources\JobApplication\JobApplicationAiAnalysisController;
use App\Http\Controllers\HumanResources\JobApplication\JobApplicationController;
use App\Http\Controllers\HumanResources\JobApplication\JobApplicationInterviewController;
use App\Http\Controllers\HumanResources\JobApplication\JobApplicationSettingController;
use App\Http\Controllers\HumanResources\JobApplication\JobApplicationSourceController;
use App\Http\Controllers\HumanResources\JobDescription\JobDescriptionAssignmentController;
use App\Http\Controllers\HumanResources\JobDescription\JobDescriptionController;
use App\Http\Controllers\HumanResources\JobPosting\JobPostingController;
use App\Http\Controllers\InternalAuditorController;
use App\Http\Controllers\LocalModelController;
use App\Http\Controllers\LocalServiceController;
use App\Http\Controllers\MachineController;
use App\Http\Controllers\MachineTypeController;
use App\Http\Controllers\ManagementReviewController;
use App\Http\Controllers\MeasurementDevice\Action\DeviceActionController;
use App\Http\Controllers\MeasurementDevice\Action\MeasurementDeviceActionController;
use App\Http\Controllers\MeasurementDevice\Action\MeasurementDeviceActionTypeController;
use App\Http\Controllers\MeasurementDevice\Calibration\CalibrationFirmController;
use App\Http\Controllers\MeasurementDevice\Calibration\CalibrationTaskController;
use App\Http\Controllers\MeasurementDevice\Calibration\MeasurementDeviceCalibrationTaskController;
use App\Http\Controllers\MeasurementDevice\DeviceInfoController;
use App\Http\Controllers\MeasurementDevice\MeasurementDeviceController;
use App\Http\Controllers\MeasurementDevice\MeasurementDeviceTypeController;
use App\Http\Controllers\MeasurementDevice\MeasurementDeviceWorkflowController;
use App\Http\Controllers\MeasurementDeviceSettingController;
use App\Http\Controllers\MediaFileController;
use App\Http\Controllers\Notification\NotificationCenterController;
use App\Http\Controllers\Notification\NotificationController;
use App\Http\Controllers\Notification\SentNotificationController;
use App\Http\Controllers\ProblemController;
use App\Http\Controllers\ProblemSourceTypeController;
use App\Http\Controllers\ProblemWorkflowController;
use App\Http\Controllers\QualityForm\QualityFormController;
use App\Http\Controllers\QualityForm\QualityMeasurementController;
use App\Http\Controllers\QualityForm\QualityPointController;
use App\Http\Controllers\QualityForm\SpcController;
use App\Http\Controllers\QualityForm\TerminalController;
use App\Http\Controllers\QualityObjectiveController;
use App\Http\Controllers\Register\RegisterController;
use App\Http\Controllers\RiskCategoryController;
use App\Http\Controllers\RiskControlController;
use App\Http\Controllers\RiskController;
use App\Http\Controllers\RiskHazardClassController;
use App\Http\Controllers\RiskReviewController;
use App\Http\Controllers\RiskSettingController;
use App\Http\Controllers\RiskWorkflowController;
use App\Http\Controllers\Setting\AuditTrailController;
use App\Http\Controllers\Setting\GlobalSettingController;
use App\Http\Controllers\Setting\RoleController;
use App\Http\Controllers\Setting\UserManagementController;
use App\Http\Controllers\StandardController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SupplierEvaluationController;
use App\Http\Controllers\Tag\TagController;
use App\Http\Controllers\Tag\TagTypeController;
use App\Http\Controllers\User\UpdateActiveLanguageController;
use App\Http\Controllers\User\UpdateActiveThemeController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\Warehouse\WarehouseController;
use App\Http\Controllers\Warehouse\WarehouseSettingController;
use App\Http\Controllers\Warehouse\WarehouseTypeController;
use App\Registers\RegisterRepository;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware([
    'auth',
    'verified',
    'account.usable',
])->group(function () {
    /* User account from the employee card */
    Route::get('employee/{employee}/account', [EmployeeAccountController::class, 'index'])->name('employee-account.index')->middleware('module.permission:employee,view');
    Route::post('employee/{employee}/account', [EmployeeAccountController::class, 'store'])->name('employee.account.store')->middleware('module.permission:user,create');
    /* Temporary password must be replaced at first sign-in */
    Route::get('/user/change-password', [ChangeTemporaryPasswordController::class, 'edit'])->name('password.change');
    Route::put('/user/change-password', [ChangeTemporaryPasswordController::class, 'update'])->name('password.change.update');
    Route::get('/user/profile', [AccountController::class, 'show'])->name('profile.show');
    Route::delete('/user', [AccountController::class, 'destroy'])->name('current-user.destroy');
    Route::delete('/user/profile-photo', [AccountController::class, 'destroyPhoto'])->name('current-user-photo.destroy');
    Route::delete('/user/other-browser-sessions', [AccountController::class, 'destroyOtherBrowserSessions'])->name('other-browser-sessions.destroy');

    Route::get('/user/api-tokens', [ApiTokenController::class, 'index'])->name('api-tokens.index');
    Route::post('/user/api-tokens', [ApiTokenController::class, 'store'])->name('api-tokens.store');
    Route::put('/user/api-tokens/{token}', [ApiTokenController::class, 'update'])->name('api-tokens.update');
    Route::delete('/user/api-tokens/{token}', [ApiTokenController::class, 'destroy'])->name('api-tokens.destroy');

    Route::get('/', fn () => redirect()->route('dashboard'));

    // Dashboard: personal pending work
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    /* Settings */
    Route::prefix('settings')->group(function () {
        Route::get('/', [GlobalSettingController::class, 'index'])->name('global-setting.index');
        /* General Settings (app name etc.) */
        Route::post('general', [GlobalSettingController::class, 'updateGeneral'])->name('global-setting.general.update')->middleware('module.permission:role,update');
        /* Logo Upload */
        Route::post('media-upload/{type}', [GlobalSettingController::class, 'mediaUpload'])->name('global-setting.media-upload')->middleware('module.permission:role,update');
        /* Get Setting */
        Route::get('get-setting', [GlobalSettingController::class, 'getSetting'])->name('global-setting.get-setting');
        /* Time Setting */
        Route::get('time', [GlobalSettingController::class, 'time'])->name('global-setting.time');
        Route::post('time', [GlobalSettingController::class, 'updateTime'])->name('global-setting.time.update')->middleware('module.permission:role,update');
        /* Tag Management (global pool: types + tags) */
        Route::resource('tag-type', TagTypeController::class)->only(['index', 'store', 'update', 'destroy'])->middleware('module.permission:tag-type');
        Route::post('tag', [TagController::class, 'store'])->name('tag.store')->middleware('module.permission:tag-type,update');
        Route::delete('tag/{tag}', [TagController::class, 'destroy'])->name('tag.destroy')->middleware('module.permission:tag-type,delete');
        /* Authorization Management (roles + user-role assignment) */
        Route::resource('role', RoleController::class)->only(['index', 'store', 'update', 'destroy'])->middleware('module.permission:role');
        Route::get('users', [UserManagementController::class, 'index'])->name('user-management.index')->middleware('module.permission:user,view');
        Route::put('users/{user}/roles', [UserManagementController::class, 'updateRoles'])->name('user-management.update-roles')->middleware('module.permission:user,update');
        Route::put('users/{user}/active', [UserManagementController::class, 'updateActive'])->name('user-management.update-active')->middleware('module.permission:user,update');
        Route::post('users/{user}/reset-password', [UserManagementController::class, 'resetPassword'])->name('user-management.reset-password')->middleware('module.permission:user,update');
        Route::post('users/open-accounts', [UserManagementController::class, 'openAccounts'])->name('user-management.open-accounts')->middleware('module.permission:user,create');
        /* General audit trail: system-wide list, and one record's history (permission checked per record type) */
        Route::get('audit-trail', [AuditTrailController::class, 'index'])->name('audit-trail.index')->middleware('module.permission:audit-trail,view');
        Route::get('audit-trail/{model}/{id}', [AuditTrailController::class, 'show'])->name('audit-trail.show')->whereNumber('id');
    });

    /* Production quality forms, quality points and their measurement records */
    Route::get('quality-form', [QualityFormController::class, 'index'])->name('quality-form.index')->middleware('module.permission:quality-form,view');
    Route::post('quality-form', [QualityFormController::class, 'store'])->name('quality-form.store')->middleware('module.permission:quality-form,create');
    Route::get('quality-form/{qualityForm}', [QualityFormController::class, 'show'])->name('quality-form.show')->middleware('module.permission:quality-form,view');
    Route::put('quality-form/{qualityForm}', [QualityFormController::class, 'update'])->name('quality-form.update')->middleware('module.permission:quality-form,update');
    Route::delete('quality-form/{qualityForm}', [QualityFormController::class, 'destroy'])->name('quality-form.destroy')->middleware('module.permission:quality-form,delete');
    Route::post('quality-form/{qualityForm}/draft', [QualityFormController::class, 'openDraft'])->name('quality-form.draft.open')->middleware('module.permission:quality-form,update');
    Route::put('quality-form/{qualityForm}/draft', [QualityFormController::class, 'saveDraft'])->name('quality-form.draft.save')->middleware('module.permission:quality-form,update');
    Route::post('quality-form/{qualityForm}/publish', [QualityFormController::class, 'publish'])->name('quality-form.publish')->middleware('module.permission:quality-form,update');

    Route::get('quality-point', [QualityPointController::class, 'index'])->name('quality-point.index')->middleware('module.permission:quality-point,view');
    Route::post('quality-point', [QualityPointController::class, 'store'])->name('quality-point.store')->middleware('module.permission:quality-point,create');
    Route::get('quality-point/{qualityPoint}/edit', [QualityPointController::class, 'edit'])->name('quality-point.edit')->middleware('module.permission:quality-point,view');
    Route::put('quality-point/{qualityPoint}', [QualityPointController::class, 'update'])->name('quality-point.update')->middleware('module.permission:quality-point,update');
    Route::delete('quality-point/{qualityPoint}', [QualityPointController::class, 'destroy'])->name('quality-point.destroy')->middleware('module.permission:quality-point,delete');

    Route::get('quality-measurement', [QualityMeasurementController::class, 'index'])->name('quality-measurement.index')->middleware('module.permission:quality-measurement,view');
    Route::get('quality-measurement/export', [QualityMeasurementController::class, 'export'])->name('quality-measurement.export')->middleware('module.permission:quality-measurement,view');
    Route::get('quality-spc', [SpcController::class, 'index'])->name('quality-spc.index')->middleware('module.permission:quality-measurement,view');
    Route::post('quality-measurement/{qualityMeasurement}/problem', [QualityMeasurementController::class, 'openProblem'])->name('quality-measurement.problem')->middleware('module.permission:problem,create');
    // No module middleware: rule notification recipients and point operators may open a record; the controller checks.
    Route::get('quality-measurement/{qualityMeasurement}', [QualityMeasurementController::class, 'show'])->name('quality-measurement.show');

    /* Quality point terminal: operators record measurements (access checked per point) */
    Route::prefix('terminal')->name('terminal.')->controller(TerminalController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('{qualityPoint}', 'point')->name('point');
        Route::get('{qualityPoint}/{qualityForm}', 'form')->name('form');
        Route::post('{qualityPoint}/{qualityForm}', 'store')->name('store');
        Route::get('{qualityPoint}/{qualityForm}/history', 'history')->name('history');
        Route::get('{qualityPoint}/{qualityForm}/procedure/{document}', 'procedure')->name('procedure');
    });

    /* Notifications: own inbox (every user), sent announcements, admin center */
    Route::prefix('notifications')->name('notification.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::get('feed', [NotificationController::class, 'feed'])->name('feed');
        Route::post('read-all', [NotificationController::class, 'readAll'])->name('read-all');

        Route::get('sent', [SentNotificationController::class, 'index'])->name('sent.index')->middleware('module.permission:notification,create');
        Route::post('sent', [SentNotificationController::class, 'store'])->name('sent.store')->middleware('module.permission:notification,create');
        Route::post('sent/audience-preview', [SentNotificationController::class, 'preview'])->name('sent.preview')->middleware('module.permission:notification,create');
        Route::post('sent/lists', [SentNotificationController::class, 'storeList'])->name('sent.lists.store')->middleware('module.permission:notification,create');
        Route::delete('sent/lists/{list}', [SentNotificationController::class, 'destroyList'])->name('sent.lists.destroy')->middleware('module.permission:notification,create');
        Route::get('sent/{message}', [SentNotificationController::class, 'show'])->name('sent.show');
        Route::post('sent/{message}/resend', [SentNotificationController::class, 'resend'])->name('sent.resend');

        Route::get('center', [NotificationCenterController::class, 'index'])->name('center.index')->middleware('module.permission:notification-center,view');
        Route::get('center/{message}', [NotificationCenterController::class, 'show'])->name('center.show')->middleware('module.permission:notification-center,view');

        Route::get('{recipient}', [NotificationController::class, 'show'])->name('show');
        Route::post('{recipient}/read', [NotificationController::class, 'read'])->name('read');
        Route::post('{recipient}/acknowledge', [NotificationController::class, 'acknowledge'])->name('acknowledge');
        Route::post('{recipient}/respond', [NotificationController::class, 'respond'])->name('respond');
    });

    /* User Functions */
    Route::post('/user-language-update', UpdateActiveLanguageController::class)->name('user-language.update');
    Route::post('/user-theme-update', UpdateActiveThemeController::class)->name('user-theme.update');

    /* Modules */
    $mRoutes = [
        ['uri' => 'department', 'model' => 'department', 'controller' => DepartmentController::class],
        ['uri' => 'area', 'model' => 'area', 'controller' => AreaController::class],
        ['uri' => 'device', 'model' => 'device', 'controller' => DeviceController::class],
        ['uri' => 'device-type', 'model' => 'device_type', 'controller' => DeviceTypeController::class],
        ['uri' => 'machine', 'model' => 'machine', 'controller' => MachineController::class],
        ['uri' => 'machine-type', 'model' => 'machine_type', 'controller' => MachineTypeController::class],
        ['uri' => 'warehouse', 'model' => 'warehouse', 'controller' => WarehouseController::class, 'settingController' => WarehouseSettingController::class],
        ['uri' => 'vehicle', 'model' => 'vehicle', 'controller' => VehicleController::class, 'settingController' => VehicleSettingController::class],
        ['uri' => 'supplier', 'model' => 'supplier', 'controller' => SupplierController::class],
        ['uri' => 'employee', 'model' => 'employee', 'controller' => EmployeeController::class],
        ['uri' => 'job-description', 'model' => 'jobDescription', 'controller' => JobDescriptionController::class],
        ['uri' => 'job-description-assignment', 'model' => 'jobDescriptionAssignment', 'controller' => JobDescriptionAssignmentController::class],
        ['uri' => 'education', 'model' => 'education', 'controller' => EducationController::class, 'settingController' => EducationSettingController::class],
        ['uri' => 'education-plan', 'model' => 'educationPlan', 'controller' => EducationPlanController::class],
        ['uri' => 'education-type', 'model' => 'educationType', 'controller' => EducationTypeController::class],
        ['uri' => 'education-instructor', 'model' => 'educationInstructor', 'controller' => EducationInstructorController::class],
        ['uri' => 'job-posting', 'model' => 'jobPosting', 'controller' => JobPostingController::class],
        ['uri' => 'job-application', 'model' => 'jobApplication', 'controller' => JobApplicationController::class, 'settingController' => JobApplicationSettingController::class],
        ['uri' => 'interview-type', 'model' => 'interviewType', 'controller' => InterviewTypeController::class],
        ['uri' => 'interview-invitation-method', 'model' => 'interviewInvitationMethod', 'controller' => InterviewInvitationMethodController::class],
        ['uri' => 'job-application-source', 'model' => 'jobApplicationSource', 'controller' => JobApplicationSourceController::class],
        ['uri' => 'interview-outcome-reason', 'model' => 'interviewOutcomeReason', 'controller' => InterviewOutcomeReasonController::class],
        ['uri' => 'document', 'model' => 'document', 'controller' => DocumentController::class, 'settingController' => DocumentSettingController::class],
        ['uri' => 'document-type', 'model' => 'documentType', 'controller' => DocumentTypeController::class],
        ['uri' => 'distribution-point', 'model' => 'distributionPoint', 'controller' => DistributionPointController::class],
        ['uri' => 'measurement-device', 'model' => 'measurementDevice', 'controller' => MeasurementDeviceController::class, 'settingController' => MeasurementDeviceSettingController::class],
        ['uri' => 'measurement-device-type', 'model' => 'measurementDeviceType', 'controller' => MeasurementDeviceTypeController::class],
        ['uri' => 'measurement-device-calibration', 'model' => 'measurementDeviceCalibration', 'controller' => MeasurementDeviceCalibrationTaskController::class],
        ['uri' => 'calibration-firm', 'model' => 'calibrationFirm', 'controller' => CalibrationFirmController::class],
        ['uri' => 'calibration-technician', 'model' => 'calibrationTechnician', 'controller' => CalibrationTechnicianController::class],
        ['uri' => 'measurement-device-action', 'model' => 'measurementDeviceAction', 'controller' => MeasurementDeviceActionController::class],
        ['uri' => 'measurement-device-action-type', 'model' => 'measurementDeviceActionType', 'controller' => MeasurementDeviceActionTypeController::class],
        ['uri' => 'standard', 'model' => 'standard', 'controller' => StandardController::class],
        ['uri' => 'capa', 'model' => 'capa', 'controller' => CapaController::class],
        ['uri' => 'problem', 'model' => 'problem', 'controller' => ProblemController::class],
        ['uri' => 'audit-firm', 'model' => 'auditFirm', 'controller' => AuditFirmController::class],
        ['uri' => 'audit', 'model' => 'audit', 'controller' => AuditController::class, 'settingController' => AuditSettingController::class],
        ['uri' => 'audit-type', 'model' => 'auditType', 'controller' => AuditTypeController::class],
        ['uri' => 'audit-scope', 'model' => 'auditScope', 'controller' => AuditScopeController::class],
        ['uri' => 'internal-auditor', 'model' => 'internalAuditor', 'controller' => InternalAuditorController::class],
        ['uri' => 'audit-checklist-template', 'model' => 'auditChecklistTemplate', 'controller' => AuditChecklistTemplateController::class],
        ['uri' => 'risk', 'model' => 'risk', 'controller' => RiskController::class, 'settingController' => RiskSettingController::class],
        ['uri' => 'risk-category', 'model' => 'riskCategory', 'controller' => RiskCategoryController::class],
        ['uri' => 'risk-hazard-class', 'model' => 'riskHazardClass', 'controller' => RiskHazardClassController::class],
        ['uri' => 'customer', 'model' => 'customer', 'controller' => CustomerController::class],
        ['uri' => 'customer-complaint', 'model' => 'customerComplaint', 'controller' => CustomerComplaintController::class, 'settingController' => CustomerComplaintSettingController::class],
        ['uri' => 'problem-source-type', 'model' => 'problemSourceType', 'controller' => ProblemSourceTypeController::class],
        ['uri' => 'capa-source-type', 'model' => 'capaSourceType', 'controller' => CapaSourceTypeController::class],
        ['uri' => 'complaint-source-type', 'model' => 'complaintSourceType', 'controller' => ComplaintSourceTypeController::class],
        ['uri' => 'complaint-subject', 'model' => 'complaintSubject', 'controller' => ComplaintSubjectController::class],
        ['uri' => 'distributor', 'model' => 'distributor', 'controller' => DistributorController::class],
        ['uri' => 'kaizen-category', 'model' => 'kaizenCategory', 'controller' => KaizenCategoryController::class],
        ['uri' => 'kaizen-suggestion', 'model' => 'kaizenSuggestion', 'controller' => KaizenSuggestionController::class],
        ['uri' => 'five-s-audit', 'model' => 'fiveSAudit', 'controller' => FiveSAuditController::class],
        ['uri' => 'gemba-walk', 'model' => 'gembaWalk', 'controller' => GembaWalkController::class],
        ['uri' => 'quality-objective', 'model' => 'qualityObjective', 'controller' => QualityObjectiveController::class],
        ['uri' => 'management-review', 'model' => 'managementReview', 'controller' => ManagementReviewController::class],
        ['uri' => 'ai-provider', 'model' => 'aiProvider', 'controller' => AiProviderController::class],
        ['uri' => 'ai-agent', 'model' => 'aiAgent', 'controller' => AiAgentController::class],
    ];

    /* Local AI server model pick list (Ollama, LM Studio, ...), queried live from the host the user enters */
    Route::get('ai-limit', [AiLimitController::class, 'index'])->name('ai-limit.index')->middleware('module.permission:ai-agent,view');
    Route::post('ai-limit', [AiLimitController::class, 'store'])->name('ai-limit.store')->middleware('module.permission:ai-agent,create');
    Route::put('ai-limit/{aiLimit}', [AiLimitController::class, 'update'])->whereNumber('aiLimit')->name('ai-limit.update')->middleware('module.permission:ai-agent,update');
    Route::delete('ai-limit/{aiLimit}', [AiLimitController::class, 'destroy'])->whereNumber('aiLimit')->name('ai-limit.destroy')->middleware('module.permission:ai-agent,delete');
    Route::post('ai-limit/{aiLimit}/boost', [AiLimitController::class, 'boost'])->whereNumber('aiLimit')->name('ai-limit.boost')->middleware('module.permission:ai-agent,update');
    Route::delete('ai-limit/{aiLimit}/boost', [AiLimitController::class, 'clearBoost'])->whereNumber('aiLimit')->name('ai-limit.boost.clear')->middleware('module.permission:ai-agent,update');
    Route::get('ai-audit', [AiAuditController::class, 'index'])->name('ai-audit.index')->middleware('module.permission:ai-agent,view');
    Route::get('ai-audit/export', [AiAuditController::class, 'export'])->name('ai-audit.export')->middleware('module.permission:ai-agent,view');
    Route::get('ai-audit/{auditLog}/prompt', [AiAuditController::class, 'prompt'])->whereNumber('auditLog')->name('ai-audit.prompt')->middleware('module.permission:ai-agent,view');
    Route::get('ai-usage', [AiUsageController::class, 'index'])->name('ai-usage.index')->middleware('module.permission:ai-agent,view');
    Route::post('ai-provider/{aiProvider}/health', [AiProviderController::class, 'health'])->whereNumber('aiProvider')->name('ai-provider.health')->middleware('module.permission:ai-provider,update');
    Route::post('ai-provider/query-models', [AiProviderController::class, 'queryModels'])->name('ai-provider.query-models')->middleware('module.permission:ai-provider,create');

    /* Built-in local models: engine (llama.cpp), models downloaded from Hugging Face (App\Services\Ai\Local) */
    Route::get('local-services', [LocalServiceController::class, 'index'])->name('local-services.index');
    Route::delete('local-services/{role}', [LocalServiceController::class, 'stop'])->name('local-services.stop');
    Route::middleware('module.permission:ai-provider,update')->prefix('ai-provider/{aiProvider}/local-models')->name('ai-provider.local-models.')->group(function () {
        Route::get('/', [LocalModelController::class, 'index'])->name('index');
        Route::get('states', [LocalModelController::class, 'states'])->name('states');
        Route::post('inspect', [LocalModelController::class, 'inspect'])->name('inspect');
        Route::post('pull', [LocalModelController::class, 'pull'])->name('pull');
        Route::delete('/', [LocalModelController::class, 'destroy'])->name('destroy');
        Route::post('default-model', [LocalModelController::class, 'useAsDefault'])->name('default-model');
        Route::post('engine', [LocalModelController::class, 'installEngine'])->name('engine.install');
        Route::delete('engine', [LocalModelController::class, 'stopEngine'])->name('engine.stop');
    });

    /* "Varsayılanları Geri Yükle" modal: recreates a built-in agent from App\Services\Ai\DefaultAgentCatalog */
    Route::post('ai-agent/restore-defaults', [AiAgentController::class, 'restoreDefaults'])->name('ai-agent.restore-defaults')->middleware('module.permission:ai-agent,create');

    /* Agent templates: export one agent as JSON, preview + import a file or a ready-made template (App\Services\Ai\AgentTransfer) */
    Route::get('ai-agent/{ai_agent}/export', [AiAgentController::class, 'export'])->name('ai-agent.export')->middleware('module.permission:ai-agent,view');
    Route::post('ai-agent/import/preview', [AiAgentController::class, 'importPreview'])->name('ai-agent.import.preview')->middleware('module.permission:ai-agent,create');
    Route::post('ai-agent/import', [AiAgentController::class, 'import'])->name('ai-agent.import')->middleware('module.permission:ai-agent,create');

    /* AI agent memory / knowledge base tabs (shown on the agent's own page) */
    Route::middleware('module.permission:ai-agent,update')->group(function () {
        Route::post('ai-agent-version/{aiAgentVersion}/restore', [AiAgentVersionController::class, 'restore'])->name('ai-agent-version.restore');
        Route::put('ai-agent/{aiAgent}/draft', [AiAgentDraftController::class, 'save'])->name('ai-agent.draft.save');
        Route::delete('ai-agent/{aiAgent}/draft', [AiAgentDraftController::class, 'discard'])->name('ai-agent.draft.discard');
        Route::post('ai-agent/{aiAgent}/draft/publish', [AiAgentDraftController::class, 'publish'])->name('ai-agent.draft.publish');
        Route::post('ai-agent/{aiAgent}/comparisons', [AiAgentComparisonController::class, 'store'])->name('ai-agent.comparison.store');
        Route::post('ai-agent/{aiAgent}/playground', [AiAgentPlaygroundController::class, 'run'])->name('ai-agent.playground');
        Route::post('ai-agent/{aiAgent}/context', [AiAgentContextController::class, 'store'])->name('ai-agent-context.store');
        Route::post('ai-agent/{aiAgent}/eval-cases', [AiAgentEvaluationController::class, 'storeCase'])->name('ai-agent-eval-case.store');
        Route::post('ai-agent/{aiAgent}/eval-cases/examples', [AiAgentEvaluationController::class, 'addExamples'])->name('ai-agent-eval-case.examples');
        Route::put('ai-agent-eval-case/{aiAgentEvalCase}', [AiAgentEvaluationController::class, 'updateCase'])->name('ai-agent-eval-case.update');
        Route::delete('ai-agent-eval-case/{aiAgentEvalCase}', [AiAgentEvaluationController::class, 'destroyCase'])->name('ai-agent-eval-case.destroy');
        Route::post('ai-agent/{aiAgent}/eval-runs', [AiAgentEvaluationController::class, 'start'])->name('ai-agent-eval-run.start');
        Route::get('ai-agent-eval-run/{aiAgentEvalRun}', [AiAgentEvaluationController::class, 'show'])->name('ai-agent-eval-run.show');
        Route::post('ai-agent/{aiAgent}/documents', [AiAgentDocumentController::class, 'store'])->name('ai-agent-document.store');
        Route::post('ai-agent/{aiAgent}/documents/reindex', [AiAgentDocumentController::class, 'reindexAll'])->name('ai-agent-document.reindex-all');
        Route::put('ai-agent/{aiAgent}/rag', [AiAgentDocumentController::class, 'settings'])->name('ai-agent.rag');
        Route::put('ai-agent-document/{aiAgentDocument}', [AiAgentDocumentController::class, 'update'])->name('ai-agent-document.update');
        Route::post('ai-agent-document/{aiAgentDocument}/reindex', [AiAgentDocumentController::class, 'reindex'])->name('ai-agent-document.reindex');
        Route::delete('ai-agent-document/{aiAgentDocument}', [AiAgentDocumentController::class, 'destroy'])->name('ai-agent-document.destroy');
        Route::put('ai-agent-context/{aiAgentContext}', [AiAgentContextController::class, 'update'])->name('ai-agent-context.update');
        Route::delete('ai-agent-context/{aiAgentContext}', [AiAgentContextController::class, 'destroy'])->name('ai-agent-context.destroy');
    });

    /* "AI'dan öneri al" button: one route per module it is wired into */
    Route::post('capa/{capa}/ai-suggestion', [AiAgentSuggestionController::class, 'forCapa'])->name('capa.ai-suggestion')->middleware('module.permission:capa,update');
    Route::post('problem/{problem}/ai-suggestion', [AiAgentSuggestionController::class, 'forProblem'])->name('problem.ai-suggestion')->middleware('module.permission:problem,update');
    Route::post('capa/{capa}/ai-suggestion/stream', [AiAgentSuggestionController::class, 'streamForCapa'])->name('capa.ai-suggestion.stream')->middleware('module.permission:capa,update');
    Route::post('problem/{problem}/ai-suggestion/stream', [AiAgentSuggestionController::class, 'streamForProblem'])->name('problem.ai-suggestion.stream')->middleware('module.permission:problem,update');
    Route::patch('ai-agent-suggestion/{aiAgentSuggestion}/feedback', [AiAgentSuggestionController::class, 'feedback'])->name('ai-agent-suggestion.feedback');
    Route::patch('ai-agent-suggestion/{aiAgentSuggestion}/apply', [AiAgentSuggestionController::class, 'apply'])->name('ai-agent-suggestion.apply');

    // Quality objective measurements (ISO 9001 6.2, 9.1.3)
    Route::post('quality-objective/{qualityObjective}/measurement', [QualityObjectiveController::class, 'measure'])->name('quality-objective.measure')->middleware('module.permission:quality-objective,update');
    Route::post('quality-objective/{qualityObjective}/refresh', [QualityObjectiveController::class, 'refresh'])->name('quality-objective.refresh')->middleware('module.permission:quality-objective,update');
    Route::post('quality-objective-measurement/{measurement}/capa', [QualityObjectiveController::class, 'capa'])->name('quality-objective.capa')->middleware('module.permission:quality-objective,update');

    // Management review (ISO 9001 9.3)
    Route::get('management-review/{managementReview}/print', [ManagementReviewController::class, 'print'])->name('management-review.print')->middleware('module.permission:management-review,view');
    Route::middleware('module.permission:management-review,update')->group(function () {
        Route::post('management-review/{managementReview}/collect', [ManagementReviewController::class, 'collect'])->name('management-review.collect');
        Route::post('management-review/{managementReview}/notes', [ManagementReviewController::class, 'notes'])->name('management-review.notes');
        Route::post('management-review/{managementReview}/complete', [ManagementReviewController::class, 'complete'])->name('management-review.complete');
        Route::post('management-review/{managementReview}/decision', [ManagementReviewController::class, 'storeDecision'])->name('management-review.decision.store');
        Route::put('management-review-decision/{decision}', [ManagementReviewController::class, 'updateDecision'])->name('management-review.decision.update');
        Route::delete('management-review-decision/{decision}', [ManagementReviewController::class, 'destroyDecision'])->name('management-review.decision.destroy');
        Route::post('management-review-decision/{decision}/capa', [ManagementReviewController::class, 'decisionCapa'])->name('management-review.decision.capa');
    });

    // Registered before the $mRoutes resource loop below: the customer-complaint resource's
    // `GET customer-complaint/{customerComplaint}` show route would otherwise match "analytics"
    // as the id parameter first (both are 2-segment GET routes), 404ing on model binding.
    Route::get('customer-complaint/analytics', [CustomerComplaintAnalyticsController::class, 'index'])->name('customer-complaint-analytics.index')->middleware('module.permission:customer-complaint-analytics,view');
    Route::post('customer-complaint/analytics/preview', [CustomerComplaintAnalyticsController::class, 'preview'])->name('customer-complaint-analytics.preview')->middleware('module.permission:customer-complaint-analytics,view');

    // Supplier evaluation (ISO 9001 8.4). Registered before the resource loop so that
    // "supplier/evaluation-criteria" is not taken as a supplier id by `supplier/{supplier}`.
    Route::prefix('supplier')->name('supplier-evaluation.')->group(function () {
        Route::get('evaluation-criteria', [SupplierEvaluationController::class, 'criteria'])->name('criteria')->middleware('module.permission:supplier-evaluation,view');
        Route::post('evaluation-criteria', [SupplierEvaluationController::class, 'storeCriterion'])->name('criteria.store')->middleware('module.permission:supplier-evaluation,create');
        Route::put('evaluation-criteria/{criterion}', [SupplierEvaluationController::class, 'updateCriterion'])->name('criteria.update')->middleware('module.permission:supplier-evaluation,update');
        Route::delete('evaluation-criteria/{criterion}', [SupplierEvaluationController::class, 'destroyCriterion'])->name('criteria.destroy')->middleware('module.permission:supplier-evaluation,delete');
        Route::post('{supplier}/evaluation', [SupplierEvaluationController::class, 'store'])->name('store')->middleware('module.permission:supplier-evaluation,create');
        Route::post('{supplier}/approval', [SupplierEvaluationController::class, 'approval'])->name('approval')->middleware('module.permission:supplier-evaluation,update');
        Route::post('{supplier}/scar', [SupplierEvaluationController::class, 'scar'])->name('scar')->middleware('module.permission:supplier-evaluation,create');
    });

    $plannedModules = [
        'product-tree',
        'product',
        'raw-material',
        'consumable-material',
        'certificate',
        'take-time-off',
    ];

    foreach ($plannedModules as $plannedModule) {
        Route::get($plannedModule, fn () => Inertia::render('ComingSoon'))
            ->name($plannedModule.'.index')
            ->middleware('module.permission:'.$plannedModule.',view');
    }

    foreach ($mRoutes as $mRoute) {
        Route::middleware('module.permission:'.$mRoute['uri'])->group(function () use ($mRoute) {
            /* Setting */
            if (isset($mRoute['settingController'])) {
                Route::get($mRoute['uri'].'/setting', [$mRoute['settingController'], 'index'])->withTrashed()->name($mRoute['uri'].'-setting.index');
                Route::post($mRoute['uri'].'/setting', [$mRoute['settingController'], 'update'])->name($mRoute['uri'].'-setting.update');
            }
            /* Search */
            Route::post($mRoute['uri'].'/search', [$mRoute['controller'], 'index'])->name($mRoute['uri'].'.search');
            /* Resource */
            Route::resource($mRoute['uri'], $mRoute['controller']);
            /* Soft Delete Routes */
            if (method_exists($mRoute['controller'], 'deleted')) {
                Route::get($mRoute['uri'].'-deleted', [$mRoute['controller'], 'deleted'])->name($mRoute['uri'].'.deleted');
            }

            if (method_exists($mRoute['controller'], 'permanentDestroy')) {
                Route::delete($mRoute['uri'].'-permanent-delete/{'.$mRoute['model'].'}', [$mRoute['controller'], 'permanentDestroy'])->withTrashed()->name($mRoute['uri'].'.permanent-delete');
            }

            if (method_exists($mRoute['controller'], 'restore')) {
                Route::get($mRoute['uri'].'-restore/{'.$mRoute['model'].'}', [$mRoute['controller'], 'restore'])->withTrashed()->name($mRoute['uri'].'.restore');
            }
        });
    }

    /* Registers (App\Registers): list, form and detail page of single-record modules */
    foreach (app(RegisterRepository::class)->all() as $key => $register) {
        Route::middleware('module.permission:'.$register->module())
            ->controller(RegisterController::class)
            ->group(function () use ($key) {
                Route::get($key, 'index')->name($key.'.index')->defaults('register', $key);
                Route::post($key, 'store')->name($key.'.store')->defaults('register', $key);
                Route::get($key.'/{id}', 'show')->name($key.'.show')->whereNumber('id')->defaults('register', $key);
                Route::get($key.'/{id}/edit', 'edit')->name($key.'.edit')->whereNumber('id')->defaults('register', $key);
                Route::put($key.'/{id}', 'update')->name($key.'.update')->whereNumber('id')->defaults('register', $key);
                Route::delete($key.'/{id}', 'destroy')->name($key.'.destroy')->whereNumber('id')->defaults('register', $key);
                Route::post($key.'/{id}/capa', 'raiseCapa')->name($key.'.capa')->whereNumber('id')->defaults('register', $key);
                Route::post($key.'/{id}/action/{action}', 'action')->name($key.'.action')->whereNumber('id')->whereAlpha('action')->defaults('register', $key);
            });
    }

    /* Employee Management Pages */
    Route::get('employee/{employee}/personal-info', [PersonalInfo::class, 'index'])->name('employee-personal-info.index')->middleware('module.permission:employee,view');
    Route::get('employee/{employee}/employment-info', [EmploymentInfo::class, 'index'])->name('employee-employment-info.index')->middleware('module.permission:employee,view');
    Route::get('employee/{employee}/jd-assignment', [JobAssignmentController::class, 'index'])->name('employee-jd-assignment.index')->middleware('module.permission:employee,view');
    Route::get('employee/{employee}/time-off', [TimeOffController::class, 'index'])->name('employee-time-off.index')->middleware('module.permission:employee,view');
    Route::get('employee/{employee}/debt', [DebtController::class, 'index'])->name('employee-debt.index')->middleware('module.permission:employee,view');
    Route::get('employee/{employee}/education', [App\Http\Controllers\HumanResources\Employee\EducationController::class, 'index'])->name('employee-education.index')->middleware('module.permission:employee,view');

    // Uploaded files: signed links given out by the modules, for signed-in users
    Route::get('media-file/{media}/{name}', [MediaFileController::class, 'show'])->name('media-file.show')->middleware('signed:relative')->whereNumber('media');

    // Education Participant Management
    Route::post('education/{education}/participants', [EducationController::class, 'addParticipant'])->name('education.add-participant')->middleware('module.permission:education,update');
    Route::put('education/{education}/participants/{user}', [EducationController::class, 'updateParticipant'])->name('education.update-participant')->middleware('module.permission:education,update');
    Route::put('education/{education}/participants/{user}/effectiveness', [EducationController::class, 'evaluateEffectiveness'])->name('education.evaluate-effectiveness')->middleware('module.permission:education,view');
    Route::put('education/{education}/quiz', [EducationQuizController::class, 'update'])->name('education-quiz.update')->middleware('module.permission:education,update');
    // Taken by the participants themselves; the controller checks participation
    Route::get('education/{education}/quiz', [EducationQuizController::class, 'show'])->name('education-quiz.show');
    Route::post('education/{education}/quiz', [EducationQuizController::class, 'submit'])->name('education-quiz.submit');
    Route::delete('education/{education}/participants/{user}', [EducationController::class, 'removeParticipant'])->name('education.remove-participant')->middleware('module.permission:education,delete');
    Route::post('education/{education}/participants/{user}/documents', [EducationController::class, 'uploadParticipantDocument'])->name('education.upload-participant-document')->middleware('module.permission:education,update');
    Route::delete('education/{education}/participants/{user}/documents/{mediaId}', [EducationController::class, 'deleteParticipantDocument'])->name('education.delete-participant-document')->middleware('module.permission:education,delete');

    // Education Media Management
    Route::delete('education/{education}/media/{mediaId}', [EducationController::class, 'deleteMedia'])->name('education.delete-media')->middleware('module.permission:education,delete');
    Route::delete('education-instructor/{educationInstructor}/media/{mediaId}', [EducationInstructorController::class, 'deleteMedia'])->name('education-instructor.delete-media')->middleware('module.permission:education-instructor,delete');

    // Education Setting Pages
    Route::get('education/setting/general', [EducationSettingController::class, 'general'])->name('education-setting.general')->middleware('module.permission:education,view');

    // Job applications (İş Başvuruları)
    Route::patch('job-posting/{jobPosting}/status', [JobPostingController::class, 'status'])->name('job-posting.status')->middleware('module.permission:job-posting,update');
    Route::get('job-application/{jobApplication}/reveal', [JobApplicationController::class, 'reveal'])->name('job-application.reveal')->middleware('module.permission:job-application,view');
    Route::post('job-application/{jobApplication}/ai-analysis', [JobApplicationAiAnalysisController::class, 'store'])->name('job-application.ai-analysis')->middleware('module.permission:job-application,view');
    Route::post('job-application/{jobApplication}/ai-analysis/queue', [JobApplicationAiAnalysisController::class, 'queue'])->name('job-application.ai-analysis.queue')->middleware('module.permission:job-application,view');
    Route::get('job-application/{jobApplication}/ai-analysis/run', [JobApplicationAiAnalysisController::class, 'activeRun'])->name('job-application.ai-analysis.active-run')->middleware('module.permission:job-application,view');
    Route::get('job-application/{jobApplication}/ai-analysis/run/{aiRun}', [JobApplicationAiAnalysisController::class, 'run'])->whereNumber('aiRun')->name('job-application.ai-analysis.run')->middleware('module.permission:job-application,view');
    Route::post('job-application/{jobApplication}/ai-analysis/run/{aiRun}/cancel', [JobApplicationAiAnalysisController::class, 'cancel'])->whereNumber('aiRun')->name('job-application.ai-analysis.cancel')->middleware('module.permission:job-application,view');
    Route::post('job-application/{jobApplication}/ai-analysis/stream', [JobApplicationAiAnalysisController::class, 'stream'])->name('job-application.ai-analysis.stream')->middleware('module.permission:job-application,view');
    Route::delete('job-application/{jobApplication}/ai-analysis/{analysis}', [JobApplicationAiAnalysisController::class, 'destroy'])->whereNumber('analysis')->name('job-application.ai-analysis.destroy')->middleware('module.permission:job-application,update');
    Route::post('job-application/{jobApplication}/ai-analysis/{analysis}/restore', [JobApplicationAiAnalysisController::class, 'restore'])->whereNumber('analysis')->name('job-application.ai-analysis.restore')->middleware('module.permission:job-application,update');
    Route::delete('job-application/{jobApplication}/ai-analysis/{analysis}/permanent', [JobApplicationAiAnalysisController::class, 'purge'])->whereNumber('analysis')->name('job-application.ai-analysis.purge')->middleware('module.permission:job-application,delete');
    Route::post('job-application/{jobApplication}/media', [JobApplicationController::class, 'storeMedia'])->name('job-application.media.store')->middleware('module.permission:job-application,update');
    Route::delete('job-application/{jobApplication}/media/{mediaId}', [JobApplicationController::class, 'destroyMedia'])->name('job-application.media.destroy')->middleware('module.permission:job-application,update');
    Route::get('job-application/{jobApplication}/hire-check', [JobApplicationInterviewController::class, 'hireCheck'])->name('job-application.hire-check')->middleware('module.permission:job-application,update');
    Route::post('job-application/{jobApplication}/invite', [JobApplicationInterviewController::class, 'invite'])->name('job-application.invite')->middleware('module.permission:job-application,update');
    Route::put('job-application-interview/{interview}', [JobApplicationInterviewController::class, 'update'])->name('job-application-interview.update')->middleware('module.permission:job-application,update');
    Route::post('job-application-interview/{interview}/conclude', [JobApplicationInterviewController::class, 'conclude'])->name('job-application-interview.conclude')->middleware('module.permission:job-application,update');
    Route::get('job-application/setting/general', [JobApplicationSettingController::class, 'general'])->name('job-application-setting.general')->middleware('module.permission:job-application,view');
    Route::get('job-application/setting/custom-fields', [JobApplicationSettingController::class, 'customFields'])->name('job-application-setting.custom-fields')->middleware('module.permission:job-application,view');
    Route::put('job-application/setting/custom-fields', [JobApplicationSettingController::class, 'updateCustomFields'])->name('job-application-setting.custom-fields.update')->middleware('module.permission:job-application,update');

    // Document Type Authorities (author/reviewer/approver/viewer grants)
    Route::get('document-type/{documentType}/authorities', [DocumentTypeAuthorityController::class, 'index'])->name('document-type-authority.index')->middleware('module.permission:document-type,view');
    Route::post('document-type/{documentType}/authorities', [DocumentTypeAuthorityController::class, 'store'])->name('document-type-authority.store')->middleware('module.permission:document-type,update');
    Route::delete('document-type-authority/{documentTypeAuthority}', [DocumentTypeAuthorityController::class, 'destroy'])->name('document-type-authority.destroy')->middleware('module.permission:document-type,delete');

    // Document Tag Settings (which global tag types this module shows)
    Route::get('document/setting/tags', [DocumentTagSettingController::class, 'index'])->name('document-tag-setting.index')->middleware('module.permission:document,view');
    Route::post('document/setting/tags', [DocumentTagSettingController::class, 'update'])->name('document-tag-setting.update')->middleware('module.permission:document,update');

    // Quality criteria the AI review agent scores documents on
    Route::get('document-criteria', [DocumentCriteriaController::class, 'index'])->name('document-criteria.index')->middleware('module.permission:document-criteria,view');
    Route::post('document-criteria', [DocumentCriteriaController::class, 'store'])->name('document-criteria.store')->middleware('module.permission:document-criteria,create');
    Route::post('document-criteria/template/{key}', [DocumentCriteriaController::class, 'template'])->name('document-criteria.template')->middleware('module.permission:document-criteria,create');
    Route::put('document-criteria/{documentCriteriaSet}', [DocumentCriteriaController::class, 'update'])->name('document-criteria.update')->middleware('module.permission:document-criteria,update');
    Route::delete('document-criteria/{documentCriteriaSet}', [DocumentCriteriaController::class, 'destroy'])->name('document-criteria.destroy')->middleware('module.permission:document-criteria,delete');

    // Approval rule sets (what the system does with a scored version) and the AI review of a version
    Route::get('document-approval-rule', [DocumentApprovalRuleController::class, 'index'])->name('document-approval-rule.index')->middleware('module.permission:document-approval-rule,view');
    Route::post('document-approval-rule', [DocumentApprovalRuleController::class, 'store'])->name('document-approval-rule.store')->middleware('module.permission:document-approval-rule,create');
    Route::post('document-approval-rule/switches', [DocumentApprovalRuleController::class, 'switches'])->name('document-approval-rule.switches')->middleware('module.permission:document-approval-rule,update');
    Route::put('document-approval-rule/{documentApprovalRule}', [DocumentApprovalRuleController::class, 'update'])->name('document-approval-rule.update')->middleware('module.permission:document-approval-rule,update');
    Route::delete('document-approval-rule/{documentApprovalRule}', [DocumentApprovalRuleController::class, 'destroy'])->name('document-approval-rule.destroy')->middleware('module.permission:document-approval-rule,delete');
    Route::post('document-version/{documentVersion}/ai-score', [DocumentAiController::class, 'score'])->name('document-version.ai-score')->middleware('module.permission:document,view');
    Route::post('document-version/{documentVersion}/ai-revoke', [DocumentAiController::class, 'revoke'])->name('document-version.ai-revoke')->middleware('module.permission:document,update');
    // Document agents: draft, correct on instruction, ask, translate, explain a change
    Route::post('document-ai/draft', [DocumentAssistantController::class, 'draft'])->name('document-ai.draft')->middleware('module.permission:document,create');
    Route::post('document-ai/docx', [DocumentAssistantController::class, 'docx'])->name('document-ai.docx')->middleware('module.permission:document,view');
    Route::post('document-version/{documentVersion}/ai-revise', [DocumentAssistantController::class, 'revise'])->name('document-version.ai-revise')->middleware('module.permission:document,update');
    Route::post('document-version/{documentVersion}/ai-revise/apply', [DocumentAssistantController::class, 'applyRevision'])->name('document-version.ai-revise-apply')->middleware('module.permission:document,update');
    Route::post('document-version/{documentVersion}/ai-ask', [DocumentAssistantController::class, 'ask'])->name('document-version.ai-ask')->middleware('module.permission:document,view');
    Route::post('document-version/{documentVersion}/ai-translate', [DocumentAssistantController::class, 'translate'])->name('document-version.ai-translate')->middleware('module.permission:document,view');
    Route::post('document-version/{documentVersion}/ai-change-summary', [DocumentAssistantController::class, 'changeSummary'])->name('document-version.ai-change-summary')->middleware('module.permission:document,update');

    // Document Revision Requests (anyone with view access may ask for a revision)
    Route::get('document-revision-requests', [DocumentRevisionRequestController::class, 'index'])->name('document-revision-request.index')->middleware('module.permission:document,view');
    Route::post('document/{document}/revision-requests', [DocumentRevisionRequestController::class, 'store'])->name('document-revision-request.store')->middleware('module.permission:document,update');
    Route::post('document-revision-request/{documentRevisionRequest}/accept', [DocumentRevisionRequestController::class, 'accept'])->name('document-revision-request.accept')->middleware('module.permission:document,update');
    Route::post('document-revision-request/{documentRevisionRequest}/reject', [DocumentRevisionRequestController::class, 'reject'])->name('document-revision-request.reject')->middleware('module.permission:document,update');

    // Document Actions (read-only audit trail of workflow/lifecycle activity)
    Route::get('document-actions', [DocumentActionController::class, 'index'])->name('document-action.index')->middleware('module.permission:document-action,view');

    // New document revisions (versions) and document cancellation/supersession
    Route::post('document/{document}/versions', [DocumentVersionController::class, 'store'])->name('document-version.store')->middleware('module.permission:document,update');
    Route::get('document-retention', [DocumentRetentionController::class, 'index'])->name('document-retention.index')->middleware('module.permission:document,update');
    Route::post('document/{document}/cancel', [DocumentController::class, 'cancel'])->name('document.cancel')->middleware('module.permission:document,update');

    // Files are given out only here (checks the person may see that revision, and writes the access trail)
    Route::get('document/{document}/file', [DocumentFileController::class, 'show'])->name('document.file')->middleware('module.permission:document,view');
    Route::get('document/{document}/print', [DocumentPrintController::class, 'show'])->name('document.print')->middleware('module.permission:document,view');
    Route::post('document/{document}/print-log', [DocumentPrintController::class, 'log'])->name('document.print-log')->middleware('module.permission:document,view');

    // Who can see and edit one document
    Route::get('document/{document}/access', [DocumentAccessController::class, 'index'])->name('document-access.index')->middleware('module.permission:document,view');
    Route::post('document/{document}/access', [DocumentAccessController::class, 'store'])->name('document-access.store')->middleware('module.permission:document,update');
    Route::put('document/{document}/access-restriction', [DocumentAccessController::class, 'restrict'])->name('document-access.restrict')->middleware('module.permission:document,update');
    Route::delete('document-access/{documentAccess}', [DocumentAccessController::class, 'destroy'])->name('document-access.destroy')->middleware('module.permission:document,update');

    // Document Version Workflow (submit / review / approve / reject / acknowledge)
    Route::post('document-version/{documentVersion}/submit', [DocumentVersionWorkflowController::class, 'submit'])->name('document-version.submit')->middleware('module.permission:document,update');
    Route::post('document-version/{documentVersion}/review', [DocumentVersionWorkflowController::class, 'review'])->name('document-version.review')->middleware('module.permission:document,update');
    Route::post('document-version/{documentVersion}/approve', [DocumentVersionWorkflowController::class, 'approve'])->name('document-version.approve')->middleware('module.permission:document,update');
    Route::post('document-version/{documentVersion}/reject', [DocumentVersionWorkflowController::class, 'reject'])->name('document-version.reject')->middleware('module.permission:document,update');
    Route::post('document-version/{documentVersion}/acknowledge', [DocumentVersionWorkflowController::class, 'acknowledge'])->name('document-version.acknowledge')->middleware('module.permission:document,update');

    // Company Accreditations (nested under a Standard)
    Route::get('standard/{standard}/accreditations', [CompanyAccreditationController::class, 'index'])->name('company-accreditation.index')->middleware('module.permission:standard,view');
    Route::post('standard/{standard}/accreditations', [CompanyAccreditationController::class, 'store'])->name('company-accreditation.store')->middleware('module.permission:standard,update');
    Route::put('company-accreditation/{companyAccreditation}', [CompanyAccreditationController::class, 'update'])->name('company-accreditation.update')->middleware('module.permission:standard,update');
    Route::delete('company-accreditation/{companyAccreditation}', [CompanyAccreditationController::class, 'destroy'])->name('company-accreditation.destroy')->middleware('module.permission:standard,delete');

    // CAPA Actions (nested under a CAPA)
    Route::post('capa/{capa}/actions', [CapaActionController::class, 'store'])->name('capa-action.store')->middleware('module.permission:capa,update');
    Route::put('capa-action/{capaAction}', [CapaActionController::class, 'update'])->name('capa-action.update')->middleware('module.permission:capa,update');
    Route::delete('capa-action/{capaAction}', [CapaActionController::class, 'destroy'])->name('capa-action.destroy')->middleware('module.permission:capa,delete');
    Route::post('capa-action/{capaAction}/start', [CapaActionController::class, 'start'])->name('capa-action.start')->middleware('module.permission:capa,update');
    Route::post('capa-action/{capaAction}/complete', [CapaActionController::class, 'complete'])->name('capa-action.complete')->middleware('module.permission:capa,update');

    // CAPA Workflow (submit for verification / verify / reopen)
    Route::post('capa/{capa}/submit-for-verification', [CapaWorkflowController::class, 'submitForVerification'])->name('capa.submit-for-verification')->middleware('module.permission:capa,update');
    Route::post('capa/{capa}/verify', [CapaWorkflowController::class, 'verify'])->name('capa.verify')->middleware('module.permission:capa,update');
    Route::get('capa-setting/signature', [CapaSignatureSettingController::class, 'index'])->name('capa-signature-setting.index')->middleware('module.permission:capa,update');
    Route::post('capa-setting/signature', [CapaSignatureSettingController::class, 'update'])->name('capa-signature-setting.update')->middleware('module.permission:capa,update');
    Route::post('capa/{capa}/reopen', [CapaWorkflowController::class, 'reopen'])->name('capa.reopen')->middleware('module.permission:capa,update');
    Route::put('capa/{capa}/root-cause-analysis', [CapaRootCauseController::class, 'update'])->name('capa.root-cause-analysis')->middleware('module.permission:capa,update');

    // Problem (Uygunsuzluk) Workflow
    Route::post('problem/{problem}/immediate-action', [ProblemWorkflowController::class, 'recordImmediateAction'])->name('problem.immediate-action')->middleware('module.permission:problem,update');
    Route::post('problem/{problem}/mark-under-review', [ProblemWorkflowController::class, 'markUnderReview'])->name('problem.mark-under-review')->middleware('module.permission:problem,update');
    Route::post('problem/{problem}/close-without-capa', [ProblemWorkflowController::class, 'closeWithoutCapa'])->name('problem.close-without-capa')->middleware('module.permission:problem,update');
    Route::post('problem/{problem}/close', [ProblemWorkflowController::class, 'close'])->name('problem.close')->middleware('module.permission:problem,update');
    Route::post('problem/{problem}/disposition', [ProblemWorkflowController::class, 'recordDisposition'])->name('problem.disposition')->middleware('module.permission:problem,update');

    // Audit Workflow (start / complete / cancel)
    Route::post('audit/{audit}/start', [AuditWorkflowController::class, 'start'])->name('audit.start')->middleware('module.permission:audit,update');
    Route::post('audit/{audit}/complete', [AuditWorkflowController::class, 'complete'])->name('audit.complete')->middleware('module.permission:audit,update');
    Route::post('audit/{audit}/cancel', [AuditWorkflowController::class, 'cancel'])->name('audit.cancel')->middleware('module.permission:audit,update');

    // Audit Firm Auditors (personnel roster, nested under an Audit Firm)
    Route::get('audit-firm/{auditFirm}/auditors', [AuditFirmAuditorController::class, 'index'])->name('audit-firm-auditor.index')->middleware('module.permission:audit-firm,view');
    Route::post('audit-firm/{auditFirm}/auditors', [AuditFirmAuditorController::class, 'store'])->name('audit-firm-auditor.store')->middleware('module.permission:audit-firm,update');
    Route::put('audit-firm-auditor/{auditFirmAuditor}', [AuditFirmAuditorController::class, 'update'])->name('audit-firm-auditor.update')->middleware('module.permission:audit-firm,update');
    Route::delete('audit-firm-auditor/{auditFirmAuditor}', [AuditFirmAuditorController::class, 'destroy'])->name('audit-firm-auditor.destroy')->middleware('module.permission:audit-firm,delete');
    Route::delete('audit-firm-auditor/{auditFirmAuditor}/media/{mediaId}', [AuditFirmAuditorController::class, 'deleteMedia'])->name('audit-firm-auditor.delete-media')->middleware('module.permission:audit-firm,delete');

    // Audit Checklist Questions (nested under a Checklist Template)
    Route::post('audit-checklist-template/{auditChecklistTemplate}/questions', [AuditChecklistQuestionController::class, 'store'])->name('audit-checklist-question.store')->middleware('module.permission:audit-checklist-template,update');
    Route::put('audit-checklist-question/{auditChecklistQuestion}', [AuditChecklistQuestionController::class, 'update'])->name('audit-checklist-question.update')->middleware('module.permission:audit-checklist-template,update');
    Route::delete('audit-checklist-question/{auditChecklistQuestion}', [AuditChecklistQuestionController::class, 'destroy'])->name('audit-checklist-question.destroy')->middleware('module.permission:audit-checklist-template,delete');

    // Attach a Checklist to an existing Audit + answer its questions
    Route::post('audit/{audit}/checklists', [AuditChecklistController::class, 'store'])->name('audit-checklist.store')->middleware('module.permission:audit,update');
    Route::put('audit/{audit}/answers', [AuditChecklistAnswerController::class, 'updateMany'])->name('audit-checklist-answer.update-many')->middleware('module.permission:audit,update');
    Route::put('audit-checklist-answer/{auditChecklistAnswer}', [AuditChecklistAnswerController::class, 'update'])->name('audit-checklist-answer.update')->middleware('module.permission:audit,update');

    // Printable / downloadable checklist views
    Route::get('audit-checklist-template/{auditChecklistTemplate}/print', [AuditChecklistPrintController::class, 'template'])->name('audit-checklist-template.print')->middleware('module.permission:audit-checklist-template,view');
    Route::get('audit-checklist/{auditChecklist}/print', [AuditChecklistPrintController::class, 'checklist'])->name('audit-checklist.print')->middleware('module.permission:audit,view');

    // Risk Workflow (close)
    Route::post('risk/{risk}/close', [RiskWorkflowController::class, 'close'])->name('risk.close')->middleware('module.permission:risk,update');

    // Risk Controls (mitigation actions, nested under a Risk)
    Route::post('risk/{risk}/controls', [RiskControlController::class, 'store'])->name('risk-control.store')->middleware('module.permission:risk,update');
    Route::put('risk-control/{riskControl}', [RiskControlController::class, 'update'])->name('risk-control.update')->middleware('module.permission:risk,update');
    Route::delete('risk-control/{riskControl}', [RiskControlController::class, 'destroy'])->name('risk-control.destroy')->middleware('module.permission:risk,delete');

    // Risk Reviews (reassessment log, nested under a Risk)
    Route::post('risk/{risk}/reviews', [RiskReviewController::class, 'store'])->name('risk-review.store')->middleware('module.permission:risk,update');
    Route::put('risk-review/{riskReview}', [RiskReviewController::class, 'update'])->name('risk-review.update')->middleware('module.permission:risk,update');

    // Customer Complaint Workflow (acknowledge / resolve / close / reopen)
    Route::post('customer-complaint/{customerComplaint}/acknowledge', [CustomerComplaintWorkflowController::class, 'acknowledge'])->name('customer-complaint.acknowledge')->middleware('module.permission:customer-complaint,update');
    Route::post('customer-complaint/{customerComplaint}/resolve', [CustomerComplaintWorkflowController::class, 'resolve'])->name('customer-complaint.resolve')->middleware('module.permission:customer-complaint,update');
    Route::post('customer-complaint/{customerComplaint}/close', [CustomerComplaintWorkflowController::class, 'close'])->name('customer-complaint.close')->middleware('module.permission:customer-complaint,update');
    Route::post('customer-complaint/{customerComplaint}/reopen', [CustomerComplaintWorkflowController::class, 'reopen'])->name('customer-complaint.reopen')->middleware('module.permission:customer-complaint,update');

    // Customer Complaint Report Templates (saved user-defined chart configs)
    Route::post('customer-complaint-report-template', [CustomerComplaintAnalyticsController::class, 'store'])->name('customer-complaint-report-template.store')->middleware('module.permission:customer-complaint-analytics,update');
    Route::put('customer-complaint-report-template/{customerComplaintReportTemplate}', [CustomerComplaintAnalyticsController::class, 'update'])->name('customer-complaint-report-template.update')->middleware('module.permission:customer-complaint-analytics,update');
    Route::delete('customer-complaint-report-template/{customerComplaintReportTemplate}', [CustomerComplaintAnalyticsController::class, 'destroy'])->name('customer-complaint-report-template.destroy')->middleware('module.permission:customer-complaint-analytics,delete');

    // Continuous Improvement Hub (summary dashboard)
    Route::get('continuous-improvement', [ContinuousImprovementController::class, 'index'])->name('continuous-improvement.index')->middleware('module.permission:continuous-improvement,view');

    // Kaizen Suggestion Workflow (review / approve / reject / start / implement / close)
    Route::post('kaizen-suggestion/{kaizenSuggestion}/mark-under-review', [KaizenWorkflowController::class, 'markUnderReview'])->name('kaizen-suggestion.mark-under-review')->middleware('module.permission:kaizen-suggestion,update');
    Route::post('kaizen-suggestion/{kaizenSuggestion}/approve', [KaizenWorkflowController::class, 'approve'])->name('kaizen-suggestion.approve')->middleware('module.permission:kaizen-suggestion,update');
    Route::post('kaizen-suggestion/{kaizenSuggestion}/reject', [KaizenWorkflowController::class, 'reject'])->name('kaizen-suggestion.reject')->middleware('module.permission:kaizen-suggestion,update');
    Route::post('kaizen-suggestion/{kaizenSuggestion}/start', [KaizenWorkflowController::class, 'start'])->name('kaizen-suggestion.start')->middleware('module.permission:kaizen-suggestion,update');
    Route::post('kaizen-suggestion/{kaizenSuggestion}/implement', [KaizenWorkflowController::class, 'implement'])->name('kaizen-suggestion.implement')->middleware('module.permission:kaizen-suggestion,update');
    Route::post('kaizen-suggestion/{kaizenSuggestion}/close', [KaizenWorkflowController::class, 'close'])->name('kaizen-suggestion.close')->middleware('module.permission:kaizen-suggestion,update');

    // 5S Audit Findings (nested under a 5S Audit)
    Route::post('five-s-audit/{fiveSAudit}/findings', [FiveSAuditFindingController::class, 'store'])->name('five-s-audit-finding.store')->middleware('module.permission:five-s-audit,update');
    Route::put('five-s-audit-finding/{fiveSAuditFinding}', [FiveSAuditFindingController::class, 'update'])->name('five-s-audit-finding.update')->middleware('module.permission:five-s-audit,update');
    Route::post('five-s-audit-finding/{fiveSAuditFinding}/resolve', [FiveSAuditFindingController::class, 'resolve'])->name('five-s-audit-finding.resolve')->middleware('module.permission:five-s-audit,update');
    Route::delete('five-s-audit-finding/{fiveSAuditFinding}', [FiveSAuditFindingController::class, 'destroy'])->name('five-s-audit-finding.destroy')->middleware('module.permission:five-s-audit,delete');

    // Gemba Walk Findings (nested under a Gemba Walk)
    Route::post('gemba-walk/{gembaWalk}/findings', [GembaWalkFindingController::class, 'store'])->name('gemba-walk-finding.store')->middleware('module.permission:gemba-walk,update');
    Route::put('gemba-walk-finding/{gembaWalkFinding}', [GembaWalkFindingController::class, 'update'])->name('gemba-walk-finding.update')->middleware('module.permission:gemba-walk,update');
    Route::post('gemba-walk-finding/{gembaWalkFinding}/resolve', [GembaWalkFindingController::class, 'resolve'])->name('gemba-walk-finding.resolve')->middleware('module.permission:gemba-walk,update');
    Route::delete('gemba-walk-finding/{gembaWalkFinding}', [GembaWalkFindingController::class, 'destroy'])->name('gemba-walk-finding.destroy')->middleware('module.permission:gemba-walk,delete');

    /* Warehouse Setting Pages */
    Route::resource('warehouse-type', WarehouseTypeController::class)->middleware('module.permission:warehouse-type');

    /* Measurement Device Management Pages */
    Route::get('measurement-device/{measurementDevice}/device-info', [DeviceInfoController::class, 'index'])->name('measurement-device-info.index')->middleware('module.permission:measurement-device,view');
    Route::get('measurement-device/{measurementDevice}/calibration-tasks', [CalibrationTaskController::class, 'index'])->name('measurement-device-calibrations.index')->middleware('module.permission:measurement-device,view');
    Route::get('measurement-device/{measurementDevice}/device-actions', [DeviceActionController::class, 'index'])->name('measurement-device-actions.index')->middleware('module.permission:measurement-device,view');

    /* Measurement Device Workflow (decommission / reactivate) */
    Route::post('measurement-device/{measurementDevice}/decommission', [MeasurementDeviceWorkflowController::class, 'decommission'])->name('measurement-device.decommission')->middleware('module.permission:measurement-device,update');
    Route::post('measurement-device/{measurementDevice}/reactivate', [MeasurementDeviceWorkflowController::class, 'reactivate'])->name('measurement-device.reactivate')->middleware('module.permission:measurement-device,update');
    Route::delete('calibration-technician/{calibrationTechnician}/media/{mediaId}', [CalibrationTechnicianController::class, 'deleteMedia'])->name('calibration-technician.delete-media')->middleware('module.permission:calibration-technician,delete');
    Route::get('measurement-device-calibration/{measurementDeviceCalibration}/report', [MeasurementDeviceCalibrationTaskController::class, 'report'])->name('measurement-device-calibration.report')->middleware('module.permission:measurement-device-calibration,view');
    /* Vehicle Setting Pages */
    Route::resource('vehicle-type', VehicleTypeController::class)->middleware('module.permission:vehicle-type');
    Route::resource('vehicle-status', VehicleStatusController::class)->middleware('module.permission:vehicle-status');

    /* Competency Matrix: Area <-> Equipment linking + operator authorizations
       (Device/Machine/MeasurementDevice) — permission-checked inside the
       controllers themselves since {equipmentType} is only known at runtime. */
    Route::put('equipment/{equipmentType}/{equipmentId}/areas', [EquipmentAreaController::class, 'update'])->name('equipment-area.update');
    Route::post('equipment/{equipmentType}/{equipmentId}/operator-authorizations', [EquipmentOperatorAuthorizationController::class, 'store'])->name('equipment-operator-authorization.store');
    Route::put('equipment/{equipmentType}/{equipmentId}/operator-authorizations/{authorization}', [EquipmentOperatorAuthorizationController::class, 'update'])->name('equipment-operator-authorization.update');
    Route::delete('equipment/{equipmentType}/{equipmentId}/operator-authorizations/{authorization}', [EquipmentOperatorAuthorizationController::class, 'destroy'])->name('equipment-operator-authorization.destroy');
});

// Test Route
Route::get('test', function () {
    return Inertia::render('Test');
})->name('route');
