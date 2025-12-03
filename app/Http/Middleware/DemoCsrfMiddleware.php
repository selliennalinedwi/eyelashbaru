<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DemoCsrfMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // For demo purposes, skip CSRF for login and register routes
        if ($request->is('login') || $request->is('register')) {
            return $next($request);
        }

        // For other routes, use the default CSRF behavior
        return $next($request);
    }
}
