<?php

namespace App\Http\Controllers\Document;

use App\Http\Controllers\Controller;
use App\Models\Document\Document;
use App\Models\Document\DocumentAccess;
use App\Models\User;
use App\Services\Document\DocumentAccessService;
use Illuminate\Http\Request;

/** Who can see and edit one document, naming people for it, and closing it to everyone else */
class DocumentAccessController extends Controller
{
    public function __construct(private readonly DocumentAccessService $access) {}

    public function index(Document $document)
    {
        $this->authorize('viewAccessList', $document);
        $canManage = auth()->user()->can('manageAccess', $document);

        return response()->json([
            'restricted' => $document->access_restricted,
            'can_manage' => $canManage,
            'people' => $this->access->people($document->load('creator:id,name', 'documentType')),
            'candidates' => $canManage ? User::orderBy('name')->get(['id', 'name']) : [],
        ]);
    }

    public function store(Request $request, Document $document)
    {
        $this->authorize('manageAccess', $document);

        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'can_edit' => ['required', 'boolean'],
        ]);

        $this->access->grant($document, User::findOrFail($data['user_id']), (bool) $data['can_edit'], $request->user());

        return $this->index($document->refresh());
    }

    public function destroy(DocumentAccess $documentAccess)
    {
        $document = $documentAccess->document;
        $this->authorize('manageAccess', $document);

        $this->access->revoke($documentAccess, auth()->user());

        return $this->index($document->refresh());
    }

    public function restrict(Request $request, Document $document)
    {
        $this->authorize('manageAccess', $document);

        $data = $request->validate(['restricted' => ['required', 'boolean']]);
        $this->access->restrict($document, (bool) $data['restricted'], $request->user());

        return $this->index($document->refresh());
    }
}
