<?php
use Illuminate\Support\Facades\Auth;

public function handle(Request $request, Closure $next)
{
    if (!Auth::check()) {
        return redirect()->route('login')->with('error', 'Please log in first.');
    }

    return $next($request);
}