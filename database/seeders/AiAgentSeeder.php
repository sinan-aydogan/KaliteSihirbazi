<?php

namespace Database\Seeders;

use App\Models\AiAgent;
use App\Services\Ai\DefaultAgentCatalog;
use Illuminate\Database\Seeder;

class AiAgentSeeder extends Seeder
{
    public function run(): void
    {
        foreach (DefaultAgentCatalog::DEFINITIONS as $agent) {
            AiAgent::updateOrCreate(['code' => $agent['code']], $agent);
        }
    }
}
