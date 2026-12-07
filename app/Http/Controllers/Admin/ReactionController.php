<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Reaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReactionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Reaction::with(['user', 'article'])->latest();

        $this->applyFilters($query, $request);

        return view('admin.reactions.index', [
            'reactions' => $query->paginate(30)->withQueryString(),
            'stats'     => $this->stats(),
            'articles'  => $this->articlesWithReactions(),
            'users'     => $this->usersWithReactions(),
        ]);
    }

    private function applyFilters($query, Request $request): void
    {
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('article')) {
            $query->where('article_id', $request->article);
        }

        if ($request->filled('user')) {
            $query->where('user_id', $request->user);
        }
    }

    private function stats(): array
    {
        return [
            'total'  => Reaction::count(),
            'like'   => Reaction::where('type', 'like')->count(),
            'love'   => Reaction::where('type', 'love')->count(),
            'laugh'  => Reaction::where('type', 'laugh')->count(),
            'wow'    => Reaction::where('type', 'wow')->count(),
            'sad'    => Reaction::where('type', 'sad')->count(),
            'angry'  => Reaction::where('type', 'angry')->count(),
        ];
    }

    private function articlesWithReactions()
    {
        return Article::whereHas('reactions')
            ->orderBy('title')
            ->get(['id', 'title']);
    }

    private function usersWithReactions()
    {
        return User::whereHas('reactions')
            ->orderBy('username')
            ->get(['id', 'firstname', 'lastname']);
    }
}
