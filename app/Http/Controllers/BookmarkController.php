<?php

namespace App\Http\Controllers;

use App\Actions\Bookmark\MoveBookmark;
use App\Actions\Bookmark\ToggleBookmark;
use App\Models\Article;
use App\Models\Bookmark;
use App\Models\BookmarkGroup;
use App\Http\Requests\Bookmark\ToggleBookmarkRequest;
use App\Http\Requests\Bookmark\MoveBookmarkRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BookmarkController extends Controller
{
    public function toggle(ToggleBookmarkRequest $request, Article $article, ToggleBookmark $action): RedirectResponse
    {
        $validated = $request->validated();

        if (isset($validated['bookmark_group_id'])) {
            $group = BookmarkGroup::find($validated['bookmark_group_id']);
            abort_unless($group->user_id === $request->user()->id, 403);
        }

        $action->execute(
            $request->user(),
            $article,
            $validated['bookmark_group_id'] ?? null
        );

        return back();
    }

    public function move(
        MoveBookmarkRequest $request,
        Bookmark $bookmark,
        MoveBookmark $action
    ): RedirectResponse {
       Gate::authorize('delete', $bookmark); // owner check — same rule

        $validated = $request->validated();

        $group = null;
        if (! empty($validated['bookmark_group_id'])) {
            $group = BookmarkGroup::find($validated['bookmark_group_id']);
            abort_unless($group->user_id === $request->user()->id, 403);
        }

        $action->execute($bookmark, $group);

        return back()->with('status', __('bookmarks.moved'));
    }

    public function destroy(Bookmark $bookmark): RedirectResponse
    {
       Gate::authorize('delete', $bookmark);

        $bookmark->delete();

        return back()->with('status', __('bookmarks.removed'));
    }
}
