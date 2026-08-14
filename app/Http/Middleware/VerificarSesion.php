<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarSesion
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('role')) {
            return redirect('/login')
                ->with('error', 'Debes iniciar sesión para acceder.');
        }

        return $next($request);
    }
}