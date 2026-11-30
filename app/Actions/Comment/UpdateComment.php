<?php

namespace App\Actions\Comment;

use App\Models\Comment;

class UpdateComment
{
    public function execute(Comment $comment, array $data): Comment
    {
        $comment->update([
            'content' => $data['content'],
        ]);

        return $comment->fresh();
    }
}
