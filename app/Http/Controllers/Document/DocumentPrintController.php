<?php

namespace App\Http\Controllers\Document;

use App\Enums\Document\DocumentActivityAction;
use App\Http\Controllers\Controller;
use App\Models\Document\Document;
use App\Services\Document\DocumentAccessService;
use Inertia\Inertia;

/**
 * Printing a controlled copy: a page that shows the revision in force with the stamp of who printed it and when. The print
 * is written to the access trail when the browser starts printing (see log()).
 */
class DocumentPrintController extends Controller
{
    /** Files the browser can lay out itself, page by page */
    private const PRINTABLE_IMAGES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/avif'];

    public function __construct(private readonly DocumentAccessService $access) {}

    public static function printableKind(?string $mime): ?string
    {
        return match (true) {
            $mime === 'application/pdf' => 'pdf',
            in_array($mime, self::PRINTABLE_IMAGES, true) => 'image',
            default => null,
        };
    }

    public function show(Document $document)
    {
        $this->authorize('print', $document);

        $version = $document->publishedVersion();
        $media = $document->fileFor($version);
        abort_unless($media, 404);
        $kind = self::printableKind($media->mime_type);
        abort_unless($kind, 422, __('document.access.print_unsupported'));

        $user = auth()->user();

        return Inertia::render('Modules/Document/PrintPage', [
            'document' => ['id' => $document->id, 'code' => $document->code, 'name' => $document->name, 'version' => $version->version],
            'kind' => $kind,
            'fileUrl' => route('document.file', ['document' => $document->id, 'mode' => 'print'], false),
            'logUrl' => route('document.print-log', $document, false),
            'printedBy' => $user->name,
            'printedAt' => now()->toIso8601String(),
        ]);
    }

    public function log(Document $document)
    {
        $this->authorize('print', $document);

        $this->access->record($document, auth()->user(), DocumentActivityAction::Printed, $document->publishedVersion());

        return response()->noContent();
    }
}
