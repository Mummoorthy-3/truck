<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminSecretMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $secret = config('app.admin_secret');

        if (!$secret || $request->header('X-Admin-Secret') !== $secret) {
            return response()->json(['error' => 'Forbidden.'], 403);
        }

        return $next($request);
    }
}
