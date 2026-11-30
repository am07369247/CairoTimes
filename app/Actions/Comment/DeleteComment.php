<?php

namespace App\Actions\Comment;

use App\Models\Comment;

class DeleteComment
{
    public function execute(Comment $comment): void
    {
        $comment->delete();
    }
}
