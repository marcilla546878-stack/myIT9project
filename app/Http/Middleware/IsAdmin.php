<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Check if user is logged in
        if ($request->user() && $request->user()->role === 'admin') {
            return $next($request);
        }

        // If not admin, redirect to admin login or home
        return redirect()->route('admin.login')->with('error', 'Access denied.');
    }
}
