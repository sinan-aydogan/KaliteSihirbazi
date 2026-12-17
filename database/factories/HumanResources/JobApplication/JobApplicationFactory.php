<?php

namespace Database\Factories\HumanResources\JobApplication;

use App\Enums\JobApplicationStatus;
use App\Models\HumanResources\JobApplication\JobApplication;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<JobApplication> */
class JobApplicationFactory extends Factory
{
    protected $model = JobApplication::class;

    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'position_applied' => fake()->jobTitle(),
            'application_date' => now()->toDateString(),
            'status' => JobApplicationStatus::New,
            'national_id' => (string) fake()->numerify('###########'),
            'phone' => '05'.fake()->numerify('#########'),
            'email' => fake()->unique()->safeEmail(),
            'address' => fake()->address(),
        ];
    }
}
