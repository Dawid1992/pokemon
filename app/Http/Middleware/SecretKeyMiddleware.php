<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SecretKeyMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $key = $request->header('X-SUPER-SECRET-KEY');

        if ($key !== config('app.secret_key')) {
            return response()->json(['message' => 'Brak dostępu.'], 401);
        }

        return $next($request);
    }
}