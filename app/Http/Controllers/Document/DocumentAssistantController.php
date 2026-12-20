<?php

namespace App\Http\Controllers\Document;

use App\Enums\Document\DocumentVersionStatus;
use App\Http\Controllers\Controller;
use App\Http\Responses\AiEventStream;
use App\Models\AiAgent;
use App\Models\AiAgentSuggestion;
use App\Models\Document\Document;
use App\Models\Document\DocumentType;
use App\Models\Document\DocumentVersion;
use App\Services\Ai\AiSuggestionService;
use App\Services\Ai\PrivacyViolationException;
use App\Services\Document\Ai\ChangeSet;
use App\Services\Document\Ai\DocumentAgentTasks;
use App\Services\Document\Ai\DocxWriter;
use App\Services\Document\DocumentWorkflowService;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * The document agents the people use while working on a document: drafting a new one, correcting one on instruction
 * ("replace x with y"), asking it a question, translating it and explaining what a revision changed. Everything the
 * agents write is a proposal: a person reads it, and what becomes a revision still goes through the normal approval.
 */
class DocumentAssistantController extends Controller
{
    public function __construct(
        private readonly AiSuggestionService $ai,
        private readonly DocumentAgentTasks $tasks,
        private readonly ChangeSet $changes,
        private readonly DocxWriter $docx,
        private readonly DocumentWorkflowService $workflow,
    ) {}

