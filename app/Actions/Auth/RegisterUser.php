<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;


class RegisterUser
{
    // why use an action class instead of registering the user directly in the controller?
    // 1. Logic lives in one place. Web controller calls it. API controller calls it. CLI command calls it. Zero duplication.
    // 2. Cleaner controller code (separation of concerns)
    // 3. Easier Unit Testing

    public function execute(array $data): User
    {
        return User::create([
            'firstname' => $data['firstname'],
            'lastname'  => $data['lastname'],
            'username'  => $data['username'],
            'email'     => $data['email'],
            'password'  => Hash::make($data['password']),
            'phone'     => $data['phone'] ?? null,
        ]);
    }
}
