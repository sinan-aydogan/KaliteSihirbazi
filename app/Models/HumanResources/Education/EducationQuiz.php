<?php

namespace App\Models\HumanResources\Education;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $education_id
 * @property int $pass_score
 * @property int|null $max_attempts
 * @property bool $is_open
 * @property array<int, array{text: string, options: array<int, string>, correct: int}> $questions
 * @property-read Education $education
 */
class EducationQuiz extends Model
{
    use Auditable;

    protected $fillable = ['education_id', 'pass_score', 'max_attempts', 'is_open', 'questions'];

    /**
     * The answer key must not be readable in the audit trail; attempts keep the questions as asked
     *
     * @var array<int, string>
     */
    protected array $auditExclude = ['questions'];

    protected $casts = [
        'pass_score' => 'integer',
        'max_attempts' => 'integer',
        'is_open' => 'boolean',
        'questions' => 'array',
    ];

    /** @return BelongsTo<Education, $this> */
    public function education(): BelongsTo
    {
        return $this->belongsTo(Education::class);
    }

    /** @return HasMany<EducationQuizAttempt, $this> */
    public function attempts(): HasMany
    {
        return $this->hasMany(EducationQuizAttempt::class);
    }
}