    /** Writes a draft for a new document (streamed). */
    public function draft(Request $request): StreamedResponse|JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'document_type_id' => 'required|integer|exists:document_types,id',
            'brief' => 'required|string|min:10|max:6000',
        ]);
        $type = DocumentType::findOrFail($data['document_type_id']);
        $this->authorize('createDocumentOfType', [Document::class, $type]);

        $agent = $this->agent('document_author', $request);
        if ($agent instanceof JsonResponse) {
            return $agent;
        }

        $task = $this->tasks->draft($type, $data['name'], $data['brief']);

        return $this->stream($agent, $type, $request, $task['context'], ['task' => 'draft'], fn ($suggestion) => [
            'text' => trim($suggestion->response_text),
            'examples' => $task['examples'],
            'suggestion_id' => $suggestion->id,
        ]);
    }

    /** Proposes the changes an instruction needs (streamed); nothing is changed yet. */
    public function revise(Request $request, DocumentVersion $documentVersion): StreamedResponse|JsonResponse
    {
        $document = $documentVersion->document;
        $this->authorize('submitNewVersion', $document);
        $data = $request->validate(['instruction' => 'required|string|min:5|max:2000']);

        $agent = $this->agent('document_revision', $request);
        if ($agent instanceof JsonResponse) {
            return $agent;
        }

        try {
            $task = $this->tasks->revise($document, $documentVersion, $data['instruction']);
            $text = $this->tasks->textOf($document, $documentVersion);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return $this->stream($agent, $documentVersion, $request, $task['context'], ['task' => 'revise'], function ($suggestion) use ($text, $task) {
            $parsed = $this->changes->parse($suggestion->response_text);

            return [
                'readable' => $parsed['readable'],
                'changes' => $this->changes->check($text, $parsed['changes']),
                'notes' => $parsed['notes'],
                'truncated' => $task['truncated'],
                'suggestion_id' => $suggestion->id,
            ];
        }, silent: true);
    }

    /** Applies the changes the person accepted: a new revision (draft) is created from the corrected text. */
    public function applyRevision(Request $request, DocumentVersion $documentVersion): RedirectResponse
    {
        $document = $documentVersion->document;
        $this->authorize('submitNewVersion', $document);
        $data = $request->validate([
            'instruction' => 'required|string|max:2000',
            'changes' => 'required|array|min:1|max:'.ChangeSet::MAX_CHANGES,
            'changes.*.find' => 'required|string|max:4000',
            'changes.*.replace' => 'required|string|max:4000',
            'changes.*.reason' => 'nullable|string|max:500',
        ]);

        try {
            $result = $this->changes->apply($this->tasks->textOf($document, $documentVersion), $data['changes']);
            if ($result['applied'] === []) {
                throw new RuntimeException('Seçilen değişikliklerin hiçbiri metinde uygulanamadı (metin değişmiş olabilir). Önerileri yeniden isteyin.');
            }

            $detail = collect($result['applied'])->map(fn ($c) => "- \"{$c['find']}\" → \"{$c['replace']}\"".($c['reason'] ? " ({$c['reason']})" : ''))->implode("\n");
            $path = $this->docx->write($result['text']);
            $file = new UploadedFile($path, ($document->code ?: 'dokuman').'-revizyon.docx', null, null, true);

            $version = $this->workflow->submitNewVersion($document, $request->user(), $file, 'Yapay zeka destekli düzeltme: '.$data['instruction'], $detail);
            $version->update(['ai_origin' => 'revised']);
        } catch (RuntimeException $e) {
            session()->flash('message', ['type' => 'danger', 'content' => $e->getMessage()]);

            return redirect()->back();
        }

        $skipped = count($result['skipped']);
        session()->flash('message', ['type' => 'success', 'content' => 'Yeni revizyon taslağı oluşturuldu ('.count($result['applied']).' değişiklik'.($skipped ? ", {$skipped} uygulanamadı" : '').'). Dosya metin tabanlı olarak yeniden yazıldığı için özgün biçimlendirme (tablo, görsel, yazı tipi) korunmaz; incelemeye göndermeden önce kontrol edin.']);

        return redirect()->back();
    }

    /** Answers a question about a revision (streamed). */
    public function ask(Request $request, DocumentVersion $documentVersion): StreamedResponse|JsonResponse
    {
        $this->authorizeReading($documentVersion);
        $data = $request->validate(['question' => 'required|string|min:3|max:1000']);

        $agent = $this->agent('document_assistant', $request);
        if ($agent instanceof JsonResponse) {
            return $agent;
        }

        try {
            $task = $this->tasks->ask($documentVersion->document, $documentVersion, $data['question']);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return $this->stream($agent, $documentVersion, $request, $task['context'], ['task' => 'ask'], fn ($suggestion) => [
            'answer' => trim($suggestion->response_text),
            'truncated' => $task['truncated'],
        ]);
    }

    /** Translates a revision, piece by piece (streamed). */
    public function translate(Request $request, DocumentVersion $documentVersion): StreamedResponse|JsonResponse
    {
        $this->authorizeReading($documentVersion);
        $data = $request->validate(['language' => 'required|in:en,tr']);

        $agent = $this->agent('document_assistant', $request);
        if ($agent instanceof JsonResponse) {
            return $agent;
        }

        try {
            $task = $this->tasks->translationPieces($documentVersion->document, $documentVersion);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $user = $request->user();

        return AiEventStream::make(function (Closure $emit) use ($agent, $documentVersion, $task, $data, $user) {
            $emit('status', ['state' => 'preparing']);
            $translated = [];
            foreach ($task['pieces'] as $index => $piece) {
                $emit('status', ['state' => 'piece', 'index' => $index + 1, 'total' => count($task['pieces'])]);
                $text = '';
                foreach ($this->ai->stream($agent, $documentVersion, $user, $this->tasks->translate($piece, $data['language']), null, [], ['task' => 'translate']) as $event) {
                    if ($event['type'] === 'delta') {
                        $emit('delta', ['text' => $event['text']]);
                    } elseif ($event['type'] === 'done') {
                        $text = trim($event['suggestion']->response_text);
                    }
                }
                $translated[] = $text;
                $emit('delta', ['text' => "\n\n"]);
            }

            $emit('done', ['text' => implode("\n\n", $translated), 'truncated' => $task['truncated']]);
        });
    }

    /** Explains in plain words what a revision changed, and keeps the explanation with the revision (streamed). */
    public function changeSummary(Request $request, DocumentVersion $documentVersion): StreamedResponse|JsonResponse
    {
        $this->authorize('scoreWithAi', $documentVersion);

        $agent = $this->agent('document_assistant', $request);
        if ($agent instanceof JsonResponse) {
            return $agent;
        }

        try {
            $task = $this->tasks->changeSummary($documentVersion->document, $documentVersion);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
        if (! $task) {
            return response()->json(['message' => 'Karşılaştırılacak önceki bir revizyon yok veya metinde değişiklik bulunamadı.'], 422);
        }

        return $this->stream($agent, $documentVersion, $request, $task['context'], ['task' => 'change_summary'], function ($suggestion) use ($documentVersion) {
            $documentVersion->update(['ai_change_summary' => trim($suggestion->response_text)]);

            return ['text' => trim($suggestion->response_text)];
        });
    }

    /** Offers a text (a draft, a translation) as a .docx file. */
    public function docx(Request $request): BinaryFileResponse
    {
        $data = $request->validate(['text' => 'required|string|max:400000', 'title' => 'nullable|string|max:255']);

        $path = $this->docx->write($data['text'], $data['title'] ?? null);

        return response()->download($path, str($data['title'] ?? 'dokuman')->slug()->append('.docx')->toString())->deleteFileAfterSend();
    }

    /** Revision files are reached by those who may see the document; a pending revision only by the people working on it. */
    private function authorizeReading(DocumentVersion $version): void
    {
        $this->authorize('view', $version->document);

        if ($version->status !== DocumentVersionStatus::Approved) {
            $this->authorize('scoreWithAi', $version);
        }
    }

    /** The module's agent, or the reason there is none (as JSON, before any stream opens). */
    private function agent(string $module, Request $request): AiAgent|JsonResponse
    {
        $agent = AiAgent::activeFor($module)?->load('provider');

        if (! $agent || ! $agent->provider) {
            return response()->json(['message' => 'Bu iş için tanımlı bir yapay zeka ajanı yok veya ajana bir AI servisi atanmamış (Ayarlar > AI Ajanları).'], 422);
        }
        if (! $agent->isRunnableBy($request->user())) {
            return response()->json(['message' => 'Bu AI ajanını çalıştırma yetkiniz yok. Sistem yöneticinizle görüşün.'], 403);
        }

        try {
            $this->ai->guardPrivacy($agent);
        } catch (PrivacyViolationException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return $agent;
    }

    /**
     * @param  array<string, mixed>  $meta
     * @param  Closure(AiAgentSuggestion): array<string, mixed>  $result  what the "done" event carries
     * @param  bool  $silent  do not send the model's words as they come (the answer is data to be read first, not text to be shown)
     */
    private function stream(AiAgent $agent, Model $subject, Request $request, string $context, array $meta, Closure $result, bool $silent = false): StreamedResponse
    {
        $user = $request->user();

        return AiEventStream::make(function (Closure $emit) use ($agent, $subject, $user, $context, $meta, $result, $silent) {
            $emit('status', ['state' => 'preparing']);

            foreach ($this->ai->stream($agent, $subject, $user, $context, null, [], $meta) as $event) {
                match ($event['type']) {
                    'delta' => $silent ? null : $emit('delta', ['text' => $event['text']]),
                    'fallback' => $emit('status', ['state' => 'fallback', 'from' => $event['from'], 'reason' => $event['reason']]),
                    default => $emit('done', $result($event['suggestion'])),
                };
            }
        });
    }
}
