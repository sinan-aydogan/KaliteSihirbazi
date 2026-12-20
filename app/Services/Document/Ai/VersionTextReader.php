<?php

namespace App\Services\Document\Ai;

use App\Models\Document\Document;
use App\Models\Document\DocumentVersion;
use App\Services\HumanResources\JobApplication\CvTextExtractor;
use Illuminate\Support\Facades\Cache;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Throwable;

/**
 * The plain text of one revision of a document, for the document agents (writing, revising, approving).
 * Text PDFs and .docx are read; .txt/.md/.csv are taken as they are. A scanned PDF, an image or an old .doc
 * has no text to read without OCR: the answer says so ("unreadable") instead of handing the agent nothing.
 */
class VersionTextReader
{
    public const READY = 'ready';

    public const NO_FILE = 'no_file';

    public const UNREADABLE = 'unreadable';

    /** The longest text kept for one revision, in characters (a very long manual is cut and flagged). */
    public const MAX_CHARACTERS = 400000;

    public function __construct(private readonly CvTextExtractor $extractor) {}

    /** @return array{state: string, text: ?string, file_name: ?string, truncated: bool} */
    public function read(Document $document, ?DocumentVersion $version): array
    {
        $media = $document->fileFor($version);
        if (! $media) {
            return ['state' => self::NO_FILE, 'text' => null, 'file_name' => null, 'truncated' => false];
        }

        $text = Cache::remember(
            "document-text:{$media->id}:{$media->updated_at?->timestamp}",
            now()->addDay(),
            fn () => $this->extract($media) ?? '',
        );

        if ($text === '') {
            return ['state' => self::UNREADABLE, 'text' => null, 'file_name' => $media->file_name, 'truncated' => false];
        }

        $truncated = mb_strlen($text) > self::MAX_CHARACTERS;

        return [
            'state' => self::READY,
            'text' => $truncated ? mb_substr($text, 0, self::MAX_CHARACTERS) : $text,
            'file_name' => $media->file_name,
            'truncated' => $truncated,
        ];
    }

    private function extract(Media $media): ?string
    {
        $extension = strtolower(pathinfo($media->file_name, PATHINFO_EXTENSION));

        if (in_array($extension, ['txt', 'md', 'csv'], true)) {
            try {
                $text = (string) stream_get_contents($media->stream());
            } catch (Throwable) {
                return null;
            }
            $text = mb_convert_encoding($text, 'UTF-8', 'UTF-8, ISO-8859-9, Windows-1254');

            return trim(str_replace("\r", '', $text)) ?: null;
        }

        return $this->extractor->extract($media);
    }
}
