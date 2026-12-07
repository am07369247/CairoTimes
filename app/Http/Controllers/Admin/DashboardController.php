<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Bookmark;
use App\Models\BookmarkGroup;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Follow;
use App\Models\Media;
use App\Models\Reaction;
use App\Models\Tag;
use App\Models\User;
use Carbon\CarbonPeriod;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users'        => User::count(),
            'active_users' => User::where('status', 'active')->count(),
            'suspended'    => User::where('status', 'suspended')->count(),
            'admins'       => User::where('role', 'admin')->count(),
            'articles'     => Article::count(),
            'published'    => Article::where('status', 'published')->count(),
            'drafts'       => Article::where('status', 'draft')->count(),
            'archived'     => Article::where('status', 'archived')->count(),
            'categories'   => Category::count(),
            'tags'         => Tag::count(),
            'comments'     => Comment::count(),
            'reactions'    => Reaction::count(),
            'bookmarks'    => Bookmark::count(),
            'groups'       => BookmarkGroup::count(),
            'media'        => Media::count(),
            'media_size'   => (int) Media::sum('size'),
            'follows'      => Follow::count(),
        ];

        $latestArticles = Article::with(['author', 'category'])
            ->latest()
            ->take(5)
            ->get();

        $latestUsers = User::latest()->take(5)->get();

        $topCategories = Category::withCount('articles')
            ->has('articles')
            ->orderByDesc('articles_count')
            ->take(6)
            ->get();

        $topTags = Tag::withCount('articles')
            ->has('articles')
            ->orderByDesc('articles_count')
            ->take(6)
            ->get();

        $topAuthors = User::withCount([
            'articles' => fn ($query) => $query->where('status', 'published'),
        ])
            ->whereHas('articles', fn ($query) => $query->where('status', 'published'))
            ->orderByDesc('articles_count')
            ->take(6)
            ->get();

        $reactionTypes = ['like', 'love', 'laugh', 'wow', 'sad', 'angry'];

        $reactionsByType = Reaction::query()
            ->selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            // Convert results into a key-value Collection with type as keys!
            ->pluck('total', 'type');

        return view('admin.dashboard', [
            'stats'              => $stats,
            'latestArticles'     => $latestArticles,
            'latestUsers'        => $latestUsers,
            // transforms a collection of Category models into a simpler array containing only each category's name and number of articles.
            'topCategories'      => $topCategories->map(fn (Category $category) => [
                'name'  => $category->name,
                'total' => $category->articles_count,
              // Resets the collection's keys to consecutive numbers starting from zero.
            ])->values(),
            'topTags'            => $topTags->map(fn (Tag $tag) => [
                'name'  => $tag->name,
                'total' => $tag->articles_count,
            ])->values(),
            'topAuthors'         => $topAuthors->map(fn (User $author) => [
                'name'  => trim("{$author->firstname} {$author->lastname}"),
                'total' => $author->articles_count,
            ])->values(),
            'activity'           => $this->activityChart(),
            'articlesByStatus'   => [
                'published' => $stats['published'],
                'draft'     => $stats['drafts'],
                'archived'  => $stats['archived'],
            ],
            //collect() : converts $reactionTypes into a Laravel Collection.
            'reactionsByType'    => collect($reactionTypes)
                //mapWithKeys() builds a new keyed array.
                ->mapWithKeys(fn (string $type) => [$type => (int) ($reactionsByType[$type] ?? 0)])
                ->all(),
            'mediaSize'          => $this->formatBytes($stats['media_size']),
        ]);
    }

    /**
     * Daily record counts for the last 14 days, including days with no activity.
     */
    private function activityChart(): array
    {
        // subDays(13): Goes back 13 days.
        // startOfDay(): Sets the time to 00:00:00
        $start = now()->subDays(13)->startOfDay();

        // CarbonPeriod::between(): Generates every date between the start date and today.
        $days = collect(CarbonPeriod::between($start, now()->startOfDay()));

        $models = [
            'articles'  => Article::class,
            'comments'  => Comment::class,
            'reactions' => Reaction::class,
            'bookmarks' => Bookmark::class,
            'users'     => User::class,
        ];

        //     'labels' => [
        //       'Dec 1',
        //       'Dec 2',
        //       'Dec 3',
        //        ...
        //      ]
        $chart = [
            'labels' => $days->map(fn ($day) => $day->translatedFormat('M j'))->all(),
        ];

        foreach ($models as $key => $model) {
            $counts = $model::where('created_at', '>=', $start)
                ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
                ->groupBy('day')
                ->pluck('total', 'day');

            // Match counts with all 14 days cuz map() internally loops over every item in the collection.
            $chart[$key] = $days
                ->map(fn ($day) => (int) ($counts[$day->toDateString()] ?? 0))
                ->all();
        }

        return $chart;
    }

   private function formatBytes(int $bytes): string
    {
        $bytes = max(0, $bytes);
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($unit = 0; $bytes >= 1024 && $unit < count($units) - 1; $unit++) {
            $bytes /= 1024;
        }

        // Rounds the number to one decimal place.
        // round(1.5678, 1) . ' ' . 'MB';
        // "1.6 MB"
        return round($bytes, 1) . ' ' . $units[$unit];
    }
}
