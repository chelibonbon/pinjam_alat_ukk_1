<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        switch ($role) {
            case 'admin':
                if (!$user->isAdmin()) {
                    abort(403, 'Unauthorized');
                }
                break;
            case 'petugas':
                if (!$user->isPetugas() && !$user->isAdmin()) {
                    abort(403, 'Unauthorized');
                }
                break;
            case 'peminjam':
                if (!$user->isPeminjam() && !$user->isPetugas() && !$user->isAdmin()) {
                    abort(403, 'Unauthorized');
                }
                break;
        }

        return $next($request);
    }
}
