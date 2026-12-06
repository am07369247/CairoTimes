<?php

namespace App\Actions\Admin;

use App\Models\User;

class UpdateUserStatus
{
    public function execute(User $admin, User $target, string $status): User
    {
        $target->update(['status' => $status]);

        return $target->fresh();
    }
}
