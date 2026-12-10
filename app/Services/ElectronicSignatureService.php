<?php

namespace App\Services;

use App\Models\ElectronicSignature;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Electronic signatures: when switched on for a module, approval steps ask
 * the user's password again and leave a signature record.
 */
class ElectronicSignatureService
{
    public function required(string $module): bool
    {
        return Setting::where('code', "{$module}_electronic_signature")->value('value') === 'on';
    }

    /**
     * Validation rules for the password that confirms the signature
     *
     * @return array<string, list<string>>
     */
    public function rules(string $module): array
    {
        return $this->required($module) ? ['password' => ['required', 'current_password']] : [];
    }

    public function sign(User $user, Model $subject, string $meaning, ?string $note, Request $request): ElectronicSignature
    {
        $signature = new ElectronicSignature([
            'user_id' => $user->id,
            'signer_name' => $user->name,
            'signable_type' => $subject->getMorphClass(),
            'signable_id' => $subject->getKey(),
            'meaning' => $meaning,
            'note' => $note,
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
            'signed_at' => now()->startOfSecond(),
        ]);
        $signature->hash = $signature->computeHash();
        $signature->save();

        return $signature;
    }

    /** @return array<int, array<string, mixed>> */
    public function listFor(Model $subject): array
    {
        return ElectronicSignature::where('signable_type', $subject->getMorphClass())->where('signable_id', $subject->getKey())
            ->orderBy('signed_at')->get()
            ->map(fn (ElectronicSignature $s) => [
                'id' => $s->id, 'signer' => $s->signer_name, 'meaning' => $s->meaningLabel(), 'note' => $s->note,
                'signed_at' => $s->signed_at->toIso8601String(), 'intact' => $s->isIntact(),
            ])->values()->all();
    }
}
