<?php

namespace App\Models\Knowledge;

use App\Models\Department;
use App\Models\RegisterRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $title
 * @property string $status
 * @property ?int $author_id
 * @property ?int $owner_id
 * @property ?Carbon $published_at
 * @property ?Carbon $review_date
 */
class KnowledgeArticle extends RegisterRecord
{
    protected $table = 'knowledge_articles';

    protected static ?string $codePrefix = 'BLG';

    protected $casts = [
        'published_at' => 'date',
        'review_date' => 'date',
    ];

    /** @return BelongsTo<Department, $this> */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /** @return BelongsTo<User, $this> */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /** @return BelongsTo<User, $this> */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
