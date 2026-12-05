<?php

namespace App\Http\Controllers;

use App\Actions\Article\CreateArticle;
use App\Actions\Article\UpdateArticle;
use App\Http\Requests\Article\StoreArticleRequest;
use App\Http\Requests\Article\UpdateArticleRequest;
use App\Models\Article;
use App\Models\Category;
use App\Models\Media;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Actions\Reaction\GetArticleReactions;
use App\Actions\Article\RenderArticleContent;
use Illuminate\Support\Facades\Gate;


class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $articles = Article::where('status', 'published')
            // Eager loading preventing N+1 Problems
            ->with(['author', 'category'])

            // when() is a Laravel query builder helper that runs a callback only when the first argument is "truthy"

            // If a category query parameter is present, filters articles by category_id.

            // $q it's for query params!
            ->when($request->category, fn ($q) => $q->where('category_id',
            // get's the value from the url params!
            $request->category))

            // whereHas('tags', ...) is a filter check: "Does this article have a tag matching $request->tag?" If yes, keep the article; if no, skip the article.
            ->when($request->tag, fn ($q) => $q->whereHas('tags', fn ($t) => $t->where('slug', $request->tag)))
            ->latest()
            ->paginate(12);

        return view('articles.index', [
            'articles'   => $articles,
            'categories' => Category::withCount(['articles' => fn ($q) => $q->where('status', 'published')])->get(),
        ]);
    }

    public function show(Article $article, GetArticleReactions $getReactions, RenderArticleContent $renderContent): View
    {
        Gate::authorize('view', $article);

        $article->load([
            'author',
            'category',
            'tags',
            'comments' => fn ($q) => $q->whereNull('parent_id')->latest(),
            'comments.user',
            'comments.replies.user',
        ]);

        $user = auth()->user();
        // $bookmarkGroups: Fetches the user's bookmark folders sorted alphabetically by name (or an empty collection collect() for guests) so the UI can show a group dropdown.
        $bookmarkGroups = $user
            ? $user->bookmarkGroups()->orderBy('name')->get()
            : collect();

        $bookmark = $user
            ? $user->bookmarks()->with('group')->where('article_id', $article->id)->first()
            : null;

        return view('articles.show', [
            'article'        => $article,
            'reactions'      => $getReactions->execute($article, $user),
            'bookmarkGroups' => $bookmarkGroups,
            'bookmark'       => $bookmark,
            'renderedContent' => $renderContent->execute($article),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Article::class);

        return view('articles.create', [
            'categories' => Category::orderBy('name')->get(),
            'tags'       => Tag::orderBy('name')->get(),
        ]);
    }

    public function store(StoreArticleRequest $request, CreateArticle $action): RedirectResponse
    {
        $article = $action->execute($request->user(), $request->validated());

        return redirect()
            ->route('articles.show', $article)
            ->with('status', $article->status === 'published'
                ? __('articles.published_success')
                : __('articles.draft_saved'));
    }

    public function edit(Article $article): View
    {
        Gate::authorize('update', $article);
        preg_match_all('/\[\[media:(\d+)\]\]/', $article->content ?? '', $matches);

        return view('articles.edit', [
            'article'    => $article->load('tags'),
            'categories' => Category::orderBy('name')->get(),
            'tags'       => Tag::orderBy('name')->get(),
            'articleMedia' => Media::whereIn('id', $matches[1] ?? [])->get(),
        ]);
    }

    public function update(UpdateArticleRequest $request, Article $article, UpdateArticle $action): RedirectResponse
    {
        $action->execute($article, $request->validated());

        return redirect()
            ->route('articles.show', $article)
            ->with('status', __('articles.updated_success'));
    }

    public function destroy(Article $article): RedirectResponse
    {
        Gate::authorize('delete', $article);

        $article->delete();

        return redirect()
            ->route('articles.index')
            ->with('status', __('articles.deleted_success'));
    }
}
