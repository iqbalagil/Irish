<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('username') || (!session('user_id') && !session('admin_id'))) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['error' => 'Autentikasi diperlukan.'], 401);
            }

            return redirect()->route('login');
        }

        if (session('role') !== 'admin') {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['error' => 'Akses ditolak. Khusus admin.'], 403);
            }

            abort(403, 'Akses ditolak. Halaman ini khusus admin.');
        }

        return $next($request);
    }
}
