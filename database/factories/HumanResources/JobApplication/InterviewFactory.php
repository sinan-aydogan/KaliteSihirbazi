<?php

namespace Database\Factories\HumanResources\JobApplication;

use App\Enums\InterviewStatus;
use App\Models\HumanResources\JobApplication\Interview;
use App\Models\HumanResources\JobApplication\JobApplication;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Interview> */
class InterviewFactory extends Factory
{
    protected $model = Interview::class;

    public function definition(): array
    {
        return [
            'job_application_id' => JobApplication::factory(),
            'scheduled_at' => now()->addDays(2),
            'status' => InterviewStatus::Scheduled,
        ];
    }
}
