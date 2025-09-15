<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // If not logged in redirect to login
        if (!auth()->check()) {
            return redirect()->route('login')->withErrors([
                'email' => 'Please login as admin to continue.'
            ]);
        }

        // If logged in but not admin or not verified → logout and redirect
        if (auth()->user()->role !== 'admin' || !auth()->user()->email_verified_at) {
            auth()->logout();
            return redirect()->route('login')->withErrors([
                'email' => 'You are not allowed to login from here.'
            ]);
        }

        return $next($request);
    }
}
