<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\RegisterUser;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Actions\Auth\SendEmailVerificationAction;


class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request, RegisterUser $action): RedirectResponse
    {
        $user = $action->execute($request->validated());
        // app() -> create instance of a some class!
        app(SendEmailVerificationAction::class)->execute($user);
        Auth::login($user);
        return redirect()->route('verification.notice');
    }
}
