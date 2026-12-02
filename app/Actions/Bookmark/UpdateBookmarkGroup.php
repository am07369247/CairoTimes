<?php

namespace App\Actions\Bookmark;

use App\Models\BookmarkGroup;

class UpdateBookmarkGroup
{
    public function execute(BookmarkGroup $group, array $data): BookmarkGroup
    {
        $group->update([
            'name'        => $data['name'],
            'description' => $data['description'] ?? null,
        ]);

        return $group->fresh();
    }
}
