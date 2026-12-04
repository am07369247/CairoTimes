<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class AuthorsController extends Controller
{
    public function index(): View
    {
        $authors = User::query()
            ->withCount([
                'articles' => fn ($q) => $q->where('status', 'published'),
                'followers',
            ])
            // Only users with at least one published article appear as authors.
            ->whereHas('articles', fn ($q) => $q->where('status', 'published'))
            ->orderByDesc('followers_count')
            ->paginate(20);

        return view('authors.index', ['authors' => $authors]);
    }

    public function show(User $author): View
    {
        // loadCount() is used to eager load the counts of related models (articles, followers, and following) for the given author. It's come with already-loaded model.

        $author->loadCount([
            'articles' => fn ($q) => $q->where('status', 'published'),
            'followers',
            'following',
        ]);

        return view('authors.show', ['author' => $author]);
    }

    public function articles(User $author): View
    {
        $articles = $author->articles()
            ->where('status', 'published')
            ->with('category')
            ->latest()
            ->paginate(12);

        return view('authors.articles', [
            'author'   => $author,
            'articles' => $articles,
        ]);
    }
}
