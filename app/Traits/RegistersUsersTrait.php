<?php

namespace App\Traits;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

trait RegistersUsersTrait
{
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'firstname' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'department' => 'required|exists:user_types,id',
            'userid' => ['required', 'exists:user_types,id'], 
        ]);
    }

    protected function create(array $data)
    {
        return User::create([
            'first_name' => $data['firstname'],
            'last_name' => $data['lastname'],
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'department' => $data['userid'],
            'join_date' => now(),
            'status'=> 1,
            'department'=>$data['userid'],
            'created_at' => now('Europe/Istanbul'),
            'updated_at' => now('Europe/Istanbul'),
        ]);
    }
}
