<?php

namespace App\Actions\Auth;

use Illuminate\Support\Facades\Auth;

class LogoutUser
{
    public function executeWeb(): void
    {
        Auth::logout();
        // Invalidates the session and clears its data
        request()->session()->invalidate();
        // Generates a new CSRF token to prevent security issues!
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
