<?php

namespace App\Http\Controllers\HumanResources\JobApplication;

use App\Enums\FileSizeUnit;
use App\Enums\FileType;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\CustomFields\CustomFieldSchema;
use App\Services\Setting\SettingBulkUpdater;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Inertia\Inertia;
use Inertia\Response;

class JobApplicationSettingController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Modules/HumanResources/JobApplication/Setting/IndexPage');
    }

    /** File upload settings for CV and attachments. */
    public function general(): Response
    {
        return Inertia::render('Modules/HumanResources/JobApplication/Setting/GeneralSettingPage', [
            'settings' => Setting::whereIn('code', ['job_application_allowed_file_types', 'job_application_max_file_size'])->get(),
        ]);
    }

    public function update(Request $request, SettingBulkUpdater $settingBulkUpdater): RedirectResponse
    {
        $request->validate([
            'job_application_allowed_file_types.value' => ['sometimes', 'array', 'min:1'],
            'job_application_allowed_file_types.value.*' => [Rule::in(FileType::values())],
            'job_application_max_file_size.value.size' => ['sometimes', 'numeric', 'min:1'],
            'job_application_max_file_size.value.unit' => ['sometimes', new Enum(FileSizeUnit::class)],
        ]);

        $settingBulkUpdater->update($request->only(['job_application_allowed_file_types', 'job_application_max_file_size']));

        session()->flash('message', ['type' => 'success', 'content' => __('messages.jobApplication.settingsUpdated')]);

        return redirect()->back();
    }

    /** Designer of the extra fields on the application form. */
    public function customFields(CustomFieldSchema $schema): Response
    {
        return Inertia::render('Modules/HumanResources/JobApplication/Setting/CustomFieldsPage', [
            'fields' => $schema->fields('job_application_custom_fields'),
        ]);
    }

    public function updateCustomFields(Request $request, CustomFieldSchema $schema): RedirectResponse
    {
        $data = $request->validate($schema->designRules());
        $fields = $schema->normalize($data['fields']);

        Setting::updateOrCreate(['code' => 'job_application_custom_fields'], [
            'module' => 'job-application',
            'type' => 'json',
            'value' => json_encode($fields),
        ]);

        session()->flash('message', ['type' => 'success', 'content' => __('messages.jobApplication.customFieldsUpdated')]);

        return redirect()->back();
    }
}
