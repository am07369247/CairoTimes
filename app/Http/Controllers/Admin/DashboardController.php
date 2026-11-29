<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Reaction;
use App\Models\Tag;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users'       => User::count(),
            'articles'    => Article::count(),
            'published'   => Article::where('status', 'published')->count(),
            'drafts'      => Article::where('status', 'draft')->count(),
            'categories'  => Category::count(),
            'tags'        => Tag::count(),
            'comments'    => Comment::count(),
            'reactions'   => Reaction::count(),
        ];

        $latestArticles = Article::with(['author', 'category'])
            ->latest()
            ->take(5)
            ->get();

        $latestUsers = User::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latestArticles', 'latestUsers'));
    }
}
