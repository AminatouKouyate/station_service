<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Middleware de vérification de rôle — bloque l'accès si le rôle de l'utilisateur ne correspond pas aux rôles autorisés. */
class RoleMiddleware
{
    /** Vérifie que l'utilisateur connecté possède l'un des rôles requis, sinon renvoie une erreur 403. */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!$request->user() || !in_array($request->user()->role, $roles)) {
            abort(403, 'Accès non autorisé.');
        }

        return $next($request);
    }
}
