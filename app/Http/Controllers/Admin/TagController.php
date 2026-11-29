<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Tag\CreateTag;
use App\Actions\Tag\UpdateTag;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTagRequest;
use App\Http\Requests\Admin\UpdateTagRequest;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TagController extends Controller
{
    public function index(): View
    {
        $tags = Tag::withCount('articles')
            ->orderBy('name')
            ->get();

        return view('admin.tags.index', ['tags' => $tags]);
    }

    public function create(): View
    {
        return view('admin.tags.create');
    }

    public function store(StoreTagRequest $request, CreateTag $action): RedirectResponse
    {
        $action->execute($request->validated());

        return redirect()
            ->route('admin.tags.index')
            ->with('status', __('admin.created'));
    }

    public function edit(Tag $tag): View
    {
        return view('admin.tags.edit', ['tag' => $tag]);
    }

    public function update(
        UpdateTagRequest $request,
        Tag $tag,
        UpdateTag $action
    ): RedirectResponse {
        $action->execute($tag, $request->validated());

        return redirect()
            ->route('admin.tags.index')
            ->with('status', __('admin.updated'));
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        $tag->delete();

        return redirect()
            ->route('admin.tags.index')
            ->with('status', __('admin.deleted'));
    }
}
