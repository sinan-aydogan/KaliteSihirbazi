<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Fortify\PasswordValidationRules;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

/** First sign-in with a temporary password: the user picks their own. */
class ChangeTemporaryPasswordController extends Controller
{
    use PasswordValidationRules;

    public function edit(Request $request): Response|RedirectResponse
    {
        if (! $request->user()->must_change_password) {
            return redirect()->route('dashboard');
        }

        return Inertia::render('Auth/ChangeTemporaryPassword');
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'password' => $this->passwordRules(),
        ]);

        $user = $request->user();
        if (Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages(['password' => 'Yeni parola geçici paroladan farklı olmalı.']);
        }

        $user->forceFill([
            'password' => Hash::make($data['password']),
            'must_change_password' => false,
        ])->save();
        AuditLog::record($user, 'password_changed');

        return redirect()->route('dashboard')->with('message', ['type' => 'success', 'content' => 'Parolanız kaydedildi.']);
    }
}
