<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->role !== $role) {
            // Jika admin mencoba akses area warga, arahkan ke dashboard admin
            if ($user->isAdmin() && $role === 'warga') {
                return redirect()->route('admin.dashboard');
            }

            abort(403, 'Akses ditolak: Halaman ini khusus untuk peran '.strtoupper($role).'.');
        }

        return $next($request);
    }
}
