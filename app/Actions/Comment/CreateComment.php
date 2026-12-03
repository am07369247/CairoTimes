<?php

namespace App\Actions\Comment;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use App\Notifications\NewCommentNotification;

class CreateComment
{
    public function execute(User $user, Article $article, array $data): Comment
    {
        $comment = Comment::create([
            'article_id' => $article->id,
            'user_id'    => $user->id,
            'parent_id'  => $data['parent_id'] ?? null,
            'content'    => $data['content'],
        ]);

        // Notify article author — unless they commented on their own article
        // Laravel checks the notification's via() method → returns ['database']
        // For the database channel, Laravel INSERTs a row into notifications:
        if ($article->user_id !== $user->id) {
            $article->author->notify(new NewCommentNotification($comment));
        }

        // Notify parent comment author — unless it's the article author (already notified) or self
        if ($comment->parent_id) {
            $parentAuthor = $comment->parent->user;
            if ($parentAuthor->id !== $user->id && $parentAuthor->id !== $article->user_id) {
                $parentAuthor->notify(new NewCommentNotification($comment));
            }
        }

        return $comment;
    }
}


