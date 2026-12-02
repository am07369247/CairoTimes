<?php

namespace App\Http\Controllers;

use App\Actions\Follow\ToggleFollow;
use App\Models\User;
use App\Models\Follow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\RedirectResponse;

class FollowController extends Controller
{
    public function toggle(Request $request, User $user, ToggleFollow $action): RedirectResponse
    {
        Gate::authorize('create', Follow::class);

        if ($request->user()->id === $user->id) {
            abort(403, 'You cannot follow yourself.');
        }
        
        $action->execute($request->user(), $user);

        return back();
    }
}
