<?php

namespace App\Actions\Reaction;

use App\Enums\ReactionType;
use App\Models\Article;
use App\Models\Reaction;
use App\Models\User;
use App\Notifications\NewReactionNotification;

class ToggleReaction
{
    public function execute(User $user, Article $article, ReactionType $type): ?Reaction
    {
        $existing = Reaction::where('user_id', $user->id)
            ->where('article_id', $article->id)
            ->first();

        // Same type clicked → remove
        if ($existing && $existing->type === $type) {
            $existing->delete();
            return null;
        }

        // Different type → update
        if ($existing) {
            $existing->update(['type' => $type]);
            $reaction = $existing->fresh();
        }
        // No reaction → create
        else {
            $reaction = Reaction::create([
                'user_id'    => $user->id,
                'article_id' => $article->id,
                'type'       => $type,
            ]);
        }

        // Notify article author — unless they reacted to their own article
        if ($article->user_id !== $user->id) {
            $article->author->notify(new NewReactionNotification($reaction));
        }

        return $reaction;
    }
}
