<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController
{
    public function register(Request $request)
    {
    $request->validate([
        'firstname'     => 'required|string|max:255',
            'middlename'    => 'required|string|max:255',
            'lastname'      => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|min:6',
            'phone_number'  => 'required',
            'user_address'  => 'required',
    ]);

    $users = User::create([
       'firstname'     => $request->firstname,
            'middlename'    => $request->middlename,
            'lastname'      => $request->lastname,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'phone_number'  => $request->phone_number,
            'user_address'  => $request->user_address,
    ]);

    Auth::login($users);

    return redirect()->route('shop')->with('success', 'Account created successfully!');
    }
}


