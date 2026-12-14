<?php

namespace Database\Seeders;

use App\Enums\DateFormat;
use App\Enums\TimeFormat;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            /* Document Settings */
            [
                'code' => 'document_naming_rule',
                'module' => 'document',
                'type' => 'string',
                'value' => 'auto',
            ],
            [
                'code' => 'document_allowed_file_types',
                'module' => 'document',
                'type' => 'json',
                'value' => json_encode(['pdf', 'doc', 'docx', 'xls', 'xlsx']),
            ],
            [
                'code' => 'document_max_file_size',
                'module' => 'document',
                'type' => 'json',
                'value' => json_encode(['size' => 10, 'unit' => 'MB']),
            ],
            /* Global Settings */
            [
                'code' => 'global_date_format',
                'module' => 'global',
                'type' => 'string',
                'value' => DateFormat::DMY_DOT->value,
            ],
            [
                'code' => 'global_time_format',
                'module' => 'global',
                'type' => 'string',
                'value' => TimeFormat::H24->value,
            ],
            [
                'code' => 'app_name',
                'module' => 'global',
                'type' => 'string',
                'value' => config('app.name', 'Kalite Sihirbazı'),
            ],
            [
                'code' => 'app_name_show_in_title',
                'module' => 'global',
                'type' => 'json',
                'value' => json_encode(true),
            ],
            /* Education Settings */
            [
                'code' => 'education_allowed_file_types',
                'module' => 'education',
                'type' => 'json',
                'value' => json_encode(['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png']),
            ],
            [
                'code' => 'education_max_file_size',
                'module' => 'education',
                'type' => 'json',
                'value' => json_encode(['size' => 10, 'unit' => 'MB']),
            ],
            /* Audit Settings */
            [
                'code' => 'audit_external_requires_internal_first',
                'module' => 'audit',
                'type' => 'json',
                'value' => json_encode(false),
            ],
            [
                'code' => 'audit_internal_prerequisite_window_days',
                'module' => 'audit',
                'type' => 'json',
                'value' => json_encode(365),
            ],

            /* Risk Settings */
            [
                'code' => 'risk_review_required_on_realization',
                'module' => 'risk',
                'type' => 'json',
                'value' => json_encode(true),
            ],
            [
                'code' => 'risk_score_thresholds',
                'module' => 'risk',
                'type' => 'json',
                'value' => json_encode(['medium' => 6, 'high' => 12, 'critical' => 20]),
            ],

            /* Customer Complaint Settings */
            [
                'code' => 'complaint_response_sla_days',
                'module' => 'customer_complaint',
                'type' => 'json',
                'value' => json_encode(3),
            ],

            /* Measurement Device Settings */
            [
                'code' => 'calibration_reminder_days',
                'module' => 'measurement_device',
                'type' => 'json',
                'value' => json_encode(30),
            ],
        ];

        foreach ($settings as $s) {
            Setting::updateOrCreate(
                ['code' => $s['code']],
                ['module' => $s['module'], 'type' => $s['type'], 'value' => $s['value']]
            );
        }
    }
}
