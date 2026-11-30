<?php

namespace App\Actions\Comment;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;

class CreateComment
{
    public function execute(User $user, Article $article, array $data): Comment
    {
        return Comment::create([
            'article_id' => $article->id,
            'user_id'    => $user->id,
            'parent_id'  => $data['parent_id'] ?? null,
            'content'    => $data['content'],
        ]);
    }
}
