<?php

namespace App\Http\Controllers\Document;

use App\Enums\Document\DocumentActivityAction;
use App\Http\Controllers\Controller;
use App\Http\Controllers\MediaFileController;
use App\Models\Document\Document;
use App\Models\Document\DocumentVersion;
use App\Services\Document\DocumentAccessService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * The document's files are given out here and only here: the person must be allowed to see the document and that revision's
 * file, and the download or viewing is written to the access trail. There is no stored link to hand around.
 */
class DocumentFileController extends Controller
{
    public function __construct(private readonly DocumentAccessService $access) {}

    /**
     * ?version=<id> picks a revision (the one in force when left out); ?mode= view (in the browser when it can be shown),
     * download (default) or print (for the print page, which writes the print to the trail itself).
     */
    public function show(Request $request, Document $document): BinaryFileResponse
    {
        $version = $request->filled('version')
            ? DocumentVersion::where('document_id', $document->id)->findOrFail($request->integer('version'))
            : $document->publishedVersion();
        abort_unless($version, 404);

        $this->authorize('viewFile', [$document, $version]);

        $media = $document->fileFor($version);
        abort_unless($media && is_file($media->getPath()), 404);

        $mode = in_array($request->query('mode'), ['view', 'print'], true) ? $request->query('mode') : 'download';
        $user = $request->user();

        if ($mode === 'download') {
            $this->access->record($document, $user, DocumentActivityAction::Downloaded, $version, ['file' => $media->file_name]);
        } elseif ($mode === 'view') {
            $this->access->record($document, $user, DocumentActivityAction::Viewed, $version, ['via' => 'file', 'file' => $media->file_name]);
        }

        $inline = $mode !== 'download' && in_array((string) $media->mime_type, MediaFileController::INLINE, true);
        $headers = [
            'Content-Type' => $inline ? (string) $media->mime_type : 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ];

        return $inline
            ? response()->file($media->getPath(), $headers)
            : response()->download($media->getPath(), $media->file_name, $headers);
    }
}
