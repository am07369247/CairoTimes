<?php

namespace App\Http\Controllers;

use App\Actions\Comment\CreateComment;
use App\Actions\Comment\UpdateComment;
use App\Actions\Comment\DeleteComment;
use App\Http\Requests\Comment\StoreCommentRequest;
use App\Http\Requests\Comment\UpdateCommentRequest;
use App\Models\Article;
use App\Models\Comment;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    public function store(
        StoreCommentRequest $request,
        Article $article,
        CreateComment $action
    ): RedirectResponse {
        $action->execute($request->user(), $article, $request->validated());

        return redirect()
            ->to(route('articles.show', $article) . '#comments')
            ->with('status', __('comments.posted'));
    }

    public function update(
    UpdateCommentRequest $request,
    Comment $comment,
    UpdateComment $action
    ): RedirectResponse {
        $action->execute($comment, $request->validated());

        return redirect()
            ->to(route('articles.show', $comment->article) . '#comments')
            ->with('status', __('comments.updated'));
    }

    public function destroy(Comment $comment, DeleteComment $action): RedirectResponse
    {
        Gate::authorize('delete', $comment);

        $article = $comment->article;
        $action->execute($comment);

        return redirect()
            ->to(route('articles.show', $article) . '#comments')
            ->with('status', __('comments.deleted'));
    }
}
