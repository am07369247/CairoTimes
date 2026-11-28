<?php

namespace App\Actions\Auth;

use App\Jobs\SendVerificationEmailJob;
use App\Models\User;
use Illuminate\Support\Str;

class SendEmailVerificationAction
{
    public function execute(User $user): void
    {
        if ($user->hasVerifiedEmail()) {
            return;
        }

        $token = Str::random(64);

        $user->update([
            'email_verification_token' => hash('sha256', $token),
            'email_verification_expires' => now()->addHour(),
        ]);

        // generate route with a specific parameters.
        $url = route('verification.verify', [
            'user' => $user->id,
            'token' => $token,
        ]);

        SendVerificationEmailJob::dispatch($user, $url);
    }
}
