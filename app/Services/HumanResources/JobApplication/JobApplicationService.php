<?php

namespace App\Services\HumanResources\JobApplication;

use App\Models\HumanResources\JobApplication\JobApplication;
use App\Models\HumanResources\JobDescription\JobDescription;
use App\Models\HumanResources\JobPosting\JobPosting;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;

class JobApplicationService
{
    /**
     * @param  array<string, mixed>  $data  validated application fields
     * @param  array<string, list<UploadedFile>>  $files  media collection => files
     */
    public function create(array $data, User $by, array $files = []): JobApplication
    {
        $application = JobApplication::create([...$this->withPosition($data), 'created_by' => $by->id]);
        $this->attach($application, $files);

        return $application;
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, list<UploadedFile>>  $files
     */
    public function update(JobApplication $application, array $data, array $files = []): JobApplication
    {
        $application->update($this->withPosition($data));
        $this->attach($application, $files);

        return $application;
    }

    /**
     * Earlier applications of the same person (exact match on TCKN, phone or
     * e-mail, through the hash columns; the values themselves are encrypted).
     *
     * @param  array{national_id?: ?string, phone?: ?string, email?: ?string}  $identity
     * @return Collection<int, JobApplication>
     */
    public function duplicatesOf(array $identity, ?int $exceptId = null): Collection
    {
        $hashes = collect(['national_id', 'phone', 'email'])
            ->mapWithKeys(fn (string $field) => [$field => JobApplication::hashValue($field, $identity[$field] ?? null)])
            ->filter();

        if ($hashes->isEmpty()) {
            return new Collection;
        }

        return JobApplication::query()
            ->when($exceptId, fn ($q) => $q->whereKeyNot($exceptId))
            ->where(function ($q) use ($hashes) {
                foreach ($hashes as $field => $hash) {
                    $q->orWhere($field.'_hash', $hash);
                }
            })
            ->get(['id', 'code', 'first_name', 'last_name', 'position_applied', 'application_date', 'status']);
    }

    /**
     * A position picked from the job descriptions takes the description's name;
     * without one, the typed text stays.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function withPosition(array $data): array
    {
        // An application to a job posting is for that posting's position, whatever else was sent
        $posting = ! empty($data['job_posting_id']) ? JobPosting::query()->find($data['job_posting_id']) : null;
        if ($posting instanceof JobPosting) {
            $data['job_description_id'] = $posting->job_description_id;
            $data['department_id'] ??= $posting->department_id;
        } else {
            $data['job_posting_id'] = null;
        }

        $description = ! empty($data['job_description_id']) ? JobDescription::query()->find($data['job_description_id']) : null;
        $description = $description instanceof JobDescription ? $description : null;

        return $description
            ? [...$data, 'position_applied' => $description->name]
            : [...$data, 'job_description_id' => null];
    }

    /** @param  array<string, list<UploadedFile>>  $files */
    private function attach(JobApplication $application, array $files): void
    {
        foreach ($files as $collection => $uploads) {
            foreach ($uploads as $upload) {
                $application->addMedia($upload)->toMediaCollection($collection);
            }
        }
    }
}
