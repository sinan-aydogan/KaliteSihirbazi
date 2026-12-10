<?php

namespace App\Models\HumanResources\Education;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property int $score
 * @property int $pass_score
 * @property bool $passed
 * @property array<int, array{text: string, options: array<int, string>, correct: int}> $questions
 * @property array<int, int> $answers
 */
class EducationQuizAttempt extends Model
{
    protected $fillable = ['education_quiz_id', 'user_id', 'questions', 'answers', 'score', 'pass_score', 'passed'];

    protected $casts = [
        'user_id' => 'integer',
        'questions' => 'array',
        'answers' => 'array',
        'score' => 'integer',
        'pass_score' => 'integer',
        'passed' => 'boolean',
    ];

    /** @return BelongsTo<EducationQuiz, $this> */
    public function quiz(): BelongsTo
    {
        return $this->belongsTo(EducationQuiz::class, 'education_quiz_id');
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
