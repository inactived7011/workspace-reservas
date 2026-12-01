<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Valida que el usuario autenticado tenga el rol requerido para acceder a la ruta.
     *
     * @param  Request  $request
     * @param  Closure  $next
     * @param  string   $role  Rol exigido ('admin' o 'cliente')
     * @return Response
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! $request->user() || $request->user()->role !== $role) {
            abort(403, 'Acceso denegado: no tienes permisos para ingresar a esta sección.');
        }

        return $next($request);
    }
}