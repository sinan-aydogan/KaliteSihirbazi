<?php

namespace App\Http\Controllers\Document;

use App\Enums\Document\DocumentActivityAction;
use App\Enums\Document\DocumentAuthorityRole;
use App\Enums\Document\DocumentVersionStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Document\CancelDocumentRequest;
use App\Http\Requests\StoreDocumentRequest;
use App\Http\Requests\UpdateDocumentRequest;
use App\Models\AiAgent;
use App\Models\Department;
use App\Models\Document\DistributionPoint;
use App\Models\Document\Document;
use App\Models\Document\DocumentType;
use App\Models\Document\DocumentVersion;
use App\Models\User;
use App\Services\Document\Ai\DocumentAiSettings;
use App\Services\Document\Ai\DocumentReviewScorer;
use App\Services\Document\Ai\DocxWriter;
use App\Services\Document\Ai\ScorecardPresenter;
use App\Services\Document\DocumentAccessService;
use App\Services\Document\DocumentWorkflowService;
use App\Services\ElectronicSignatureService;
use App\Services\FileUploadSettingService;
use App\Services\Tag\TagService;
use App\Traits\Document\DocumentCodeTrait;
use App\Traits\Document\DocumentVersionTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

class DocumentController extends Controller
{
    use DocumentCodeTrait;
    use DocumentVersionTrait;

    private const DEFAULT_ALLOWED_FILE_TYPES = ['pdf', 'doc', 'docx', 'xls', 'xlsx'];

    private const DEFAULT_MAX_FILE_SIZE = ['size' => 10, 'unit' => 'MB'];

    public function __construct(
        private readonly FileUploadSettingService $fileUploadSettingService,
        private readonly TagService $tagService,
        private readonly DocumentWorkflowService $documentWorkflowService,
    ) {}

    /**
     * The allowed file types / max file size settings, shaped for sharing
     * with the frontend file picker (see FileTypeSelectInput.vue).
     */
    private function fileSettingsForFrontend(): array
    {
        return [
            'allowedFileTypes' => $this->fileUploadSettingService->allowedFileTypes(
                'document_allowed_file_types', self::DEFAULT_ALLOWED_FILE_TYPES,
            ),
            'maxFileSize' => $this->fileUploadSettingService->maxFileSize(
                'document_max_file_size', self::DEFAULT_MAX_FILE_SIZE,
            ),
        ];
    }

