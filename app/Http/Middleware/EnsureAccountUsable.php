<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * A passive account is signed out at its next request; an account with a
 * temporary password can only reach the change-password screen.
 */
class EnsureAccountUsable
{
    private const ALLOWED_ROUTES = ['password.change', 'password.change.update', 'logout'];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user) {
            return $next($request);
        }

        if (! $user->is_active) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['email' => 'Hesabınız pasif durumda. Sistem yöneticinize başvurun.']);
        }

        if ($user->must_change_password && ! $request->routeIs(...self::ALLOWED_ROUTES)) {
            return $request->expectsJson() && ! $request->header('X-Inertia')
                ? response()->json(['message' => 'Parolanızı değiştirmeniz gerekiyor.'], 423)
                : redirect()->route('password.change');
        }

        return $next($request);
    }
}
