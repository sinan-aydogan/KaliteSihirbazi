<?php

namespace App\Services\Audit;

use App\Enums\AuditStatus;
use App\Models\Audit;
use App\Models\AuditChecklistAnswer;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use RuntimeException;

class AuditChecklistService
{
    public function answer(AuditChecklistAnswer $answer, array $data, User $user, array $evidenceFiles = []): AuditChecklistAnswer
    {
        $this->assertAnswerable($answer->checklist->audit);

        $answer->update([
            'answer' => $data['answer'] ?? null,
            'value' => $data['value'] ?? null,
            'notes' => $data['notes'] ?? null,
            'answered_by_id' => $user->id,
            'answered_at' => now(),
        ]);

        foreach ($evidenceFiles as $file) {
            if ($file instanceof UploadedFile) {
                $answer->addMedia($file)->toMediaCollection('evidence');
            }
        }

        return $answer;
    }

    /**
     * Saves several answers of one audit at once (the "save all" button and the
     * answers still on screen when the audit is completed). Only answers that
     * belong to the audit and actually changed are written.
     *
     * @param  array<int, array{id: int|string, answer?: ?string, value?: ?string, notes?: ?string}>  $items
     * @return int number of answers changed
     */
    public function answerMany(Audit $audit, array $items, User $user): int
    {
        $this->assertAnswerable($audit);

        $answers = AuditChecklistAnswer::whereIn('id', array_map(fn ($i) => (int) $i['id'], $items))
            ->whereHas('checklist', fn ($q) => $q->where('audit_id', $audit->id))
            ->get()
            ->keyBy('id');
        $changed = 0;

        foreach ($items as $item) {
            $answer = $answers->get((int) $item['id']);
            if (! $answer) {
                continue;
            }
            $answer->fill([
                'answer' => ($item['answer'] ?? null) ?: null,
                'value' => ($item['value'] ?? null) === '' ? null : ($item['value'] ?? null),
                'notes' => ($item['notes'] ?? null) === '' ? null : ($item['notes'] ?? null),
            ]);
            if (! $answer->isDirty()) {
                continue;
            }
            $answer->fill(['answered_by_id' => $user->id, 'answered_at' => now()])->save();
            $changed++;
        }

        return $changed;
    }

    private function assertAnswerable(Audit $audit): void
    {
        if ($audit->status !== AuditStatus::InProgress) {
            throw new RuntimeException("Soru listesi yalnızca devam eden denetimde cevaplanabilir (denetim {$audit->status->label()} durumunda).");
        }
    }
}
