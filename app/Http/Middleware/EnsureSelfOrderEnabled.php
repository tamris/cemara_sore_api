<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSelfOrderEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!config('app.self_order_enabled', false)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Fitur Self-Order sedang dinonaktifkan.',
                ], 404);
            }

            return redirect()->route('customer.landing');
        }

        return $next($request);
    }
}
