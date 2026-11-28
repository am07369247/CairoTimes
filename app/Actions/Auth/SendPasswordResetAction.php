<?php

namespace App\Actions\Auth;

use App\Jobs\SendPasswordResetEmailJob;
use App\Models\User;
use Illuminate\Support\Str;

class SendPasswordResetAction
{
    public function execute(string $email): void
    {
        $user = User::where('email',$email)->first();

        // Do not reveal whether an email address exists.
        if (!$user) {
            return;
        }

        $token = Str::random(64);
        
        $user->update([
            'password_reset_token' => hash('sha256', $token),
            'password_reset_expires' => now()->addMinutes(15),
        ]);

        $url = route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]);

        SendPasswordResetEmailJob::dispatch($user, $url);
    }
}
