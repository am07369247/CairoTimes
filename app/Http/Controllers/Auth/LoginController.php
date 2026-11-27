<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\LoginUser;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request, LoginUser $action): RedirectResponse
    {
        $user  = $action->execute($request->validated());

        // redirect()->intended('/') — if the user was redirected to login from /articles/create, they go back there after login. / is the fallback.
        return redirect()->intended('/')->with('success', 'Welcome back!');
    }
}
