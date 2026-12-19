<?php

namespace Database\Factories\HumanResources\JobPosting;

use App\Enums\JobPostingStatus;
use App\Models\HumanResources\JobDescription\JobDescription;
use App\Models\HumanResources\JobPosting\JobPosting;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<JobPosting> */
class JobPostingFactory extends Factory
{
    protected $model = JobPosting::class;

    public function definition(): array
    {
        return [
            'title' => fake()->jobTitle(),
            'job_description_id' => fn () => JobDescription::create([
                'code' => 'JD-'.fake()->unique()->numerify('####'), 'name' => fake()->jobTitle(),
                'responsibilities' => [], 'powers' => [], 'requirements' => [], 'skills' => [], 'working_conditions' => [],
                'working_tools' => [], 'working_hours' => [], 'overtime_status' => [], 'travel_status' => [],
            ])->id,
            'status' => JobPostingStatus::Open,
            'headcount' => 1,
        ];
    }
}
