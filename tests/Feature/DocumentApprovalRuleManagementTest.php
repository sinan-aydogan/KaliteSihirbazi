<?php

use App\Enums\Document\DocumentAuthorityRole;
use App\Models\Department;
use App\Models\Document\Document;
use App\Models\Document\DocumentApprovalRule;
use App\Models\Document\DocumentCriteriaSet;
use App\Models\Document\DocumentType;
use App\Models\Document\DocumentTypeAuthority;
use App\Models\User;
use App\Services\Document\Ai\DocumentAiReview;
use App\Services\Document\Ai\DocumentAiSettings;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Facades\Cache;

beforeEach(function () {
    Cache::flush();
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);
    $this->admin = User::factory()->create();
    $this->admin->assignRole('Sistem Yöneticisi');
    $this->set = DocumentCriteriaSet::create(['name' => 'SOP', 'pass_score' => 80]);
    $this->type = DocumentType::create(['code' => 'PR', 'name' => 'Prosedür']);
});

function rulePayload(array $override = []): array
{
    return array_merge([
        'name' => 'Prosedür otomatik onay', 'document_type_id' => test()->type->id, 'document_criteria_set_id' => test()->set->id,
        'mode' => 'auto_approve', 'min_score' => 90, 'return_below' => 40, 'max_critical_findings' => 0, 'require_mandatory' => true,
        'only_revisions' => true, 'max_change_percent' => 20, 'min_human_approvals' => 2, 'priority' => 5, 'is_active' => true,
    ], $override);
}

it('creates, updates and deletes a rule set', function () {
    $this->actingAs($this->admin)->post(route('document-approval-rule.store'), rulePayload())->assertRedirect();

    $rule = DocumentApprovalRule::firstOrFail();
    expect($rule)->mode->toBe('auto_approve')->min_score->toBe(90)->created_by->toBe($this->admin->id);

    $this->actingAs($this->admin)->get(route('document-approval-rule.index'))
        ->assertInertia(fn ($page) => $page->component('Modules/Document/Setting/ApprovalRulePage')->has('rules', 1)->where('switches.auto_approval', false)->where('switches.scoring', true));

    $this->actingAs($this->admin)->put(route('document-approval-rule.update', $rule), rulePayload(['min_score' => 95, 'return_below' => null, 'max_change_percent' => null]))->assertRedirect();
    expect($rule->fresh())->min_score->toBe(95)->return_below->toBeNull();

    $this->actingAs($this->admin)->delete(route('document-approval-rule.destroy', $rule))->assertRedirect();
    expect(DocumentApprovalRule::count())->toBe(0);
});

it('validates the rule set', function () {
    $this->actingAs($this->admin)->post(route('document-approval-rule.store'), rulePayload(['mode' => 'yolo']))->assertSessionHasErrors('mode');
    $this->actingAs($this->admin)->post(route('document-approval-rule.store'), rulePayload(['min_score' => 0]))->assertSessionHasErrors('min_score');
    // the return limit must lie under the approval mark
    $this->actingAs($this->admin)->post(route('document-approval-rule.store'), rulePayload(['return_below' => 95]))->assertSessionHasErrors('return_below');
    $this->actingAs($this->admin)->post(route('document-approval-rule.store'), rulePayload(['document_criteria_set_id' => 999]))->assertSessionHasErrors('document_criteria_set_id');
    expect(DocumentApprovalRule::count())->toBe(0);
});

it('turns the switches, automatic approval being off until someone turns it on', function () {
    $settings = app(DocumentAiSettings::class);
    expect($settings->autoApprovalEnabled())->toBeFalse()->and($settings->scoringEnabled())->toBeTrue();

    $this->actingAs($this->admin)->post(route('document-approval-rule.switches'), ['auto_approval' => true])->assertRedirect();
    expect($settings->autoApprovalEnabled())->toBeTrue();

    $this->actingAs($this->admin)->post(route('document-approval-rule.switches'), ['auto_approval' => false, 'scoring' => false])->assertRedirect();
    expect($settings->autoApprovalEnabled())->toBeFalse()->and($settings->scoringEnabled())->toBeFalse();
});

it('is closed to users without the permission', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('document-approval-rule.index'))->assertForbidden();
    $this->actingAs($user)->post(route('document-approval-rule.store'), rulePayload())->assertForbidden();
    $this->actingAs($user)->post(route('document-approval-rule.switches'), ['auto_approval' => true])->assertForbidden();
    expect(app(DocumentAiSettings::class)->autoApprovalEnabled())->toBeFalse();
});

