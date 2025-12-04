<?php
use Illuminate\Support\Facades\Auth;

public function handle(Request $request, Closure $next)
{
    $user = $request->user();

    if ($user && $user->role && strtolower($user->role->role_name) === 'admin') {
        return $next($request);
    }

    return redirect()->route('login')->with('error', 'Access denied.');
}