<?php

namespace App\Services\Document\Ai;

use App\Models\Setting;

/**
 * Switches of the document AI that an administrator turns at run time (no deployment needed):
 *  - scoring: submitted versions are scored by the review agent (on by default once an agent and criteria exist);
 *  - auto approval: the system may approve or return versions by itself under an approval rule set (OFF by default).
 * The second is the emergency stop: off, every version goes to the people exactly as before.
 */
class DocumentAiSettings
{
    private const MODULE = 'document';

    public function scoringEnabled(): bool
    {
        return $this->get('document_ai.scoring', true);
    }

    public function autoApprovalEnabled(): bool
    {
        return $this->get('document_ai.auto_approval', false);
    }

    public function setScoring(bool $on): void
    {
        $this->put('document_ai.scoring', $on);
    }

    public function setAutoApproval(bool $on): void
    {
        $this->put('document_ai.auto_approval', $on);
    }

    private function get(string $code, bool $default): bool
    {
        $value = Setting::where('code', $code)->value('value');

        return $value === null ? $default : $value === '1';
    }

    private function put(string $code, bool $on): void
    {
        Setting::updateOrCreate(['code' => $code], ['module' => self::MODULE, 'type' => 'boolean', 'value' => $on ? '1' : '0']);
    }
}
