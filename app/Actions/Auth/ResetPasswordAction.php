<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ResetPasswordAction
{
    public function execute(
        string $email,
        string $token,
        string $password
    ): bool {
        $user = User::where('email', $email)->first();

        if (! $user) {
            return false;
        }

        if (
            ! $user->password_reset_token ||
            ! $user->password_reset_expires ||
            now() > $user->password_reset_expires ||
            !$user->password_reset_token != hash('sha256', $token)
        ) {
            return false;
        }

        $user->update([
            'password' => Hash::make($password),
            'password_reset_token' => null,
            'password_reset_expires' => null,
        ]);

        return true;
    }
}
