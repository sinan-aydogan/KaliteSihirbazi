<?php

use App\Models\Document\DocumentCriteriaSet;
use App\Models\Document\DocumentType;
use App\Services\Document\Ai\CriteriaScorer;

function criteriaSnapshot(): array
{
    return [
        ['id' => 1, 'name' => 'Amaç ve kapsam', 'weight' => 5, 'is_mandatory' => true, 'min_score' => 60],
        ['id' => 2, 'name' => 'Sorumluluklar', 'weight' => 3, 'is_mandatory' => false, 'min_score' => 0],
        ['id' => 3, 'name' => 'Dil ve anlaşılırlık', 'weight' => 2, 'is_mandatory' => false, 'min_score' => 0],
    ];
}

it('computes the weighted mean and passes when the mark is reached', function () {
    $result = (new CriteriaScorer)->calculate(criteriaSnapshot(), [1 => 90, 2 => 80, 3 => 70], 80);

    // (90*5 + 80*3 + 70*2) / 10 = 83
    expect($result['total'])->toBe(83.0)
        ->and($result['passed'])->toBeTrue()
        ->and($result['failed_mandatory'])->toBe([])
        ->and($result['items'])->toHaveCount(3);
});

it('fails below the pass mark', function () {
    $result = (new CriteriaScorer)->calculate(criteriaSnapshot(), [1 => 70, 2 => 70, 3 => 70], 80);

    expect($result['total'])->toBe(70.0)->and($result['passed'])->toBeFalse();
});

it('fails when a mandatory criterion is under its own minimum, however high the total is', function () {
    $result = (new CriteriaScorer)->calculate(criteriaSnapshot(), [1 => 50, 2 => 100, 3 => 100], 80);

    // total 75 + ... = (250+300+200)/10 = 75; make the point with a pass mark below it too
    expect($result['failed_mandatory'])->toBe([1])
        ->and((new CriteriaScorer)->calculate(criteriaSnapshot(), [1 => 50, 2 => 100, 3 => 100], 10)['passed'])->toBeFalse();
});

it('counts a missing score as zero and refuses to pass', function () {
    $result = (new CriteriaScorer)->calculate(criteriaSnapshot(), [1 => 100, 2 => 100], 10);

    expect($result['unscored'])->toBe([3])
        ->and($result['total'])->toBe(80.0)
        ->and($result['passed'])->toBeFalse();
});

it('clamps scores into 0-100 and reads numeric strings', function () {
    $result = (new CriteriaScorer)->calculate(criteriaSnapshot(), [1 => '150', 2 => -20, 3 => '55.4'], 0);

    expect(collect($result['items'])->pluck('score')->all())->toBe([100, 0, 55]);
});

it('does not pass with no criteria or only zero weights', function () {
    expect((new CriteriaScorer)->calculate([], [], 0)['passed'])->toBeFalse()
        ->and((new CriteriaScorer)->calculate([['id' => 1, 'name' => 'x', 'weight' => 0, 'is_mandatory' => false, 'min_score' => 0]], [1 => 100], 0)['passed'])->toBeFalse();
});

it('moves a criteria set to a new version only when its criteria change', function () {
    $set = DocumentCriteriaSet::create(['name' => 'SOP', 'pass_score' => 80]);
    $set->syncCriteria([
        ['name' => 'Amaç', 'weight' => 5, 'is_mandatory' => true, 'min_score' => 60],
        ['name' => 'Kapsam', 'weight' => 3],
    ]);

    // the first fill is a change from nothing: it counts
    expect($set->fresh()->version)->toBe(2);

    $rows = $set->criteria()->get()->map(fn ($c) => $c->only(['id', 'name', 'description', 'weight', 'is_mandatory', 'min_score']))->all();
    $set->syncCriteria($rows);
    expect($set->fresh()->version)->toBe(2);

    $rows[1]['weight'] = 8;
    $set->syncCriteria($rows);
    expect($set->fresh()->version)->toBe(3);

    // removing a criterion is a change, and ids of the kept ones stay
    $keepId = $rows[0]['id'];
    $set->syncCriteria([$rows[0]]);
    expect($set->fresh()->version)->toBe(4)
        ->and($set->criteria()->pluck('id')->all())->toBe([$keepId]);
});

it('finds the sets for a type, its own before the general ones', function () {
    $type = DocumentType::create(['code' => 'PRO', 'name' => 'Prosedür']);
    $general = DocumentCriteriaSet::create(['name' => 'Genel']);
    $own = DocumentCriteriaSet::create(['name' => 'Tipe özel', 'document_type_id' => $type->id]);
    DocumentCriteriaSet::create(['name' => 'Pasif', 'document_type_id' => $type->id, 'is_active' => false]);
    DocumentCriteriaSet::create(['name' => 'Başka tip', 'document_type_id' => DocumentType::create(['code' => 'TAL', 'name' => 'Talimat'])->id]);

    expect(DocumentCriteriaSet::for($type->id)->pluck('id')->all())->toBe([$own->id, $general->id])
        ->and(DocumentCriteriaSet::for(null)->pluck('id')->all())->toBe([$general->id]);
});
