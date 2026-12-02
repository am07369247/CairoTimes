<?php

namespace App\Actions\Bookmark;

use App\Models\BookmarkGroup;
use App\Models\User;

class CreateBookmarkGroup
{
    public function execute(User $user, array $data): BookmarkGroup
    {
        return BookmarkGroup::create([
            'user_id'     => $user->id,
            'name'        => $data['name'],
            'description' => $data['description'] ?? null,
        ]);
    }
}
