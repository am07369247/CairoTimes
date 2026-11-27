<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\LogoutUser;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class LogoutController extends Controller
{
    // Why __invoke: Single-purpose controller — no need for method names. Access via [LogoutController::class] (not [LogoutController::class, 'method']).

    public function __invoke(LogoutUser $action): RedirectResponse
    {
        $action->executeWeb();

        return redirect('/')->with('success', 'You have been logged out.');
    }
}
