<?php

namespace App\Actions\Bookmark;

use App\Models\Bookmark;
use App\Models\BookmarkGroup;
use App\Models\User;

class MoveBookmark
{
    public function execute(Bookmark $bookmark, ?BookmarkGroup $group): Bookmark
    {
        $bookmark->update([
            'bookmark_group_id' => $group?->id,
        ]);

        return $bookmark->fresh();
    }
}
