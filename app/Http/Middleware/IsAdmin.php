<?php
namespace App\Http\Middleware;

use Illuminate\Support\Facades\Auth;
use Closure;
use Illuminate\Http\Request;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $users = $request->user();

        if ($users && $users->role && strtolower($users->role->role_name) === 'admin') {
            return $next($request);
        }

        return redirect()->route('login')->with('error', 'Access denied.');
    }
}

