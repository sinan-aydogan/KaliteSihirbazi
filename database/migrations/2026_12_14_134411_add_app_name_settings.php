<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Setting::updateOrCreate(
            ['code' => 'app_name'],
            ['module' => 'global', 'type' => 'string', 'value' => config('app.name', 'Kalite Sihirbazı')]
        );

        Setting::updateOrCreate(
            ['code' => 'app_name_show_in_title'],
            ['module' => 'global', 'type' => 'json', 'value' => json_encode(true)]
        );
    }

    public function down(): void
    {
        Setting::whereIn('code', ['app_name', 'app_name_show_in_title'])->delete();
    }
};
