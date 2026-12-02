<?php

namespace App\Http\Controllers;

use App\Actions\Bookmark\CreateBookmarkGroup;
use App\Actions\Bookmark\DeleteBookmarkGroup;
use App\Actions\Bookmark\UpdateBookmarkGroup;
use App\Http\Requests\Bookmark\StoreBookmarkGroupRequest;
use App\Http\Requests\Bookmark\UpdateBookmarkGroupRequest;
use App\Models\BookmarkGroup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BookmarkGroupController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', BookmarkGroup::class);
        
        $groups = $request->user()
            ->bookmarkGroups()
            ->withCount('bookmarks')
            ->latest()
            ->get();

        $uncategorized = $request->user()
            ->bookmarks()
            ->whereNull('bookmark_group_id')
            ->with(['article.author'])
            ->latest()
            ->get();

        return view('bookmarks.groups.index', [
            'groups'        => $groups,
            'uncategorized' => $uncategorized,
        ]);
    }

    public function create(): View
    {
        return view('bookmarks.groups.create');
    }

    public function store(StoreBookmarkGroupRequest $request, CreateBookmarkGroup $action): RedirectResponse
    {
        $action->execute($request->user(), $request->validated());

        return redirect()
            ->route('bookmark-groups.index')
            ->with('status', __('bookmarks.group_created'));
    }

    public function show(BookmarkGroup $bookmarkGroup): View
    {
        Gate::authorize('view', $bookmarkGroup);

        $bookmarkGroup->load(['bookmarks.article.author', 'bookmarks.article.category']);

        return view('bookmarks.groups.show', [
            'group' => $bookmarkGroup,
        ]);
    }

    public function edit(BookmarkGroup $bookmarkGroup): View
    {
        Gate::authorize('update', $bookmarkGroup);

        return view('bookmarks.groups.edit', [
            'group' => $bookmarkGroup,
        ]);
    }

    public function update(
        UpdateBookmarkGroupRequest $request,
        BookmarkGroup $bookmarkGroup,
        UpdateBookmarkGroup $action
    ): RedirectResponse {
        Gate::authorize('update', $bookmarkGroup);

        $action->execute($bookmarkGroup, $request->validated());

        return redirect()
            ->route('bookmark-groups.show', $bookmarkGroup)
            ->with('status', __('bookmarks.group_updated'));
    }

    public function destroy(BookmarkGroup $bookmarkGroup, DeleteBookmarkGroup $action): RedirectResponse
    {
        Gate::authorize('delete', $bookmarkGroup);

        $action->execute($bookmarkGroup);

        return redirect()
            ->route('bookmark-groups.index')
            ->with('status', __('bookmarks.group_deleted'));
    }
}
