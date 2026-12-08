<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\DeleteCommentAsAdmin;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Actions\Admin\BulkComment;
use App\Http\Requests\Admin\BulkCommentRequest;
use App\Actions\Admin\ExportCommentsToCsv;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Comment::with(['user', 'article'])->latest();

        $this->applyFilters($query, $request);

        return view('admin.comments.index', [
            'comments' => $query->paginate(30)->withQueryString(),
            //WhereHas() give me articles that have at least one comment.
            'articles' => Article::whereHas('comments')->orderBy('title')->get(['id', 'title']),
        ]);
    }

    public function destroy(
        Comment $comment,
    ): RedirectResponse {
        Gate::authorize('delete', $comment);

        $comment->delete();

        return redirect()
            ->route('admin.comments.index')
            ->with('status', __('admin.comment_deleted'));
    }

    private function applyFilters($query, Request $request): void
    {
        if ($request->filled('article')) {
            $query->where('article_id', $request->article);
        }

        if ($request->filled('search')) {
            $query->where('content', 'LIKE', "%{$request->search}%");
        }

        if ($request->boolean('top_level')) {
            $query->whereNull('parent_id');
        }
    }

    public function bulk(BulkCommentRequest $request, BulkComment $action): RedirectResponse
    {
        $count = $action->execute($request->validated('ids'));

        return redirect()
            ->route('admin.comments.index')
            ->with('status', __('admin.bulk_deleted', ['count' => $count]));
    }


    public function export(Request $request, ExportCommentsToCsv $action): StreamedResponse
    {
        return $action->execute([
            'article'   => $request->input('article'),
            'search'    => $request->input('search'),
            'top_level' => $request->boolean('top_level'),
        ]);
    }
}
