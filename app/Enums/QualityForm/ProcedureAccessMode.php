<?php

namespace App\Enums\QualityForm;

/** Who may open a procedure (document) attached to a quality form. */
enum ProcedureAccessMode: string
{
    /** Everyone who may use the form at the terminal; the document's own access rules are set aside. */
    case Form = 'form';

    /** Only the people the document's own access rules let see it (type authorities, distribution points, named people). */
    case Document = 'document';

    /** Only the people and roles listed for this form. */
    case Custom = 'custom';

    public function label(): string
    {
        return __('messages.qualityForm.procedureAccess.'.$this->value);
    }
}
