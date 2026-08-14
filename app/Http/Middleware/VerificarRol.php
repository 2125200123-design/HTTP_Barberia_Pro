<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarRol
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!session('role')) {
            return redirect('/login');
        }

        if (!in_array(strtolower(session('role')), array_map('strtolower', $roles))) {
            return redirect('/inicio')
                ->with('error', 'No tienes permisos para acceder.');
        }

        return $next($request);
    }
}