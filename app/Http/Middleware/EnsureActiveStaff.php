<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveStaff
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->is_active) {
            Auth::guard('api')->logout();

            return response()->json([
                'error' => 'ACCOUNT_INACTIVE',
                'message' => 'Akun petugas tidak aktif.',
            ], 403);
        }

        return $next($request);
    }
}
