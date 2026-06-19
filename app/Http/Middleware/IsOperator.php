<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsOperator
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check() || !Auth::user()->is_operator) {
            abort(403, 'Acesso não autorizado. Apenas operadores podem aceder a esta página.');
        }

        return $next($request);
    }
}
