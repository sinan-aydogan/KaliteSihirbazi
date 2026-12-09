<?php

use App\Models\CapaSourceType;
use App\Support\Audit\AuditContext;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Supplier evaluation and the approved supplier list (ISO 9001 8.4):
 * approval status on the supplier, weighted criteria, periodic evaluations
 * with per-criterion scores, and links from nonconformities and CAPAs
 * (SCAR = corrective action requested from the supplier).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            $table->string('approval_status', 20)->default('pending')->after('is_active');
            $table->text('approval_note')->nullable()->after('approval_status');
            $table->timestamp('approval_changed_at')->nullable()->after('approval_note');
            $table->foreignId('approval_changed_by_id')->nullable()->after('approval_changed_at')->constrained('users')->nullOnDelete();
            $table->unsignedSmallInteger('evaluation_period_months')->default(12)->after('approval_changed_by_id');
            $table->date('next_evaluation_date')->nullable()->after('evaluation_period_months');
            $table->decimal('last_score', 5, 2)->nullable()->after('next_evaluation_date');
            $table->string('last_grade', 1)->nullable()->after('last_score');
            $table->index('approval_status');
        });

        Schema::create('supplier_evaluation_criteria', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('weight')->default(10);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('supplier_evaluations', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('supplier_id')->constrained()->cascadeOnDelete();
            $table->date('period_start');
            $table->date('period_end');
            $table->date('evaluated_at');
            $table->foreignId('evaluator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('total_score', 5, 2);
            $table->string('grade', 1);
            $table->string('decision', 20);
            $table->json('metrics')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['supplier_id', 'evaluated_at']);
        });

        Schema::create('supplier_evaluation_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_evaluation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('supplier_evaluation_criterion_id')->nullable()->constrained('supplier_evaluation_criteria')->nullOnDelete();
            // Copied so a past evaluation keeps its meaning if a criterion is renamed or reweighted
            $table->string('criterion_name');
            $table->unsignedSmallInteger('weight');
            $table->unsignedTinyInteger('score');
            $table->text('note')->nullable();
            $table->timestamps();
        });

        Schema::table('problems', function (Blueprint $table) {
            $table->foreignId('supplier_id')->nullable()->after('department_id')->constrained()->nullOnDelete();
        });

        Schema::table('capas', function (Blueprint $table) {
            $table->foreignId('supplier_id')->nullable()->after('problem_id')->constrained()->nullOnDelete();
        });

        AuditContext::withoutAuditing(function () {
            CapaSourceType::updateOrCreate(
                ['key' => 'supplier_scar'],
                ['name' => 'Tedarikçi DÖF Talebi (SCAR)', 'sort_order' => 6, 'is_protected' => true],
            );

            $now = now();
            DB::table('supplier_evaluation_criteria')->insert(collect([
                ['Kalite', 'Teslim edilen ürün/hizmetin şartlara uygunluğu; uygunsuzluk ve iade oranı.', 30],
                ['Zamanında teslimat', 'Siparişlerin istenen tarihte ve miktarda teslim edilmesi.', 25],
                ['Fiyat ve ödeme koşulları', 'Fiyatın piyasaya göre uygunluğu ve ödeme esnekliği.', 15],
                ['İletişim ve hizmet', 'Taleplere yanıt hızı, şikâyet ve DÖF taleplerine yaklaşım.', 10],
                ['Belgeler ve sistem', 'ISO 9001 vb. belgeler, kalite sertifikaları, analiz raporları.', 10],
                ['Çevre ve İSG', 'Çevre ve iş sağlığı güvenliği uygulamaları, yasal uyum.', 10],
            ])->map(fn ($c, $i) => [
                'name' => $c[0], 'description' => $c[1], 'weight' => $c[2], 'is_active' => true,
                'sort_order' => $i, 'created_at' => $now, 'updated_at' => $now,
            ])->all());
        });
    }

    public function down(): void
    {
        Schema::table('capas', fn (Blueprint $table) => $table->dropConstrainedForeignId('supplier_id'));
        Schema::table('problems', fn (Blueprint $table) => $table->dropConstrainedForeignId('supplier_id'));
        Schema::dropIfExists('supplier_evaluation_scores');
        Schema::dropIfExists('supplier_evaluations');
        Schema::dropIfExists('supplier_evaluation_criteria');
        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropIndex(['approval_status']);
            $table->dropConstrainedForeignId('approval_changed_by_id');
            $table->dropColumn(['approval_status', 'approval_note', 'approval_changed_at', 'evaluation_period_months', 'next_evaluation_date', 'last_score', 'last_grade']);
        });
        CapaSourceType::where('key', 'supplier_scar')->delete();
    }
};
