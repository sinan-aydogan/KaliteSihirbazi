<?php

use App\Models\Setting;
use App\Support\RoleTemplates;
use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** @var array<string, list<array<string, mixed>>> */
    private function lookups(): array
    {
        return [
            'interview_types' => [
                ['key' => 'face_to_face', 'name' => 'Yüz Yüze'],
                ['key' => 'phone', 'name' => 'Telefon'],
                ['key' => 'online', 'name' => 'Online'],
            ],
            'interview_invitation_methods' => [
                ['key' => 'phone', 'name' => 'Telefon', 'channel' => null],
                ['key' => 'email', 'name' => 'E-posta', 'channel' => 'mail'],
                ['key' => 'sms', 'name' => 'SMS', 'channel' => 'sms'],
                ['key' => 'whatsapp', 'name' => 'WhatsApp', 'channel' => null],
            ],
            'job_application_sources' => [
                ['key' => 'career_site', 'name' => 'Kariyer Sitesi'],
                ['key' => 'direct', 'name' => 'Doğrudan Başvuru'],
                ['key' => 'agency', 'name' => 'İK Danışmanlık Firması'],
                ['key' => 'social_media', 'name' => 'Sosyal Medya'],
            ],
            'interview_outcome_reasons' => [
                ['key' => 'not_suitable', 'name' => 'Pozisyona Uygun Değil'],
                ['key' => 'salary_expectation', 'name' => 'Maaş Beklentisi Uyuşmadı'],
                ['key' => 'candidate_declined', 'name' => 'Aday Vazgeçti'],
                ['key' => 'other_candidate', 'name' => 'Başka Aday Tercih Edildi'],
            ],
        ];
    }

    public function up(): void
    {
        foreach (array_keys($this->lookups()) as $name) {
            Schema::create($name, function (Blueprint $table) use ($name) {
                $table->id();
                $table->string('key')->unique();
                $table->string('name');
                if ($name === 'interview_invitation_methods') {
                    // mail | sms: the invitation is really sent to the candidate; null: only recorded
                    $table->string('channel', 10)->nullable();
                }
                $table->boolean('is_protected')->default(false);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('position_applied', 150);
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignId('source_id')->nullable()->constrained('job_application_sources')->nullOnDelete();
            $table->foreignId('referrer_employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->date('application_date');
            $table->string('status', 20)->default('new')->index();
            $table->date('birth_date')->nullable();
            $table->string('education_level', 100)->nullable();
            $table->decimal('experience_years', 4, 1)->nullable();
            $table->decimal('expected_salary', 12, 2)->nullable();
            $table->text('notes')->nullable();
            $table->json('custom_values')->nullable();

            // KVKK: encrypted at rest; the *_hash columns (HMAC) only allow exact-match lookup
            $table->text('national_id')->nullable();
            $table->string('national_id_hash', 64)->nullable()->index();
            $table->text('phone')->nullable();
            $table->string('phone_hash', 64)->nullable()->index();
            $table->text('email')->nullable();
            $table->string('email_hash', 64)->nullable()->index();
            $table->text('address')->nullable();

            $table->foreignId('hired_employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('job_application_interviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_application_id')->constrained('job_applications')->cascadeOnDelete();
            $table->foreignId('interview_type_id')->nullable()->constrained('interview_types')->nullOnDelete();
            $table->foreignId('invitation_method_id')->nullable()->constrained('interview_invitation_methods')->nullOnDelete();
            $table->dateTime('scheduled_at')->nullable();
            $table->string('location', 255)->nullable();
            $table->string('status', 20)->default('scheduled')->index();
            $table->string('invitation_delivery', 20)->nullable();
            $table->text('notes')->nullable();
            $table->unsignedTinyInteger('rating')->nullable();
            $table->string('outcome', 20)->nullable();
            $table->foreignId('outcome_reason_id')->nullable()->constrained('interview_outcome_reasons')->nullOnDelete();
            $table->text('outcome_note')->nullable();
            $table->dateTime('concluded_at')->nullable();
            $table->foreignId('concluded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('invited_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('job_application_interview_interviewers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_application_interview_id')->constrained('job_application_interviews')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->unique(['job_application_interview_id', 'employee_id'], 'interview_interviewer_unique');
        });

        $now = now();
        foreach ($this->lookups() as $table => $rows) {
            DB::table($table)->insert(collect($rows)->values()->map(fn (array $row, int $i) => $row + [
                'is_protected' => true,
                'sort_order' => $i + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ])->all());
        }

        Setting::updateOrCreate(['code' => 'job_application_allowed_file_types'], [
            'module' => 'job-application', 'type' => 'json',
            'value' => json_encode(['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png']),
        ]);
        Setting::updateOrCreate(['code' => 'job_application_max_file_size'], [
            'module' => 'job-application', 'type' => 'json',
            'value' => json_encode(['size' => 10, 'unit' => 'MB']),
        ]);
        Setting::updateOrCreate(['code' => 'job_application_custom_fields'], [
            'module' => 'job-application', 'type' => 'json',
            'value' => json_encode([]),
        ]);

        app()['cache']->forget(config('permission.cache.key'));
        (new PermissionSeeder)->run();
        RoleTemplates::grantModules([
            'job-application', 'interview-type', 'interview-invitation-method',
            'job-application-source', 'interview-outcome-reason',
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('job_application_interview_interviewers');
        Schema::dropIfExists('job_application_interviews');
        Schema::dropIfExists('job_applications');
        foreach (array_keys($this->lookups()) as $table) {
            Schema::dropIfExists($table);
        }
        Setting::whereIn('code', [
            'job_application_allowed_file_types', 'job_application_max_file_size', 'job_application_custom_fields',
        ])->delete();
    }
};
