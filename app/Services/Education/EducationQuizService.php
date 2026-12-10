<?php

namespace App\Services\Education;

use App\Models\HumanResources\Education\EducationParticipation;
use App\Models\HumanResources\Education\EducationQuiz;
use App\Models\HumanResources\Education\EducationQuizAttempt;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EducationQuizService
{
    /** Why the user cannot take the exam now; null when they can */
    public function blockedReason(EducationQuiz $quiz, User $user, ?EducationParticipation $participation): ?string
    {
        if (! $participation) {
            return 'Bu eğitimin katılımcısı değilsiniz.';
        }
        if ($participation->getAttribute('status')) {
            return 'Bu eğitimi başarıyla tamamladınız.';
        }
        if (! $quiz->is_open || $quiz->questions === [] || $quiz->education->is_cancelled) {
            return 'Sınav şu anda açık değil.';
        }
        if (! $participation->getAttribute('is_attend')) {
            return 'Sınava girebilmek için eğitime katıldığınızın işaretlenmesi gerekir.';
        }
        if ($quiz->max_attempts !== null && $quiz->attempts()->where('user_id', $user->id)->count() >= $quiz->max_attempts) {
            return 'Sınav hakkınız doldu. Eğitim sorumlusuna başvurun.';
        }

        return null;
    }

    /**
     * Scores the answers and writes the result to the participation.
     *
     * @param  array<int, int>  $answers  option index per question
     */
    public function submit(EducationQuiz $quiz, User $user, array $answers): EducationQuizAttempt
    {
        return DB::transaction(function () use ($quiz, $user, $answers) {
            // Locked, so parallel submissions cannot exceed the attempts
            $participation = EducationParticipation::where('education_id', $quiz->education_id)
                ->where('user_id', $user->id)->lockForUpdate()->first();
            if ($reason = $this->blockedReason($quiz, $user, $participation)) {
                throw ValidationException::withMessages(['answers' => $reason]);
            }

            $correct = 0;
            foreach ($quiz->questions as $i => $question) {
                $correct += (int) ($answers[$i] ?? -1) === (int) $question['correct'] ? 1 : 0;
            }
            // Rounded down: 69.9 does not reach a pass score of 70
            $score = intdiv($correct * 100, count($quiz->questions));
            $passed = $score >= $quiz->pass_score;

            /** @var EducationQuizAttempt $attempt */
            $attempt = $quiz->attempts()->create([
                'user_id' => $user->id,
                'questions' => $quiz->questions,
                'answers' => $answers,
                'score' => $score,
                'pass_score' => $quiz->pass_score,
                'passed' => $passed,
            ]);

            $quiz->education->participants()->updateExistingPivot($user->id, [
                'score' => $quiz->attempts()->where('user_id', $user->id)->max('score'),
                'status' => $passed,
                'expires_at' => $passed ? $quiz->education->participationExpiry() : null,
            ]);

            return $attempt;
        });
    }
}
