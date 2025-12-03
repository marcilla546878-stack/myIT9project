<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Authenticate
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if usr_id exists in session
        if (!session()->has('usr_id')) {
            // Redirect to login if not logged in
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        return $next($request);
    }
}
