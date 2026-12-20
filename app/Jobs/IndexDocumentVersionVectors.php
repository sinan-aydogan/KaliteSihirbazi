<?php

namespace App\Jobs;

use App\Models\Document\DocumentVersion;
use App\Services\Document\Ai\SemanticDocumentFinder;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/** Embeds a newly approved version's passages so later revisions can be compared with it by meaning (see SemanticDocumentFinder). */
class IndexDocumentVersionVectors implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public int $timeout = 600;

    public function __construct(public readonly int $versionId) {}

    public function handle(SemanticDocumentFinder $finder): void
    {
        if ($version = DocumentVersion::with('document')->find($this->versionId)) {
            $finder->indexVersion($version);
        }
    }

    public static function start(DocumentVersion $version): void
    {
        config('queue.default') === 'sync'
            ? self::dispatchAfterResponse($version->id)
            : self::dispatch($version->id)->afterCommit();
    }
}
