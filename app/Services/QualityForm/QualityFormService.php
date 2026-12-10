<?php

namespace App\Services\QualityForm;

use App\Enums\Document\DocumentVersionStatus;
use App\Enums\QualityForm\FormFieldType;
use App\Enums\QualityForm\QualityFormVersionStatus;
use App\Models\Document\DocumentVersion;
use App\Models\QualityForm\QualityForm;
use App\Models\QualityForm\QualityFormVersion;
use App\Models\QualityForm\QualityMeasurement;
use App\Models\QualityForm\QualityPoint;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Form lifecycle. A form is always edited as a draft version; publishing it
 * requires the linked DMS document to have an approved revision, and records
 * that revision on the form version. The previous published version retires,
 * but stays attached to the measurements recorded with it.
 */
class QualityFormService
{
    public function __construct(
        private QualityFormSchema $schema,
        private QualityRuleEngine $rules,
        private QualityNonconformityService $nonconformities,
    ) {}

    /** @param  array<string, mixed>  $data */
    public function create(array $data, User $user): QualityForm
    {
        return DB::transaction(function () use ($data, $user) {
            $form = QualityForm::create([...$data, 'creator_id' => $user->id]);
            $form->versions()->create([
                'version' => 1,
                'status' => QualityFormVersionStatus::Draft,
                'fields' => [],
                'rules' => [],
                'created_by' => $user->id,
            ]);

            return $form;
        });
    }

    /** Returns the open draft, opening one from the published version if needed. */
    public function draft(QualityForm $form, User $user): QualityFormVersion
    {
        if ($draft = $form->draftVersion()->first()) {
            return $draft;
        }

        $source = $form->currentVersion;

        return $form->versions()->create([
            'version' => (int) $form->versions()->max('version') + 1,
            'status' => QualityFormVersionStatus::Draft,
            'fields' => $source->fields ?? [],
            'rules' => $source->rules ?? [],
            'created_by' => $user->id,
        ]);
    }

    /**
     * @param  array<int, array<string, mixed>>  $fields
     * @param  array<int, array<string, mixed>>  $rules
     */
    public function saveDraft(QualityFormVersion $version, array $fields, array $rules, ?string $changeNote): QualityFormVersion
    {
        if (! $version->isDraft()) {
            throw ValidationException::withMessages(['fields' => 'Yayınlanmış bir sürüm değiştirilemez; yeni sürüm açın.']);
        }

        $clean = $this->schema->normalize($fields, $rules);
        $version->update([...$clean, 'change_note' => $changeNote]);

        return $version;
    }

    public function publish(QualityFormVersion $version, User $user): QualityFormVersion
    {
        $form = $version->form;

        if (! $version->isDraft()) {
            throw ValidationException::withMessages(['version' => 'Bu sürüm zaten yayınlanmış.']);
        }
        if (! $version->fields) {
            throw ValidationException::withMessages(['version' => 'Yayınlamadan önce forma en az bir alan ekleyin.']);
        }

        $documentVersion = DocumentVersion::query()
            ->where('document_id', $form->document_id)
            ->where('status', DocumentVersionStatus::Approved)
            ->latest('version')
            ->first();

        if (! $documentVersion) {
            throw ValidationException::withMessages([
                'version' => "Bağlı doküman ({$form->document->code}) için onaylı bir revizyon yok. Form, doküman onaylandıktan sonra yayınlanabilir.",
            ]);
        }

        return DB::transaction(function () use ($form, $version, $user, $documentVersion) {
            $form->versions()
                ->where('status', QualityFormVersionStatus::Published)
                ->update(['status' => QualityFormVersionStatus::Retired, 'retired_at' => now()]);

            $version->update([
                'status' => QualityFormVersionStatus::Published,
                'document_version_id' => $documentVersion->id,
                'published_by' => $user->id,
                'published_at' => now(),
            ]);

            $form->update(['current_version_id' => $version->id]);

            return $version;
        });
    }

    /**
     * Saves one filled-in form, judges it, and fires its rules.
     *
     * @param  array<string, mixed>  $input
     */
    public function record(QualityPoint $point, QualityForm $form, User $user, array $input, ?string $note): QualityMeasurement
    {
        $version = $form->currentVersion;
        $values = $this->schema->castValues($version, $input);
        ['evaluations' => $evaluations, 'status' => $status] = $this->schema->evaluate($version, $values);
        $triggered = $this->rules->evaluate($version->rules, $values, $evaluations);

        // The first lot field names the lot the measurement belongs to
        $lotField = collect($version->fields)->firstWhere('type', FormFieldType::Lot->value);

        $measurement = QualityMeasurement::create([
            'quality_point_id' => $point->id,
            'quality_form_id' => $form->id,
            'quality_form_version_id' => $version->id,
            'user_id' => $user->id,
            'values' => $values,
            'evaluations' => $evaluations,
            'triggered_rules' => $triggered,
            'status' => $status,
            'note' => $note,
            'lot_number' => $lotField ? $values[$lotField['key']] : null,
            'measured_at' => now(),
        ]);

        if ($triggered) {
            $this->rules->notify($measurement);
        }

        if (collect($triggered)->contains(fn (array $rule) => $rule['open_problem'] ?? false)) {
            $this->nonconformities->open($measurement, $user);
        }

        return $measurement;
    }
}
