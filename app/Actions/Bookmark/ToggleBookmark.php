<?php

namespace App\Actions\Bookmark;

use App\Models\Article;
use App\Models\Bookmark;
use App\Models\User;

class ToggleBookmark
{
    public function execute(
        User $user,
        Article $article,
        ?int $groupId = null
    ): ?Bookmark {
        $existing = Bookmark::where('user_id', $user->id)
            ->where('article_id', $article->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return null;
        }

        return Bookmark::create([
            'user_id'           => $user->id,
            'article_id'        => $article->id,
            'bookmark_group_id' => $groupId,
        ]);
    }
}
