<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\ResetPasswordAction;
use App\Actions\Auth\SendPasswordResetAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;

class PasswordResetController extends Controller
{
    public function create()
    {
        return view('auth.forgot-password');
    }

    public function send(
        ForgotPasswordRequest $request,
        SendPasswordResetAction $action
    ) {
        $action->execute($request->email);

        return back()->with(
            'status',
            __('auth.password_reset_link_sent')
        );
    }

    public function edit(string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => request('email'),
        ]);
    }

    public function update(
        ResetPasswordRequest $request,
        ResetPasswordAction $action
    ) {
        $reset = $action->execute(
            $request->email,
            $request->token,
            $request->password
        );

        if (! $reset) {
            return back()->withErrors([
                'email' => __('auth.invalid_or_expired_link'),
            ]);
        }

        return redirect()
            ->route('login')
            ->with('status', __('auth.password_reset_success'));
    }
}
