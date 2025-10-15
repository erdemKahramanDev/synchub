<?php

namespace App\Traits;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

trait CreateUsersTrait
{
    public function createUser(array $data)
    {
        // Verileri doğrula
        $this->validateUserData($data);

        // Kullanıcı oluştur
        return User::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'is_admin' => 0,
            'type_id' => $data['department'],
            'avatar' => $this->uploadAvatar($data['avatar'] ?? null),
            'created_at' => now('Europe/istanbul'),
            
        ]);
    }

    protected function validateUserData(array $data)
    {
        $validator = Validator::make($data, [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'department' => 'required|exists:user_types,id',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }

    protected function uploadAvatar($avatar)
    {
        if ($avatar) {
            
            $originalName = $avatar->getClientOriginalName();

            
            $path = $avatar->storeAs('avatars', $originalName, 'public');
            $fullPath = 'storage/' . $path;
            return $fullPath;

        }

        return null; 
    }
}