    /**
     * Document types the given user may author a new document under
     * (global admins may author under any type).
     */
    private function authorableTypesFor(User $user)
    {
        if ($user->hasRole(['Sistem Yöneticisi', 'Kalite Yöneticisi'])) {
            return DocumentType::all(['id', 'name']);
        }

        return DocumentType::query()
            ->whereHas('authorities', fn ($q) => $q->where('user_id', $user->id)->where('role', DocumentAuthorityRole::Author))
            ->get(['id', 'name']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $user = auth()->user();

        $query = Document::with('documentType:id,name', 'distributionPoints:id,name', 'department:id,name', 'creator:id,name', 'tags:id,name');

        if (! $user->hasRole(['Sistem Yöneticisi', 'Kalite Yöneticisi'])) {
            $query->visibleTo($user);
        }

        $documents = $this->tableFilter($query, [
            'document_type' => ['relation' => 'documentType', 'column' => 'name'],
            'department' => ['relation' => 'department', 'column' => 'name'],
            'creator' => ['relation' => 'creator', 'column' => 'name'],
            'distributionPoints' => ['relation' => 'distributionPoints', 'column' => 'name'],
        ])->latest('id')->paginate(10)->withQueryString();
        $documents->through(fn ($document) => tap($document, fn ($d) => $d['can_delete'] = $user->can('delete', $d)));
        $types = DocumentType::all(['id', 'name']);
        $departments = Department::all(['id', 'name']);
        $distributionPoints = DistributionPoint::all(['id', 'name']);

        return Inertia::render('Modules/Document/IndexPage', [
            'tableData' => $documents,
            'types' => $types,
            'departments' => $departments,
            'namingRule' => $this->namingRule(),
            'distributionPoints' => $distributionPoints,
            'tagTypes' => $this->tagService->enabledTypesFor('document'),
            'aiDraftReady' => AiAgent::activeFor('document_author')?->ai_provider_id !== null,
            ...$this->fileSettingsForFrontend(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $departments = Department::all(['id', 'name']);
        $distributionPoints = DistributionPoint::all(['id', 'name']);
        $users = User::all(['id', 'name']);

        return Inertia::render('Modules/Document/CreatePage', [
            'types' => $this->authorableTypesFor(auth()->user()),
            'departments' => $departments,
            'distributionPoints' => $distributionPoints,
            'namingRule' => $this->namingRule(),
            'users' => $users,
            'tagTypes' => $this->tagService->enabledTypesFor('document'),
            ...$this->fileSettingsForFrontend(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return RedirectResponse
     */
    public function store(StoreDocumentRequest $request)
    {
        $documentType = DocumentType::findOrFail($request['document_type_id']);
        $this->authorize('createDocumentOfType', [Document::class, $documentType]);

        $document = new Document;
        $document['code'] = $this->getDocumentCode($request->all());
        $document['name'] = $request['name'];
        $document['department_id'] = $request['department_id'];
        $document['document_type_id'] = $request['document_type_id'];
        $document['description'] = $request['description'];
        $document['publishing_status'] = $request['publishing_status'];
        $document['creator_id'] = auth()->user()->id;

        $document->save();

        /* Sync Distribution Points */
        $document->distributionPoints()->sync($request['distribution_points']);

        /* Sync Tags */
        $this->tagService->syncTags($document, $request->input('tag_ids', []));

        /* Revison Creating */
        $version = $this->createVersion($document, $request);

        /* Attachment kontrolü */
        if ($request->hasFile('file')) {
            $document->attachVersionFile($request->file('file'), $version);
        } elseif (filled($request->input('ai_draft_text'))) {
            // the AI-drafted text a person kept becomes the file of the first revision
            $path = app(DocxWriter::class)->write($request->input('ai_draft_text'), $document->name);
            $document->attachVersionFile(new UploadedFile($path, ($document->code ?: 'dokuman').'-taslak.docx', null, null, true), $version);
            $version->update(['ai_origin' => 'authored']);
        }

        session()->flash('message', ['type' => 'success', 'content' => __('messages.document.created', ['document' => $document->name])]);

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @return JsonResponse
     */
    public function show(Document $document)
    {
        $this->authorize('view', $document);

        $user = auth()->user();
        $latestVersion = $document->versions()->latest('version')->first();

        $document->load(
            'creator:id,name',
            'tags.tagType:id,name',
            'cancelledBy:id,name',
            'supersededByDocument:id,name,code',
            'supersedes:id,name,code',
            'revisionRequests.requestedBy:id,name',
            'revisionRequests.resolvedBy:id,name',
            'revisionRequests.resultingVersion:id,version',
        );
        $document['department'] = $document->department()->first(['id', 'name']);
        $document['document_type'] = $document->documentType()->first(['id', 'name']);
        // Files are never put on the screen as links to the storage: each goes through DocumentFileController, which checks the
        // person for that revision and writes the access trail. Which revisions' files a person is offered is decided by the policy.
        $fileUrl = fn ($version) => $version && $user->can('viewFile', [$document, $version]) && $document->fileFor($version)
            ? route('document.file', ['document' => $document->id, 'version' => $version->id], false)
            : null;
        $document['revisions'] = $document->versions->map(fn ($version) => [
            ...$version->toArray(),
            'status_label' => $version->status->label(),
            'file' => $fileUrl($version),
            'file_name' => $fileUrl($version) ? $document->fileFor($version)?->file_name : null,
            'retention_until' => $version->retentionUntil()?->toDateString(),
        ]);
        // People get the approved revision's file; the people who work on a revision also the pending one
        $publishedVersion = $document->publishedVersion();
        $publishedMedia = $document->fileFor($publishedVersion);
        $document['file'] = $publishedMedia && $user->can('viewFile', [$document, $publishedVersion])
            ? route('document.file', ['document' => $document->id], false) : null;
        $document['file_info'] = $document['file'] ? [
            'name' => $publishedMedia->file_name,
            'mime' => $publishedMedia->mime_type,
            'printable' => DocumentPrintController::printableKind($publishedMedia->mime_type) !== null,
        ] : null;
        $document['pending_file'] = $latestVersion && $latestVersion->status !== DocumentVersionStatus::Approved
            ? $fileUrl($latestVersion) : null;
        $document['pending_file_name'] = $document['pending_file'] ? $document->fileFor($latestVersion)?->file_name : null;
        $document['latest_version'] = $latestVersion ? [
            'id' => $latestVersion->id,
            'version' => $latestVersion->version,
            'status' => $latestVersion->status->value,
            'status_label' => $latestVersion->status->label(),
        ] : null;
        $document['permissions'] = [
            'canDelete' => $user->can('delete', $document),
            'canManageAuthorities' => $user->can('manageAuthorities', [Document::class, $document->documentType]),
            'canSubmitForReview' => $latestVersion ? $user->can('submitForReview', $latestVersion) : false,
            'canReview' => $latestVersion ? $user->can('review', $latestVersion) : false,
            'canApprove' => $latestVersion ? $user->can('approve', $latestVersion) : false,
            'canReject' => $latestVersion ? $user->can('reject', $latestVersion) : false,
            'canAcknowledge' => $latestVersion ? $user->can('acknowledge', $latestVersion) : false,
            'canRequestRevision' => $user->can('requestRevision', $document),
            'canResolveRevisionRequest' => $user->can('resolveRevisionRequest', $document),
            'canSubmitNewVersion' => $user->can('submitNewVersion', $document),
            'canCancel' => $user->can('cancel', $document),
            'canPrint' => ($document['file_info']['printable'] ?? false) && $user->can('print', $document),
            'canViewAccess' => $user->can('viewAccessList', $document),
            'canManageAccess' => $user->can('manageAccess', $document),
            'requiresSignature' => app(ElectronicSignatureService::class)->required('document'),
        ];
        $document['ai'] = $latestVersion ? [
            ...ScorecardPresenter::version($latestVersion),
            'version_id' => $latestVersion->id,
            'can_score' => $user->can('scoreWithAi', $latestVersion) && app(DocumentReviewScorer::class)->setFor($latestVersion) !== null && app(DocumentAiSettings::class)->scoringEnabled(),
            'can_revoke' => $user->can('revokeAiApproval', $latestVersion),
            'assist' => $this->assistFor($user, $document, $latestVersion),
        ] : null;
        $document['signatures'] = $latestVersion ? app(ElectronicSignatureService::class)->listFor($latestVersion) : [];
        // Only the documents the person may see: the list must not give away the names of the others
        $document['other_documents'] = Document::where('id', '!=', $document->id)
            ->when(! $user->hasRole(['Sistem Yöneticisi', 'Kalite Yöneticisi']), fn ($q) => $q->visibleTo($user))
            ->get(['id', 'name', 'code']);
        app(DocumentAccessService::class)->record($document, $user, DocumentActivityAction::Viewed, $latestVersion, ['via' => 'screen']);

        // Files go out only through the fields above, never as the raw media list
        $document->unsetRelation('media');

        return response()->json($document);
    }

    /**
     * Which of the document agents' tools the person gets on the document screen: correcting on instruction needs authoring
     * rights and no revision in flight, asking and translating need the right to read the revision, the change summary
     * a say on the document type; each also needs its agent to have a service.
     *
     * @return array<string, bool>
     */
    private function assistFor(User $user, Document $document, DocumentVersion $latest): array
    {
        $ready = fn (string $module) => AiAgent::activeFor($module)?->ai_provider_id !== null;
        $readable = $latest->status === DocumentVersionStatus::Approved || $user->can('scoreWithAi', $latest);
        $assistant = $ready('document_assistant');

        return [
            'revise' => $ready('document_revision') && $user->can('submitNewVersion', $document)
                && in_array($latest->status, [DocumentVersionStatus::Approved, DocumentVersionStatus::Obsolete, DocumentVersionStatus::Rejected], true),
            'ask' => $assistant && $readable,
            'translate' => $assistant && $readable,
            'summary' => $assistant && $latest->version > 1 && $user->can('scoreWithAi', $latest),
        ];
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Document $document)
    {
        $this->authorize('updateDetails', $document);

        return response()->json([
            ...$document->toArray(),
            'distribution_points' => $document->distributionPoints()->pluck('distribution_points.id')->all(),
            'tag_ids' => $document->tags()->pluck('tags.id')->all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateDocumentRequest $request, Document $document)
    {
        $this->authorize('updateDetails', $document);

        $document->update($request->safe()->only(['name', 'department_id', 'description']));
        $document->distributionPoints()->sync($request->input('distribution_points', []));
        $this->tagService->syncTags($document, $request->input('tag_ids', []));

        // a file never replaces the current one: it starts a new revision (ISO 9001 7.5.3), which then goes through review and approval
        if ($request->hasFile('file')) {
            $this->authorize('submitNewVersion', $document);

            try {
                $this->documentWorkflowService->submitNewVersion($document, auth()->user(), $request->file('file'), null, null);
            } catch (RuntimeException $exception) {
                session()->flash('message', ['type' => 'danger', 'content' => $exception->getMessage()]);

                return redirect()->back();
            }

            session()->flash('message', ['type' => 'success', 'content' => __('messages.document.updatedWithRevision', ['document' => $document->name])]);

            return redirect()->back();
        }

        session()->flash('message', ['type' => 'success', 'content' => __('messages.document.updated', ['document' => $document->name])]);

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return RedirectResponse
     */
    public function destroy(Document $document)
    {
        $this->authorize('delete', $document);

        session()->flash('message', ['type' => 'danger', 'content' => __('messages.document.deleted', ['document' => $document->name])]);

        $document->delete();

        return redirect()->route('document.index');
    }

    /**
     * Cancel the document, optionally in favor of a replacement document.
     */
    public function cancel(CancelDocumentRequest $request, Document $document)
    {
        $this->authorize('cancel', $document);

        $supersededBy = $request->filled('superseded_by_document_id')
            ? Document::findOrFail($request->validated('superseded_by_document_id'))
            : null;

        try {
            $this->documentWorkflowService->cancel($document, auth()->user(), $request->validated('reason'), $supersededBy);
        } catch (RuntimeException $exception) {
            session()->flash('message', ['type' => 'danger', 'content' => $exception->getMessage()]);

            return redirect()->back();
        }

        session()->flash('message', ['type' => 'success', 'content' => __('messages.document.cancelled', ['document' => $document->name])]);

        return redirect()->back();
    }
}
