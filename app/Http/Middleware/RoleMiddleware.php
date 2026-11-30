<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$peran): Response
    {
        $peranPengguna = $request->user()?->peran?->value;

        abort_unless($peranPengguna !== null && in_array($peranPengguna, $peran, true), 403);

        return $next($request);
    }
}
