<?php

namespace App\Actions\Auth;

use App\Models\User;

class VerifyEmailAction
{
    public function execute(User $user, string $token): bool
    {
        if ($user->email_verified_at) {
            return true;
        }

        if (
            ! $user->email_verification_token ||
            ! $user->email_verification_expires ||
            now() > $user->email_verification_expires ||
            $user->email_verification_token != hash('sha256', $token)
        ) {
            return false;
        }

        $user->update([
            'email_verified_at' => now(),
            'email_verification_token' => null,
            'email_verification_expires' => null,
        ]);

        return true;
    }
}
