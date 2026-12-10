<?php

namespace App\Http\Controllers\Document;

use App\Enums\Document\DocumentVersionStatus;
use App\Http\Controllers\Controller;
use App\Models\Document\DocumentVersion;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Superseded revisions and their retention (ISO 9001 7.5.3.2): which are
 * kept until when, and which may now be disposed of. Nothing is deleted
 * automatically; disposal stays a decision of the document managers.
 */
class DocumentRetentionController extends Controller
{
    public function index(): Response
    {
        $rows = DocumentVersion::with('document:id,code,name,document_type_id,cancelled_at', 'document.documentType:id,name,retention_years')
            ->where('status', DocumentVersionStatus::Obsolete)
            ->whereNotNull('obsoleted_at')
            ->whereHas('document.documentType', fn ($q) => $q->whereNotNull('retention_years'))
            ->get()
            ->map(function (DocumentVersion $version) {
                $until = $version->retentionUntil();

                return [
                    'id' => $version->id,
                    'document_id' => $version->document_id,
                    'code' => $version->document->code,
                    'name' => $version->document->name,
                    'type' => $version->document->documentType?->getAttribute('name'),
                    'version' => $version->version,
                    'obsoleted_at' => $version->obsoleted_at?->toDateString(),
                    'retention_until' => $until?->toDateString(),
                    'expired' => $until !== null && $until->isPast(),
                ];
            })
            ->sortBy(fn (array $row) => $row['retention_until'])
            ->values();

        return Inertia::render('Modules/Document/Setting/RetentionPage', [
            'rows' => $rows,
            'expiredCount' => $rows->where('expired', true)->count(),
        ]);
    }
}
