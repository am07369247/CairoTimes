<?php

namespace App\Actions\Reaction;

use App\Enums\ReactionType;
use App\Models\Article;
use App\Models\User;

class GetArticleReactions
{
    public function execute(Article $article, ?User $user): array
    {
        $counts = $article->reactions()
             // selectRaw('type, COUNT(*) as count') and groupBy('type') compute counts per reaction type in a single database query.
            ->selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            // pluck('count', 'type') builds a collection keyed by type (for example, 'like') with count as values.
            ->pluck('count', 'type')
            ->toArray();

        $userReaction = null;
        if ($user) {
            $reaction = $article->reactions()->where('user_id', $user->id)->first();
            $userReaction = $reaction?->type;
        }

        return [
            'counts'       => $counts,
            'userReaction' => $userReaction,
        ];
    }
}