it('picks the type\'s own rule before a general one, then by priority', function () {
    $general = DocumentApprovalRule::create(['name' => 'Genel', 'document_criteria_set_id' => $this->set->id, 'priority' => 100]);
    $own = DocumentApprovalRule::create(['name' => 'Tipe özel', 'document_criteria_set_id' => $this->set->id, 'document_type_id' => $this->type->id, 'priority' => 1]);
    $stronger = DocumentApprovalRule::create(['name' => 'Tipe özel güçlü', 'document_criteria_set_id' => $this->set->id, 'document_type_id' => $this->type->id, 'priority' => 9]);
    DocumentApprovalRule::create(['name' => 'Pasif', 'document_criteria_set_id' => $this->set->id, 'document_type_id' => $this->type->id, 'priority' => 999, 'is_active' => false]);

    expect(DocumentApprovalRule::for($this->type->id)->pluck('id')->all())->toBe([$stronger->id, $own->id, $general->id]);
});

describe('taking back an approval the system gave', function () {
    beforeEach(function () {
        $this->approver = User::factory()->create();
        $this->approver->givePermissionTo(['document.view', 'document.update']);
        DocumentTypeAuthority::create(['document_type_id' => $this->type->id, 'user_id' => $this->approver->id, 'role' => DocumentAuthorityRole::Approver]);
        $this->document = Document::create([
            'code' => 'PR-1', 'name' => 'Prosedür', 'creator_id' => $this->admin->id, 'publishing_status' => 'published',
            'department_id' => Department::create(['code' => 'QA', 'name' => 'Kalite', 'type' => 'main'])->id, 'document_type_id' => $this->type->id,
        ]);
        $this->v1 = $this->document->versions()->create(['version' => 1, 'status' => 'obsolete', 'revised_by' => $this->admin->id]);
        $this->v2 = $this->document->versions()->create([
            'version' => 2, 'status' => 'approved', 'revised_by' => $this->admin->id, 'ai_decision' => 'auto_approved',
            'ai_decision_meta' => ['replaced_version_ids' => [$this->v1->id], 'rule_name' => 'X'],
        ]);
    });

    it('withdraws the version and puts the replaced one back in force', function () {
        $this->actingAs($this->approver)->post(route('document-version.ai-revoke', $this->v2), ['reason' => 'Süre yanlış'])->assertRedirect();

        expect($this->v2->fresh())->status->value->toBe('rejected')->ai_decision->toBe('ai_revoked')
            ->and($this->v2->fresh()->ai_decision_meta)->toMatchArray(['revoke_reason' => 'Süre yanlış', 'revoked_by' => $this->approver->id])
            ->and($this->v1->fresh()->status->value)->toBe('approved')
            ->and($this->document->fresh()->publishing_status)->toBe('published')
            ->and($this->document->activityLogs()->where('action', 'ai_approval_revoked')->count())->toBe(1);
    });

    it('needs a reason and the approver authority, and only works on what the system approved', function () {
        $other = User::factory()->create();
        $other->givePermissionTo(['document.view', 'document.update']);
        $this->actingAs($other)->post(route('document-version.ai-revoke', $this->v2), ['reason' => 'x'])->assertForbidden();
        $this->actingAs($this->approver)->post(route('document-version.ai-revoke', $this->v2), [])->assertSessionHasErrors('reason');

        $this->v2->update(['ai_decision' => 'scored']);
        $this->actingAs($this->approver)->post(route('document-version.ai-revoke', $this->v2), ['reason' => 'x'])->assertForbidden();
        expect($this->v2->fresh()->status->value)->toBe('approved');

        expect(fn () => app(DocumentAiReview::class)->revoke($this->v2, $this->approver, 'x'))->toThrow(RuntimeException::class);
    });

    it('shows the AI review, the decision and the buttons in the document payload', function () {
        $payload = $this->actingAs($this->approver)->getJson(route('document.show', $this->document))->assertOk()->json('ai');

        expect($payload)->toMatchArray(['decision' => 'auto_approved', 'rule_name' => 'X', 'can_revoke' => true, 'version_id' => $this->v2->id])
            ->and($payload['scorecard'])->toBeNull();
    });
});
