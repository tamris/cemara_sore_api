<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsSupervisorOrAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user() ?? Auth::user();

        if ($user && in_array($user->role, ['admin', 'owner', 'supervisor'], true)) {
            return $next($request);
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Fitur ini khusus Supervisor / Admin / Owner.',
            ], 403);
        }

        abort(403, 'AKSES DITOLAK. Halaman ini khusus Supervisor / Admin / Owner.');
    }
}
