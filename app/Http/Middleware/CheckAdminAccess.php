<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminAccess
{
    /**
     * Autorise l'accès uniquement si ?role=admin est présent dans l'URL.
     * Sinon, retourne une réponse HTTP 403 explicite.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->query('role') !== 'admin') {
            abort(403, 'Accès refusé : privilège administrateur requis (ajoutez ?role=admin à l\'URL).');
        }

        return $next($request);
    }
}
