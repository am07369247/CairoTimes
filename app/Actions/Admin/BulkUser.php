<?php

namespace App\Actions\Admin;

use App\Models\User;

class BulkUser
{
    public function execute(User $admin, array $ids, string $action): int
    {
        // Never operate on the acting admin themselves
        // array_diff make sure that $admin->id doesn't exist.
        $ids = array_diff($ids, [$admin->id]);

        if (empty($ids)) {
            return 0;
        }

        $status = match ($action) {
            'suspend'  => 'suspended',
            'activate' => 'active',
        };

        return User::whereIn('id', $ids)->update(['status' => $status]);
    }
}
