<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Middleware de vérification de compte actif — déconnecte l'utilisateur si son compte a été bloqué. */
class CheckUserActive
{
    /** Vérifie que le compte utilisateur est actif. Si bloqué, déconnexion forcée avec message d'erreur. */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && !$request->user()->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Votre compte a été bloqué. Contactez l\'administrateur.',
            ]);
        }

        return $next($request);
    }
}
