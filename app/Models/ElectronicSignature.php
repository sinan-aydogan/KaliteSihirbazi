<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

/**
 * A record approved with the signer's password: who, what, why and when,
 * with a hash that ties these together.
 *
 * @property int $user_id
 * @property string $signer_name
 * @property string $signable_type
 * @property int $signable_id
 * @property string $meaning
 * @property ?string $note
 * @property ?string $ip_address
 * @property ?string $user_agent
 * @property string $hash
 * @property Carbon $signed_at
 */
class ElectronicSignature extends Model
{
    public const MEANINGS = [
        'reviewed' => 'İnceledim, uygundur',
        'review_rejected' => 'İnceledim, uygun değildir',
        'approved' => 'Onaylıyorum',
        'rejected' => 'Reddediyorum',
        'verified_effective' => 'Doğruladım: etkili',
        'verified_ineffective' => 'Doğruladım: etkisiz',
    ];

    protected $guarded = ['id'];

    protected $casts = ['signed_at' => 'datetime'];

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return MorphTo<Model, $this> */
    public function signable(): MorphTo
    {
        return $this->morphTo();
    }

    public function meaningLabel(): string
    {
        return self::MEANINGS[$this->meaning] ?? $this->meaning;
    }

    /** Recomputes the hash from the stored fields */
    public function computeHash(): string
    {
        return hash('sha256', implode('|', [
            $this->user_id, $this->signer_name, $this->signable_type, $this->signable_id,
            $this->meaning, (string) $this->note, $this->signed_at->toIso8601String(), config('app.key'),
        ]));
    }

    public function isIntact(): bool
    {
        return hash_equals($this->hash, $this->computeHash());
    }
}
