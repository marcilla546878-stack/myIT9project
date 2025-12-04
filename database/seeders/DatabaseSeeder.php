<?php
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

Role::firstOrCreate(['role_name' => 'admin']);
Role::firstOrCreate(['role_name' => 'user']);

$adminRole = Role::where('role_name', 'admin')->first();

User::firstOrCreate(
  ['email' => 'admin@example.com'],
  [
    'firstname'   => 'Admin',
    'lastname'    => 'User',
    'middlename'  => '',
    'password'    => Hash::make('password123'),
    'role_id'     => $adminRole->role_id,
    'user_status' => 'active'
  ]
);