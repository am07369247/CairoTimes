<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Bookmark;
use App\Models\BookmarkGroup;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookmarkController extends Controller
{
    public function index(Request $request): View
    {
        // Per-article bookmark counts
        $topArticles = Article::withCount('bookmarks')
            ->has('bookmarks')
            ->orderByDesc('bookmarks_count')
            ->take(20)
            ->get();

        // Per-user bookmark counts
        $topUsers = User::withCount('bookmarks')
            ->has('bookmarks')
            ->orderByDesc('bookmarks_count')
            ->take(20)
            ->get();

        // Stats
        $stats = [
            'total_bookmarks'      => Bookmark::count(),
            'total_groups'         => BookmarkGroup::count(),
            'uncategorized'        => Bookmark::whereNull('bookmark_group_id')->count(),
            // distinct -> remove duplicates.
            'users_with_bookmarks' => Bookmark::distinct('user_id')->count('user_id'),
        ];

        return view('admin.bookmarks.index', compact('topArticles', 'topUsers', 'stats'));
    }
}
