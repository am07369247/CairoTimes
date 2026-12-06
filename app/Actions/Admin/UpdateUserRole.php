<?php

namespace App\Actions\Admin;

use App\Models\User;

class UpdateUserRole
{
    public function execute(User $admin, User $target, string $role): User
    {
        $target->update(['role' => $role]);

        return $target->fresh();
    }
}
