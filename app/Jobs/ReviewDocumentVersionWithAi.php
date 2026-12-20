<?php

namespace App\Jobs;

use App\Models\Document\DocumentVersion;
use App\Models\User;
use App\Services\Document\Ai\DocumentAiReview;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/** Scores a version that was sent for review and applies the approval rule set's decision (see DocumentAiReview). */
class ReviewDocumentVersionWithAi implements ShouldQueue
{
    use Queueable;

    /** A slow, costly request: not repeated on its own; the people reviewing see a failed scorecard and can ask again. */
    public int $tries = 1;

    public int $timeout = 1800;

    public function __construct(public readonly int $versionId, public readonly int $userId) {}

    public function handle(DocumentAiReview $review): void
    {
        $version = DocumentVersion::find($this->versionId);
        $user = User::find($this->userId);

        if ($version && $user) {
            $review->review($version, $user);
        }
    }

    /** Dispatches the way the rest of the app does: without a worker, right after the response. */
    public static function start(DocumentVersion $version, User $user): void
    {
        config('queue.default') === 'sync'
            ? self::dispatchAfterResponse($version->id, $user->id)
            : self::dispatch($version->id, $user->id);
    }
}
