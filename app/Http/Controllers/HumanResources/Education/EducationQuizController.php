<?php

namespace App\Http\Controllers\HumanResources\Education;

use App\Http\Controllers\Controller;
use App\Models\HumanResources\Education\Education;
use App\Models\HumanResources\Education\EducationParticipation;
use App\Models\HumanResources\Education\EducationQuiz;
use App\Models\HumanResources\Education\EducationQuizAttempt;
use App\Services\Education\EducationQuizService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Exam of a training. Education managers define it; participants take it
 * without needing access to the education module.
 */
class EducationQuizController extends Controller
{
    public function update(Request $request, Education $education): RedirectResponse
    {
        $data = $request->validate([
            'pass_score' => 'required|integer|min:1|max:100',
            'max_attempts' => 'nullable|integer|min:1|max:20',
            'is_open' => 'required|boolean',
            'questions' => 'present|array|max:100',
            'questions.*.text' => 'required|string|max:1000',
            'questions.*.options' => 'required|array|min:2|max:6',
            'questions.*.options.*' => 'required|string|max:500',
            'questions.*.correct' => 'required|integer|min:0',
        ], [], [
            'questions.*.text' => 'soru metni',
            'questions.*.options.*' => 'seçenek',
        ]);

        $questions = [];
        foreach (array_values($data['questions']) as $i => $question) {
            if (! isset(array_values($question['options'])[$question['correct']])) {
                throw ValidationException::withMessages(["questions.$i.correct" => 'Doğru seçeneği işaretleyin.']);
            }
            $questions[] = ['text' => $question['text'], 'options' => array_values($question['options']), 'correct' => (int) $question['correct']];
        }
        if ($data['is_open'] && $questions === []) {
            throw ValidationException::withMessages(['questions' => 'Sınavı açmak için en az bir soru ekleyin.']);
        }

        EducationQuiz::updateOrCreate(['education_id' => $education->id], [...$data, 'questions' => $questions]);

        session()->flash('message', ['type' => 'success', 'content' => 'Sınav kaydedildi.']);

        return redirect()->back();
    }

    public function show(Request $request, Education $education, EducationQuizService $service): Response
    {
        [$quiz, $participation] = $this->forParticipant($request, $education);
        $reason = $service->blockedReason($quiz, $request->user(), $participation);

        return Inertia::render('Modules/HumanResources/Education/QuizPage', [
            'education' => $education->only('id', 'name'),
            'passScore' => $quiz->pass_score,
            'maxAttempts' => $quiz->max_attempts,
            'blockedReason' => $reason,
            // Never with the answer key
            'questions' => $reason ? [] : array_map(fn (array $q) => ['text' => $q['text'], 'options' => $q['options']], $quiz->questions),
            'attempts' => $quiz->attempts()->where('user_id', $request->user()->id)->latest('id')->get()
                ->map(fn (EducationQuizAttempt $a) => ['id' => $a->id, 'score' => $a->score, 'pass_score' => $a->pass_score, 'passed' => $a->passed, 'created_at' => $a->created_at])
                ->all(),
        ]);
    }

    public function submit(Request $request, Education $education, EducationQuizService $service): RedirectResponse
    {
        [$quiz] = $this->forParticipant($request, $education);
        $count = count($quiz->questions);
        $data = $request->validate([
            'answers' => "required|array|size:$count",
            'answers.*' => 'required|integer|min:0|max:5',
        ], ['answers.*' => 'Bütün soruları yanıtlayın.']);

        $attempt = $service->submit($quiz, $request->user(), array_values($data['answers']));

        session()->flash('message', $attempt->passed
            ? ['type' => 'success', 'content' => "Sınavı geçtiniz. Puanınız: {$attempt->score}"]
            : ['type' => 'danger', 'content' => "Sınavı geçemediniz. Puanınız: {$attempt->score}, geçme puanı: {$attempt->pass_score}"]);

        return redirect()->route('education-quiz.show', $education);
    }

    /** @return array{EducationQuiz, EducationParticipation} */
    private function forParticipant(Request $request, Education $education): array
    {
        $participation = EducationParticipation::where('education_id', $education->id)->where('user_id', $request->user()->id)->first();
        abort_unless($participation !== null, 403);

        return [EducationQuiz::where('education_id', $education->id)->firstOrFail(), $participation];
    }
}
