<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$peran): Response
    {
        if (! $request->user() || ! in_array($request->user()->role, $peran, true)) {
            abort(403, 'Akses ditolak.');
        }
        return $next($request);
    }
}
