<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAuthenticated
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'require_login' => true,
                    'message' => 'Silakan masuk menggunakan akun untuk menyimpan data.',
                ], 401);
            }

            return redirect()
                ->route('login')
                ->with('success', 'Silakan login terlebih dahulu.');
        }

        return $next($request);
    }
}