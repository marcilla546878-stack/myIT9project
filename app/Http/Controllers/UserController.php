<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Show user profile
    public function profile()
    {
        $users = Auth::users();
        return view('profile', compact('users'));
    }

    // Update profile info
    public function updateProfile(Request $request)
    {
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname'  => 'required|string|max:255',
            'email'     => 'required|email',
        ]);

        $users = Auth::users();
        $users->firstname = $request->firstname;
        $users->lastname  = $request->lastname;
        $users->email     = $request->email;
        $users->save();

        return redirect()->back()->with('status', 'Profile updated successfully!');
    }

    // Update password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password'      => 'required',
            'new_password'          => 'required|min:6',
            'confirm_new_password'  => 'required|same:new_password',
        ]);

        $users = Auth::users();

        if (!Hash::check($request->current_password, $users->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $users->password = Hash::make($request->new_password);
        $users->save();

        return redirect()->back()->with('status', 'Password updated successfully!');
    }
}
