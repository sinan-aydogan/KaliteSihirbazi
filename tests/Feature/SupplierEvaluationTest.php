<?php

use App\Enums\CapaStatus;
use App\Enums\Supplier\SupplierApprovalStatus;
use App\Models\AuditLog;
use App\Models\Capa;
use App\Models\Notification\NotificationMessage;
use App\Models\Problem;
use App\Models\Supplier;
use App\Models\SupplierEvaluation;
use App\Models\SupplierEvaluationCriterion;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Role;

function evalSupplier(array $attributes = []): Supplier
{
    return Supplier::create([
        'code' => 'TED-01',
        'name' => 'Anadolu Ambalaj',
        'is_active' => true,
        ...$attributes,
    ]);
}

function supplierProblem(User $author, ?Supplier $supplier = null, array $attributes = []): Problem
{
    return Problem::create([
        'title' => 'Hatalı koli baskısı',
        'description' => 'Gelen kolilerde baskı kaydı var.',
        'problem_source_type_id' => problemSourceTypeId('supplier'),
        'severity' => 'medium',
        'detected_by_id' => $author->id,
        'detected_date' => '2026-12-01',
        'supplier_id' => $supplier?->id,
        ...$attributes,
    ]);
}

/** @return list<array{criterion_id: int, score: int}> */
function allScores(int $score): array
{
    return SupplierEvaluationCriterion::where('is_active', true)->get()
        ->map(fn ($c) => ['criterion_id' => $c->id, 'score' => $score])->all();
}

test('new suppliers wait for evaluation and default criteria are in place', function () {
    $supplier = evalSupplier();

    expect($supplier->refresh()->approval_status)->toBe(SupplierApprovalStatus::Pending)
        ->and($supplier->evaluation_period_months)->toBe(12)
        ->and(SupplierEvaluationCriterion::where('is_active', true)->sum('weight'))->toBe(100);
});

test('an evaluation scores weighted criteria, grades the supplier and sets the next evaluation date', function () {
    $user = User::factory()->create();
    $supplier = evalSupplier();
    $criteria = SupplierEvaluationCriterion::orderBy('sort_order')->get();
    $quality = $criteria->firstWhere('name', 'Kalite');

    $scores = $criteria->map(fn ($c) => ['criterion_id' => $c->id, 'score' => $c->is($quality) ? 2 : 5, 'note' => null])->all();

    $this->actingAs($user)->post(route('supplier-evaluation.store', $supplier), [
        'period_start' => '2026-01-01',
        'period_end' => '2026-12-01',
        'evaluated_at' => '2026-12-10',
        'scores' => $scores,
        'notes' => 'Yıllık değerlendirme',
    ])->assertRedirect()->assertSessionHas('message.type', 'success');

    // Quality (weight 30) scored 2, the rest (70) scored 5: (30*2 + 70*5) / 100 * 20 = 82
    $evaluation = SupplierEvaluation::with('scores')->sole();
    expect((float) $evaluation->total_score)->toBe(82.0)
        ->and($evaluation->grade)->toBe('B')
        ->and($evaluation->decision)->toBe(SupplierApprovalStatus::Approved)
        ->and($evaluation->code)->toStartWith('TDG-')
        ->and($evaluation->scores)->toHaveCount($criteria->count())
        ->and($evaluation->scores->firstWhere('criterion_name', 'Kalite')->weight)->toBe(30)
        ->and($evaluation->metrics)->toHaveKeys(['nonconformities', 'returns', 'complaints', 'scars_total', 'scars_open']);

    $supplier->refresh();
    expect($supplier->approval_status)->toBe(SupplierApprovalStatus::Approved)
        ->and((float) $supplier->last_score)->toBe(82.0)
        ->and($supplier->last_grade)->toBe('B')
        ->and($supplier->next_evaluation_date->toDateString())->toBe('2027-12-10')
        ->and($supplier->approval_changed_by_id)->toBe($user->id);

    // The approval change is on the supplier's record history, with the evaluation under it
    expect(AuditLog::where('subject_type', Supplier::class)->where('subject_id', $supplier->id)->where('auditable_type', SupplierEvaluation::class)->exists())->toBeTrue()
        ->and(AuditLog::where('auditable_type', Supplier::class)->where('event', 'updated')->latest('id')->first()->new_values['approval_status'])->toBe('approved');
});

test('low scores suggest rejection and the evaluator can decide otherwise', function () {
    $user = User::factory()->create();
    $supplier = evalSupplier();

    $this->actingAs($user)->post(route('supplier-evaluation.store', $supplier), [
        'period_start' => '2026-01-01', 'period_end' => '2026-12-01', 'evaluated_at' => '2026-12-10',
        'scores' => allScores(2),
    ]);
    expect($supplier->refresh()->approval_status)->toBe(SupplierApprovalStatus::Rejected)
        ->and($supplier->last_grade)->toBe('D');

    $this->post(route('supplier-evaluation.store', $supplier), [
        'period_start' => '2026-01-01', 'period_end' => '2026-12-01', 'evaluated_at' => '2026-12-11',
        'scores' => allScores(2), 'decision' => 'conditional',
    ]);
    expect($supplier->refresh()->approval_status)->toBe(SupplierApprovalStatus::Conditional);
});

