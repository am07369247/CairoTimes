<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use App\Actions\Admin\BulkArticle;
use App\Http\Requests\Admin\BulkArticleRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Actions\Admin\ExportArticlesToCsv;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Article::with(['author', 'category'])->latest();

        $this->applyFilters($query, $request);

        return view('admin.articles.index', [
            // withQueryString() is used to keep the query parameters in the pagination links
            'articles'   => $query->paginate(25)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
            'tags'       => Tag::orderBy('name')->get(),
            'authors'    => User::whereHas('articles')->orderBy('firstname')->get(['id', 'firstname', 'lastname']),
        ]);
    }

    public function destroy(
        Article $article,
    ): RedirectResponse {

        Gate::authorize('delete', $article);

        $article->delete();

        return redirect()
            ->route('admin.articles.index')
            ->with('status', __('admin.article_deleted'));
    }

    private function applyFilters($query, Request $request): void
    {
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('author')) {
            $query->where('user_id', $request->author);
        }

        if ($request->filled('tag')) {
           $query->whereHas('tags', fn ($q) => $q->where('tags.id', $request->tag));
        }

        if ($request->filled('search')) {
            $query->where('title', 'LIKE', "%{$request->search}%");
        }
    }

    public function bulk(BulkArticleRequest $request, BulkArticle $action): RedirectResponse
    {
        $count = $action->execute(
            $request->validated('ids'),
            $request->validated('action')
        );

        $message = match ($request->validated('action')) {
            'delete'  => __('admin.bulk_deleted', ['count' => $count]),
            'publish' => __('admin.bulk_published', ['count' => $count]),
            'draft'   => __('admin.bulk_drafted', ['count' => $count]),
            'archive' => __('admin.bulk_archived', ['count' => $count]),
        };

        return redirect()
            ->route('admin.articles.index')
            ->with('status', $message);
    }



    public function export(Request $request, ExportArticlesToCsv $action): StreamedResponse
    {
        return $action->execute([
            // passing the filters!
            'status'   => $request->input('status'),
            'category' => $request->input('category'),
            'author'   => $request->input('author'),
            'search'   => $request->input('search'),
        ]);
    }
}
