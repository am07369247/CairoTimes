<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    // an admin can't demote themselves. Prevents the "only admin accidentally locks themselves out" scenario.
    public function manageRole(User $actor, User $target): bool
    {
        // Admins can change anyone's role — except their own (prevents lockout)
        return $actor->role === 'admin' && $actor->id !== $target->id;
    }

    public function manageStatus(User $actor, User $target): bool
    {
        // Admins can suspend anyone — except themselves
        return $actor->role === 'admin' && $actor->id !== $target->id;
    }
}
