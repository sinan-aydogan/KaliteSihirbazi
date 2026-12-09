<?php

namespace App\Enums\Supplier;

/** Where a supplier stands on the approved supplier list (ISO 9001 8.4.1). */
enum SupplierApprovalStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Conditional = 'conditional';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Değerlendirme Bekliyor',
            self::Approved => 'Onaylı',
            self::Conditional => 'Şartlı Onaylı',
            self::Rejected => 'Onaysız',
        };
    }

    /** Purchases may be placed with approved and conditionally approved suppliers. */
    public function canSupply(): bool
    {
        return in_array($this, [self::Approved, self::Conditional], true);
    }

    /** @return list<array{id: string, label: string}> */
    public static function options(): array
    {
        return array_map(fn (self $s) => ['id' => $s->value, 'label' => $s->label()], self::cases());
    }
}
