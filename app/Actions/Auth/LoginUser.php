<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginUser
{
    public function execute(array $credentials): User
    {
        // Auth::attempt() — hashes the password, compares with the DB, logs in on success. Returns false on mismatch.
        if (! Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        // Regenerate the session only when a session is available (web authentication).
        // cuz this Action class both web & api
        // web routes has sessions by default, apis don't!
        if(request()->hasSession()) {
           request()->session()->regenerate();
        }

        return Auth::user();
    }
}
