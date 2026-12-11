<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        abort_unless($user && in_array(strtolower($user->role), $roles, true), 403, 'Anda tidak memiliki hak akses.');
        abort_if(($user->status_akun ?? 'aktif') !== 'aktif', 403, 'Akun Anda belum aktif.');
        return $next($request);
    }
}
