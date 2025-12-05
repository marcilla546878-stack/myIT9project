<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login'); // resources/views/auth/login.blade.php
    }


public function login(Request $request)
{
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required'
    ]);

    $credentials = $request->only('email', 'password');
    
    if (Auth::attempt(credentials: $credentials)) {
        $request->session()->regenerate();

        // Get authenticated user
        $user = Auth::user();
        
        // Redirect admin to dashboard, others to home
        if ($user->role_id == 1) {
            return redirect()->route('admin.dashboard')->with('success', 'Logged in as admin!');
        }

        return redirect()->route('home')->with('success', 'Logged in successfully!');
    }

    return back()->withErrors([
        'email' => 'Invalid email or password.',
    ])->withInput();
}

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'You are logged out.');
    }
}
