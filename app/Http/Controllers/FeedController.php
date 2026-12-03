<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;

class FeedController extends Controller
{
    public function forYou(): View
    {
        $user = auth()->user();

        abort_unless($user->hasVerifiedEmail(), 403);

        $latestArticles = Article::where('status', 'published')
            ->with(['author', 'category'])
            ->withCount(['comments', 'reactions', 'bookmarks'])
            ->latest()
            ->take(12)
            ->get();

        return view('feed.foryou', [
            'latestArticles' => $latestArticles,
            'topUsers'       => $this->topUsers($user),
            'topArticles'    => $this->topArticles(),
        ]);
    }

    public function following(): View
    {
        $user = auth()->user();

        abort_unless($user->hasVerifiedEmail(), 403);

        $followingIds = $user->following()
            ->pluck('users.id')
            ->toArray();

        $followingArticles = Article::where('status', 'published')
            ->whereIn('user_id', $followingIds)
            ->with(['author', 'category'])
            ->withCount(['comments', 'reactions', 'bookmarks'])
            ->latest()
            ->paginate(12);

        return view('feed.following', [
            'followingArticles' => $followingArticles,
            'topUsers'          => $this->topUsers($user),
            'topArticles'       => $this->topArticles(),
        ]);
    }

    private function topUsers(User $user): Collection
    {
        $followingIds = $user->following()->pluck('users.id')->toArray();

        return User::query()
            ->withCount('followers')
            ->whereNotIn('id', array_merge($followingIds, [$user->id]))
            ->orderByDesc('followers_count')
            ->take(10)
            ->get();
    }

    private function topArticles(): Collection
    {
        return Article::where('status', 'published')
            ->whereHas('reactions')
            ->withCount(['reactions', 'comments'])
            ->orderByDesc('reactions_count')
            ->with(['author', 'category'])
            ->take(5)
            ->get();
    }
}
