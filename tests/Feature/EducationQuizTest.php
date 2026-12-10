<?php

use App\Models\HumanResources\Education\Education;
use App\Models\HumanResources\Education\EducationParticipation;
use App\Models\HumanResources\Education\EducationQuiz;
use App\Models\HumanResources\Education\EducationQuizAttempt;
use App\Models\HumanResources\Education\EducationType;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    config(['permission_modules.enforced' => true]);
    $this->manager = User::factory()->create();
    $this->manager->givePermissionTo(['education.view', 'education.update']);
    $this->participant = User::factory()->create();
    $this->education = Education::factory()->create(['is_completed' => true, 'is_cancelled' => false, 'performed_date' => today()]);
    $this->education->educationTypes()->attach(EducationType::create(['name' => 'İSG', 'validity_months' => 12]));
    $this->education->participants()->attach($this->participant->id, ['is_attend' => true, 'status' => false]);
    $this->payload = [
        'pass_score' => 70, 'max_attempts' => 2, 'is_open' => true,
        'questions' => [
            ['text' => 'S1', 'options' => ['a', 'b'], 'correct' => 1],
            ['text' => 'S2', 'options' => ['a', 'b', 'c'], 'correct' => 2],
        ],
    ];
    $this->row = fn () => EducationParticipation::where('education_id', $this->education->id)->where('user_id', $this->participant->id)->sole();
});

test('only education managers define the exam', function () {
    $this->actingAs($this->participant)->put(route('education-quiz.update', $this->education), $this->payload)->assertForbidden();
    $this->actingAs($this->manager);
    $this->put(route('education-quiz.update', $this->education), [...$this->payload, 'questions' => []])->assertSessionHasErrors('questions');
    $bad = $this->payload;
    $bad['questions'][0]['correct'] = 4;
    $this->put(route('education-quiz.update', $this->education), $bad)->assertSessionHasErrors('questions.0.correct');
    $this->put(route('education-quiz.update', $this->education), $this->payload)->assertSessionHasNoErrors();
    expect(EducationQuiz::sole()->questions)->toHaveCount(2);
});

test('a participant fails, then passes, and the result is written to the participation', function () {
    EducationQuiz::create(['education_id' => $this->education->id, ...$this->payload]);
    $this->actingAs($this->participant);

    $this->get(route('dashboard'))->assertInertia(fn (AssertableInertia $p) => $p->where('myWork.items.0.reason', 'Eğitim sınavına girin'));
    $this->get(route('education-quiz.show', $this->education))->assertInertia(fn (AssertableInertia $p) => $p
        ->component('Modules/HumanResources/Education/QuizPage')->has('questions', 2)->missing('questions.0.correct'));

    $this->post(route('education-quiz.submit', $this->education), ['answers' => [1]])->assertSessionHasErrors('answers');
    $this->post(route('education-quiz.submit', $this->education), ['answers' => [1, 0]])->assertSessionHasNoErrors();
    expect(($this->row)()->score)->toBe(50)->and(($this->row)()->status)->toBeFalse()->and(($this->row)()->expires_at)->toBeNull();

    $this->post(route('education-quiz.submit', $this->education), ['answers' => [1, 2]])->assertSessionHasNoErrors();
    expect(($this->row)()->score)->toBe(100)->and(($this->row)()->status)->toBeTrue()
        ->and(($this->row)()->expires_at->toDateString())->toBe(today()->addMonths(12)->toDateString());

    $this->post(route('education-quiz.submit', $this->education), ['answers' => [0, 0]])->assertSessionHasErrors('answers');
    expect(EducationQuizAttempt::count())->toBe(2)->and(($this->row)()->status)->toBeTrue();
});

test('attempts are limited and outsiders, absentees and closed exams are refused', function () {
    $quiz = EducationQuiz::create(['education_id' => $this->education->id, ...$this->payload, 'max_attempts' => 1]);
    $this->actingAs(User::factory()->create())->get(route('education-quiz.show', $this->education))->assertForbidden();
    $submit = fn () => $this->actingAs($this->participant)->post(route('education-quiz.submit', $this->education), ['answers' => [0, 0]]);

    $quiz->update(['is_open' => false]);
    $submit()->assertSessionHasErrors('answers');
    $quiz->update(['is_open' => true]);
    $this->education->participants()->updateExistingPivot($this->participant->id, ['is_attend' => false]);
    $submit()->assertSessionHasErrors('answers');
    $this->education->participants()->updateExistingPivot($this->participant->id, ['is_attend' => true]);
    $submit()->assertSessionHasNoErrors();
    $submit()->assertSessionHasErrors('answers');
    expect(EducationQuizAttempt::count())->toBe(1);
    $this->get(route('dashboard'))->assertInertia(fn (AssertableInertia $p) => $p->missing('myWork.counts.training'));
});

test('the answer key is shown to managers only', function () {
    EducationQuiz::create(['education_id' => $this->education->id, ...$this->payload]);
    $this->participant->givePermissionTo('education.view');
    $this->actingAs($this->participant)->get(route('education.show', $this->education))->assertInertia(fn (AssertableInertia $p) => $p
        ->where('quiz.canManage', false)->where('quiz.canOpen', true)->where('quiz.definition', null)->missing('data.quiz'));
    $this->actingAs($this->manager)->get(route('education.show', $this->education))->assertInertia(fn (AssertableInertia $p) => $p
        ->where('quiz.definition.questions.0.correct', 1));
});
