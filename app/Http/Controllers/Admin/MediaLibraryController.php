<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\DeleteMediaAsAdmin;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Media;
use App\Models\User;
use App\Actions\Admin\ExportMediaToCsv;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MediaLibraryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Media::with(['article.author'])->latest();

        $this->applyFilters($query, $request);

        return view('admin.media.index', [
            'media'    => $query->paginate(32)->withQueryString(),
            'stats'    => $this->stats(),
            'users'    => $this->usersWithMedia(),
            'articles' => $this->articlesWithMedia(),
        ]);
    }

    public function destroy(Media $medium, DeleteMediaAsAdmin $action): RedirectResponse
    {
        $action->execute(auth()->user(), $medium);

        return redirect()
            ->route('admin.media.index')
            ->with('status', __('admin.media_deleted'));
    }

    private function applyFilters($query, Request $request): void
    {
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('user')) {
            $query->whereHas('article', fn ($q) => $q->where('user_id', $request->user));
        }

        if ($request->filled('article')) {
            $article = Article::find($request->article);

            if ($article) {
                preg_match_all('/\[\[media:(\d+)\]\]/', $article->content ?? '', $matches);
                $mediaIds = array_unique($matches[1] ?? []);

                if (empty($mediaIds)) {
                    // If no markers exist, this adds a condition that is always false.
                    // Can never return any records.
                    $query->whereRaw('1 = 0');
                } else {
                    $query->whereIn('id', $mediaIds);
                }
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($request->filled('search')) {
            $query->where('original_name', 'LIKE', "%{$request->search}%");
        }
    }

    private function stats(): array
    {
        return [
            'total'      => Media::count(),
            'images'     => Media::where('type', 'image')->count(),
            'videos'     => Media::where('type', 'video')->count(),
            'audio'      => Media::where('type', 'audio')->count(),
            'total_size' => Media::sum('size'),
        ];
    }

    private function usersWithMedia()
    {
        return User::whereHas('articles.media')
            ->orderBy('username')
            ->get(['id', 'firstname', 'lastname']);
    }

    private function articlesWithMedia()
    {
        return Article::where('content', 'LIKE', '%[[media:%')
            ->orderBy('title')
            ->get(['id', 'title']);
    }


    public function export(Request $request, ExportMediaToCsv $action): StreamedResponse
    {
        return $action->execute([
            'type'   => $request->input('type'),
            'search' => $request->input('search'),
        ]);
    }
}
