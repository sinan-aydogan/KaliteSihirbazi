<?php

namespace App\Enums\Document;

enum DocumentAuthorityRole: string
{
    case Author = 'author';
    case Reviewer = 'reviewer';
    case Approver = 'approver';
    case Viewer = 'viewer';

    public function label(): string
    {
        return __('document.role.'.$this->value);
    }

    public static function values(): array
    {
        return array_map(fn (self $case) => $case->value, self::cases());
    }
}