test('a criterion change does not alter past evaluations', function () {
    $user = User::factory()->create();
    $supplier = evalSupplier();
    $this->actingAs($user)->post(route('supplier-evaluation.store', $supplier), [
        'period_start' => '2026-01-01', 'period_end' => '2026-12-01', 'evaluated_at' => '2026-12-10',
        'scores' => allScores(4),
    ]);

    $quality = SupplierEvaluationCriterion::where('name', 'Kalite')->sole();
    $this->put(route('supplier-evaluation.criteria.update', $quality), ['name' => 'Ürün Kalitesi', 'weight' => 50, 'is_active' => true])->assertRedirect();
    $this->delete(route('supplier-evaluation.criteria.destroy', $quality))->assertRedirect();

    $row = SupplierEvaluation::sole()->scores()->where('criterion_name', 'Kalite')->sole();
    expect($row->weight)->toBe(30)->and($row->supplier_evaluation_criterion_id)->toBeNull();
});

test('a SCAR opens a supplier CAPA linked to the nonconformity, which moves to CAPA raised', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    $supplier = evalSupplier();
    $problem = supplierProblem($user);

    $this->post(route('supplier-evaluation.scar', $supplier), [
        'title' => 'Baskı hatası için düzeltici faaliyet',
        'responsible_id' => $user->id,
        'due_date' => '2026-12-31',
        'problem_id' => $problem->id,
    ])->assertRedirect()->assertSessionHas('message.type', 'success');

    $capa = Capa::sole();
    expect($capa->supplier_id)->toBe($supplier->id)
        ->and($capa->problem_id)->toBe($problem->id)
        ->and($capa->status)->toBe(CapaStatus::Open)
        ->and($capa->capaSourceType->key)->toBe('supplier_scar')
        ->and($capa->description)->toBe('Baskı hatası için düzeltici faaliyet')
        ->and($problem->refresh()->supplier_id)->toBe($supplier->id)
        ->and($problem->status->value)->toBe('capa_raised');

    // A nonconformity of another supplier cannot be used
    $other = evalSupplier(['code' => 'TED-02', 'name' => 'Başka Firma']);
    $this->post(route('supplier-evaluation.scar', $other), [
        'title' => 'X', 'responsible_id' => $user->id, 'due_date' => '2026-12-31', 'problem_id' => $problem->id,
    ])->assertSessionHas('message.type', 'danger');
    expect(Capa::count())->toBe(1);
});

test('a return to supplier disposition needs a supplier and counts in the supplier performance', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    $supplier = evalSupplier();
    $problem = supplierProblem($user);

    $this->post(route('problem.disposition', $problem), ['disposition' => 'return_to_supplier'])
        ->assertSessionHasErrors('supplier_id');
    expect($problem->refresh()->disposition)->toBeNull();

    $this->post(route('problem.disposition', $problem), ['disposition' => 'return_to_supplier', 'supplier_id' => $supplier->id])
        ->assertSessionHasNoErrors();
    expect($problem->refresh()->supplier_id)->toBe($supplier->id);

    $this->get(route('supplier.show', $supplier))->assertInertia(fn ($page) => $page
        ->component('Modules/BusinessManagement/Supplier/ShowPage')
        ->where('metrics.nonconformities', 1)
        ->where('metrics.returns', 1)
        ->has('supplier.problems', 1)
        ->has('criteria', 6));
});

test('suppliers with records cannot be deleted and the list filters by approval status', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    $approved = evalSupplier(['approval_status' => 'approved']);
    evalSupplier(['code' => 'TED-02', 'name' => 'Bekleyen']);
    supplierProblem($user, $approved);

    $this->delete(route('supplier.destroy', $approved))->assertSessionHas('message.type', 'danger');
    expect(Supplier::count())->toBe(2);

    $this->get(route('supplier.index', ['approval_status' => 'approved']))->assertInertia(fn ($page) => $page
        ->has('tableData.data', 1)
        ->where('tableData.data.0.name', 'Anadolu Ambalaj'));
});

test('quality managers are reminded of due supplier evaluations', function () {
    Notification::fake();
    $manager = User::factory()->create();
    $manager->assignRole(Role::firstOrCreate(['name' => 'Kalite Yöneticisi', 'guard_name' => 'web']));
    evalSupplier(['next_evaluation_date' => today()->addDays(5)]);
    evalSupplier(['code' => 'TED-02', 'name' => 'Uzak', 'next_evaluation_date' => today()->addDays(60)]);

    $this->artisan('qms:scan-due-dates')->assertSuccessful();

    $message = NotificationMessage::sole();
    expect($message->title)->toContain('Anadolu Ambalaj')
        ->and($message->recipients()->pluck('user_id')->all())->toBe([$manager->id]);
});

test('evaluating and requesting SCARs needs the supplier evaluation permission', function () {
    config(['permission_modules.enforced' => true]);
    $this->seed(PermissionSeeder::class);
    $supplier = evalSupplier();
    $viewer = User::factory()->create();
    $viewer->givePermissionTo('supplier.view');

    $this->actingAs($viewer)->get(route('supplier.show', $supplier))->assertOk();
    $this->post(route('supplier-evaluation.store', $supplier), [])->assertForbidden();
    $this->post(route('supplier-evaluation.scar', $supplier), [])->assertForbidden();
    $this->get(route('supplier-evaluation.criteria'))->assertForbidden();

    $viewer->givePermissionTo(['supplier-evaluation.view', 'supplier-evaluation.create']);
    $this->get(route('supplier-evaluation.criteria'))->assertOk();
    $this->post(route('supplier-evaluation.store', $supplier), [])->assertSessionHasErrors('scores');
});
