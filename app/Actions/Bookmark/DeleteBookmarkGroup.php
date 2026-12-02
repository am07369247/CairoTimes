<?php

namespace App\Actions\Bookmark;

use App\Models\BookmarkGroup;

class DeleteBookmarkGroup
{
    public function execute(BookmarkGroup $group): void
    {
        // Bookmarks survive — bookmark_group_id becomes null via FK
        $group->delete();
    }
}
