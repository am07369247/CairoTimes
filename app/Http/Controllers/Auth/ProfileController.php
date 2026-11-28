<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\UpdateProfile;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(): View
    {
        return view('auth.profile.show', ['user' => auth()->user()]);
    }

    public function edit(): View
    {
        return view('auth.profile.edit', ['user' => auth()->user()]);
    }

    public function update(UpdateProfileRequest $request, UpdateProfile $action): RedirectResponse
    {
        $action->execute($request->user(), $request->validated());

        return redirect()
            ->route('profile.show')
            ->with('status', __('auth.profile_updated'));
    }
}
