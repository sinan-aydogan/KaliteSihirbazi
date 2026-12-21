<?php

namespace App\Services\QualityForm;

use App\Enums\QualityForm\ProcedureAccessMode;
use App\Models\Document\Document;
use App\Models\QualityForm\QualityFormProcedure;
use App\Models\User;

/**
 * Whether a person may open a procedure (document) attached to a quality form. Each attachment says how:
 *  - form: everyone who may use the form at the terminal (the document's own rules are set aside),
 *  - document: only those the document's own rules let see it (type authorities, distribution points, named people, closed documents),
 *  - custom: only the people and roles listed for this attachment.
 * Administrators may always open them. A form's own document, shown when no procedure is attached, follows the form.
 */
class ProcedureAccessService
{
    public function allows(User $user, Document $document, ?QualityFormProcedure $attachment): bool
    {
        if ($user->hasRole(['Sistem Yöneticisi', 'Kalite Yöneticisi'])) {
            return true;
        }

        return match ($attachment?->access_mode ?? ProcedureAccessMode::Form) {
            ProcedureAccessMode::Form => true,
            ProcedureAccessMode::Document => $user->can('view', $document),
            ProcedureAccessMode::Custom => $this->inList($user, $attachment),
        };
    }

    private function inList(User $user, QualityFormProcedure $attachment): bool
    {
        if (in_array($user->id, array_map('intval', $attachment->allowed_user_ids ?? []), true)) {
            return true;
        }

        $roleIds = array_map('intval', $attachment->allowed_role_ids ?? []);

        return $roleIds !== [] && $user->roles()->whereIn('roles.id', $roleIds)->exists();
    }
}
