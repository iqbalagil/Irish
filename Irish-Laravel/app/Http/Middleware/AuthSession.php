<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthSession
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('username') || (!session('user_id') && !session('admin_id'))) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['error' => 'Autentikasi diperlukan.'], 401);
            }

            return redirect()->route('login');
        }

        return $next($request);
    }
}
