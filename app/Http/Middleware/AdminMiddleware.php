<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Solo deja pasar a los usuarios con role = admin.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->user();

        if ($usuario === null || $usuario->role !== 'admin') {
            abort(403, 'Acceso restringido al administrador.');
        }

        return $next($request);
    }
}
