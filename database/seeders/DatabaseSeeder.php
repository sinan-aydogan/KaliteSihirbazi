<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use App\Support\Audit\AuditContext;
use Database\Seeders\Audit\AuditChecklistTemplateSeeder;
use Database\Seeders\Audit\AuditDefinitionSeeder;
use Database\Seeders\BusinessManagement\Vehicle\VehicleStatusSeeder;
use Database\Seeders\BusinessManagement\Vehicle\VehicleTypeSeeder;
use Database\Seeders\Capa\CapaProblemDemoSeeder;
use Database\Seeders\CustomerComplaint\CustomerComplaintDemoSeeder;
use Database\Seeders\Document\DocumentTypeSeeder;
use Database\Seeders\HumanResources\Education\EducationSeeder;
use Database\Seeders\HumanResources\JobDescription\JobDescriptionSeeder;
use Database\Seeders\MeasurementDevice\Calibration\CalibrationFirmSeeder;
use Database\Seeders\MeasurementDevice\MeasurementDeviceSeeder;
use Database\Seeders\MeasurementDevice\MeasurementDeviceTypeSeeder;
use Database\Seeders\Risk\RiskDefinitionSeeder;
use Database\Seeders\Risk\RiskDemoSeeder;
use Database\Seeders\Warehouse\WarehouseSeeder;
use Database\Seeders\Warehouse\WarehouseTypeSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Demo / initial data is not a user change: keep it out of the audit trail
        AuditContext::withoutAuditing(fn () => $this->seedDatabase());
    }

    private function seedDatabase(): void
    {
        User::factory(100)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([
            RoleSeeder::class,
            AdminSeeder::class,
            PermissionSeeder::class,
            ModuleSeeder::class,
            DepartmentSeeder::class,
            WarehouseTypeSeeder::class,
            WarehouseSeeder::class,
            SupplierTypeSeeder::class,
            SupplierTagSeeder::class,
            JobDescriptionSeeder::class,
            MeasurementDeviceTypeSeeder::class,
            MeasurementDeviceSeeder::class,
            CalibrationFirmSeeder::class,
            DocumentTypeSeeder::class,
            SettingSeeder::class,
            VehicleStatusSeeder::class,
            VehicleTypeSeeder::class,
            // Education Module Seeders
            EducationTypeSeeder::class,
            EducationInstructorSeeder::class,
            EducationSeeder::class,
            // Problem / CAPA Source Type Definitions
            SourceTypeDefinitionSeeder::class,
            // CAPA / Problem Demo Data
            CapaProblemDemoSeeder::class,
            // Audit Module Definitions
            AuditDefinitionSeeder::class,
            AuditChecklistTemplateSeeder::class,
            // Risk Module Definitions
            RiskDefinitionSeeder::class,
            RiskDemoSeeder::class,
            // Customer Complaints Module
            CustomerSeeder::class,
            CustomerComplaintDemoSeeder::class,
            // AI Agent Management
            AiAgentSeeder::class,
        ]);
    }
}
