<?php

namespace App\Http\Controllers;

use App\Actions\Reaction\ToggleReaction;
use App\Enums\ReactionType;
use App\Http\Requests\Reaction\ToggleReactionRequest;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;

class ReactionController extends Controller
{
    public function toggle(
        ToggleReactionRequest $request,
        Article $article,
        ToggleReaction $action
    ): RedirectResponse {
        $action->execute(
            $request->user(),
            $article,
            ReactionType::from($request->validated('type'))
        );

        return back()->with('status', __('reactions.updated'));
    }
}
