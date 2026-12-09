<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class FiscalMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->activo || !$user->role || $user->role->nombre !== 'Fiscal') {
            abort(403, 'Acceso denegado. Solo el Fiscal puede acceder a esta sección.');
        }

        return $next($request);
    }
}
