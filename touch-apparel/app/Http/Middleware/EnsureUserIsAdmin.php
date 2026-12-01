<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Hanya administrator aktif yang boleh masuk area admin.
     * Pengecekan dilakukan di server, bukan dengan menyembunyikan menu.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->role !== 'admin' || ! $user->is_active) {
            abort(403, 'Anda tidak memiliki akses ke halaman administrator.');
        }

        return $next($request);
    }
}
