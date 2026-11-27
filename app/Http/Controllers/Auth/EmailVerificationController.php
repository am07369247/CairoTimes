<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\SendEmailVerificationAction;
use App\Actions\Auth\VerifyEmailAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResendVerificationRequest;
use App\Http\Requests\Auth\VerifyEmailRequest;
use App\Models\User;

class EmailVerificationController extends Controller
{
    public function notice()
    {
        return view('auth.verify-email');
    }

    public function send(
        ResendVerificationRequest $request,
        SendEmailVerificationAction $action
    ) {
        $action->execute($request->user());

        return back()->with('status', __('auth.verification_sent'));
    }

    public function verify(
        VerifyEmailRequest $request,
        User $user,
        VerifyEmailAction $action
    ) {
        $verified = $action->execute($user, $request->token);

        if (! $verified) {
            return redirect()
                ->route('verification.notice')
                ->withErrors(['email' => __('auth.invalid_or_expired_link')]);
        }

        return redirect()
            ->route('login')
            ->with('status', __('auth.email_verified'));
    }
}
