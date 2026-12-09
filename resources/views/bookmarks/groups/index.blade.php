@extends('layouts.guest')

@section('title', __('bookmarks.title') . ' — CairoTimes')

@section('content')
    @php
        $totalGroups = $groups->count();
        $totalBookmarks = $groups->sum('bookmarks_count') + $uncategorized->count();
    @endphp

    <div class="w-full max-w-5xl py-4">
        {{-- Header --}}
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="font-display text-4xl font-bold text-white sm:text-5xl">
                    {{ __('bookmarks.title') }}
                </h1>
                <p class="mt-2 text-sm text-zinc-500">{{ __('bookmarks.subtitle') }}</p>
            </div>

            <a href="{{ route('bookmark-groups.create') }}" class="btn-primary self-start sm:self-auto">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                {{ __('bookmarks.new_group') }}
            </a>
        </div>

        {{-- Stats --}}
        <div class="mt-7 grid max-w-sm grid-cols-2 gap-3">
            <div class="surface rounded-xl px-4 py-3">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-zinc-600">{{ __('bookmarks.bookmark_groups') }}</p>
                <p class="mt-1 font-display text-2xl font-bold text-white">{{ $totalGroups }}</p>
            </div>
            <div class="surface rounded-xl px-4 py-3">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-zinc-600">{{ __('bookmarks.saved_articles') }}</p>
                <p class="mt-1 font-display text-2xl font-bold text-white">{{ $totalBookmarks }}</p>
            </div>
        </div>

        @if (session('status'))
            <div class="mt-5 rounded-xl border border-emerald-400/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
                {{ session('status') }}
            </div>
        @endif

        {{-- Groups --}}
        <div class="mt-8 flex items-center justify-between gap-3">
            <h2 class="font-display text-lg font-bold text-white">{{ __('bookmarks.bookmark_groups') }}</h2>
            <span class="rounded-lg border border-white/[0.07] bg-white/[0.02] px-2.5 py-1 text-[10px] font-bold text-zinc-500">
                {{ $totalGroups }}
            </span>
        </div>

        @if ($groups->isEmpty())
            <div class="mt-4 rounded-2xl border border-dashed border-white/10 bg-white/[0.02] px-6 py-14 text-center backdrop-blur">
                <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl border border-white/10 bg-gradient-to-br from-pink-500/15 to-violet-500/10 text-pink-300">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                </span>
                <p class="mt-4 font-display text-sm text-zinc-500">{{ __('bookmarks.no_groups') }}</p>
                <a href="{{ route('bookmark-groups.create') }}" class="btn-ghost mt-4 px-4 py-2 text-xs">
                    + {{ __('bookmarks.new_group') }}
                </a>
            </div>
        @else
            <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($groups as $group)
                    <div class="surface surface-hover group relative overflow-hidden rounded-2xl">
                        <div class="h-1 bg-gradient-to-r from-pink-500/40 via-fuchsia-500 to-violet-500/40"></div>

                        <div class="p-5">
                            <div class="flex items-start justify-between gap-3">
                                <span class="grid h-11 w-11 place-items-center rounded-xl border border-pink-500/20 bg-pink-500/10 text-pink-300">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                    </svg>
                                </span>

                                <span class="rounded-md border border-white/[0.07] bg-white/[0.02] px-2.5 py-1 text-[10px] font-bold text-zinc-500">
                                    {{ $group->bookmarks_count }} {{ __('bookmarks.saved_articles') }}
                                </span>
                            </div>

                            <a href="{{ route('bookmark-groups.show', $group) }}"
                               class="mt-4 block truncate font-display text-lg font-bold text-white transition hover:text-pink-200">
                                {{ $group->name }}
                            </a>

                            @if ($group->description)
                                <p class="mt-1.5 line-clamp-2 min-h-[2.5rem] text-sm leading-6 text-zinc-500">
                                    {{ $group->description }}
                                </p>
                            @else
                                <p class="mt-1.5 min-h-[2.5rem] text-sm leading-6 text-zinc-700">—</p>
                            @endif

                            <div class="mt-4 flex items-center justify-between border-t border-white/[0.06] pt-3">
                                <a href="{{ route('bookmark-groups.show', $group) }}"
                                   class="text-xs font-bold text-pink-400/80 transition hover:text-pink-300">
                                    {{ __('bookmarks.view') }} →
                                </a>
                                <a href="{{ route('bookmark-groups.edit', $group) }}"
                                   class="text-xs text-zinc-600 transition hover:text-white">
                                    {{ __('bookmarks.edit') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Uncategorized --}}
        @if ($uncategorized->isNotEmpty())
            <div class="mt-10">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="font-display text-lg font-bold text-white">{{ __('bookmarks.uncategorized') }}</h2>
                    <span class="rounded-lg border border-white/[0.07] bg-white/[0.02] px-2.5 py-1 text-[10px] font-bold text-zinc-500">
                        {{ $uncategorized->count() }}
                    </span>
                </div>

                <div class="mt-4 space-y-3">
                    @foreach ($uncategorized as $bookmark)
                        <div class="flex items-start gap-3 rounded-xl border border-white/[0.07] bg-white/[0.02] p-4 backdrop-blur transition hover:border-pink-500/20">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg border border-pink-500/20 bg-gradient-to-br from-pink-500/15 to-violet-500/10 text-pink-300">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                </svg>
                            </span>

                            <div class="min-w-0 flex-1">
                                <a href="{{ route('articles.show', $bookmark->article) }}"
                                   class="block truncate text-sm font-semibold text-zinc-200 transition hover:text-pink-300">
                                    {{ $bookmark->article->title }}
                                </a>
                                <p class="mt-0.5 text-xs text-zinc-600">
                                    {{ $bookmark->article->author->firstname }} {{ $bookmark->article->author->lastname }}
                                    <span class="text-zinc-700">·</span>
                                    {{ $bookmark->created_at->diffForHumans() }}
                                </p>
                            </div>

                            <form method="POST" action="{{ route('bookmarks.destroy', $bookmark) }}" class="shrink-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="rounded-lg border border-rose-400/20 bg-rose-500/5 px-3 py-1.5 text-xs font-semibold text-rose-300/80 transition hover:border-rose-400/40 hover:text-rose-200">
                                    {{ __('bookmarks.remove') }}
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="mt-10 text-center">
            <a href="{{ route('articles.index') }}" class="text-xs font-semibold text-zinc-600 transition hover:text-pink-300">
                {{ __('articles.back_to_articles') }}
            </a>
        </div>
    </div>
@endsection
