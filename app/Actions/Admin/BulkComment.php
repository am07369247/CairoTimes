<?php

namespace App\Actions\Admin;

use App\Models\Comment;

class BulkComment
{
    public function execute(array $ids): int
    {
        $comments = Comment::whereIn('id', $ids)->get();
        $count = 0;

        foreach ($comments as $comment) {
            $comment->delete();  // cascade removes replies
            $count++;
        }

        return $count;
    }
}
