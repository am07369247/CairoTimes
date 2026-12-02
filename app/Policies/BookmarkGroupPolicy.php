<?php

namespace App\Policies;

use App\Models\BookmarkGroup;
use App\Models\User;

class BookmarkGroupPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasVerifiedEmail();
    }

    public function view(User $user, BookmarkGroup $group): bool
    {
        return $user->id === $group->user_id;
    }

    public function create(User $user): bool
    {
        return $user->hasVerifiedEmail();
    }

    public function update(User $user, ?BookmarkGroup $group = null): bool
    {
        if (! $group) {
            return true;
        }

        return $user->id === $group->user_id;
    }

    public function delete(User $user, BookmarkGroup $group): bool
    {
        return $user->id === $group->user_id;
    }
}
