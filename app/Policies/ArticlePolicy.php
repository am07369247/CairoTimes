<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;

/*
-Middleware = Request-level protection. Decides whether a request is allowed to reach a route or controller.

- Gate = Ability-level authorization. Decides whether a user can perform a general action, regardless of a specific database record.

- Policy = Resource-level authorization. Decides whether a user can perform an action on a specific model record.
*/

// What is a Policy?
// A Policy is a class that centralizes authorization rules.

class ArticlePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(?User $user, Article $article): bool
    {
        // If the article is published, anyone can read it.
        if ($article->status === 'published') {
            return true;
        }
        // Else the user must be authenticated, Then he is the auther or an admin!
        return $user && ($user->id === $article->user_id || $user->role === 'admin');
    }

    public function create(User $user): bool
    {
        // In Laravel, $user->hasVerifiedEmail() checks whether the email_verified_at column in your database is non-null for that user instance
        return $user->hasVerifiedEmail();
    }

    public function update(User $user, Article $article): bool
    {
        return $user->id === $article->user_id || $user->role === 'admin';
    }

    public function delete(User $user, Article $article): bool
    {
        return $user->id === $article->user_id || $user->role === 'admin';
    }
}
