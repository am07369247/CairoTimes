<?php

namespace App\Actions\Auth;

use Illuminate\Support\Facades\Auth;

class LogoutUser
{
    public function executeWeb(): void
    {

        Auth::logout();

        // destroys the session data (new ID, empty data)
        request()->session()->invalidate();
        // new CSRF token. If you don't, the old token could be replayed.
        request()->session()->regenerateToken();
    }

    public function executeApi(): void
    {
        $token = request()->user()->currentAccessToken();

        if ($token) {
            $token->delete();
        }
    }
}
