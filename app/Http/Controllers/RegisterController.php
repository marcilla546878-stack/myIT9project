<?php
public function register(Request $request)

{
    $request->validate([
        'firstname'            => 'required|string|max:255',
        'lastname'             => 'required|string|max:255',
        'email'                => 'required|email|unique:users,email',
        'password'             => 'required|min:6|confirmed',
    ]);

    $user = User::create([
        // don't set user_id; DB will auto-increment
        'firstname'  => $request->firstname,
        'middlename' => $request->middlename ?? null,
        'lastname'   => $request->lastname,
        'email'      => $request->email,
        'password'   => Hash::make($request->password),
        'role_id'    => 2, // e.g. 2 for regular user; ensure this exists in roles table
    ]);

    Auth::login($user);

    return redirect()->route('shop')->with('success', 'Account created successfully!');
}