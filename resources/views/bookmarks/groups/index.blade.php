@extends('layouts.guest')

@section('title', __('bookmarks.title') . ' — CairoTimes')

@section('content')
    @php
        $totalGroups = $groups->count();
        $totalBookmarks = $groups->sum('bookmarks_count') + $uncategorized->count();
    @endphp

    <div class="w-full max-w-5xl">
        {{-- Header --}}
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <div class="flex items-center gap-3">
                    <span class="h-px w-8 bg-gradient-to-r from-transparent to-amber-400/60"></span>
                    <span class="font-display text-[10px] font-bold tracking-[0.3em] text-amber-300/70">
                        CAIRO<span class="text-orange-200">TIMES</span>
                    </span>
                    <span class="h-px w-8 bg-gradient-to-l from-transparent to-amber-400/60"></span>
                </div>

                <h1 class="mt-3 font-display text-3xl font-bold text-amber-50 sm:text-4xl">
                    {{ __('bookmarks.title') }}
                </h1>
                <p class="mt-1.5 text-sm text-amber-100/50">{{ __('bookmarks.subtitle') }}</p>
            </div>

            <a href="{{ route('bookmark-groups.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-amber-500 to-amber-400 px-4 py-2.5 text-sm font-bold text-red-950 shadow-lg shadow-amber-950/30 transition hover:from-amber-400 hover:to-amber-300">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                {{ __('bookmarks.new_group') }}
            </a>
        </div>

        {{-- Stats --}}
        <div class="mt-7 grid max-w-sm grid-cols-2 gap-3">
            <div class="rounded-xl border border-amber-400/15 bg-black/25 px-4 py-3 backdrop-blur">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-amber-300/50">{{ __('bookmarks.bookmark_groups') }}</p>
                <p class="mt-1 font-display text-2xl font-bold text-amber-100">{{ $totalGroups }}</p>
            </div>
            <div class="rounded-xl border border-amber-400/15 bg-black/25 px-4 py-3 backdrop-blur">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-amber-300/50">{{ __('bookmarks.saved_articles') }}</p>
                <p class="mt-1 font-display text-2xl font-bold text-amber-100">{{ $totalBookmarks }}</p>
            </div>
        </div>

        @if (session('status'))
            <div class="mt-5 rounded-xl border border-green-400/20 bg-green-950/30 px-4 py-3 text-sm text-green-200">
                {{ session('status') }}
            </div>
        @endif

        {{-- Groups --}}
        <div class="mt-8 flex items-center justify-between gap-3">
            <h2 class="font-display text-lg font-bold text-amber-100">{{ __('bookmarks.bookmark_groups') }}</h2>
            <span class="rounded-full border border-amber-400/15 bg-black/25 px-2.5 py-1 text-[10px] font-bold text-amber-200/50">
                {{ $totalGroups }}
            </span>
        </div>

        @if ($groups->isEmpty())
            <div class="mt-4 rounded-2xl border border-dashed border-amber-400/20 bg-black/20 px-6 py-14 text-center backdrop-blur">
                <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl border border-amber-400/20 bg-amber-400/10 text-amber-300/60">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                </span>
                <p class="mt-4 font-display text-sm text-amber-100/60">{{ __('bookmarks.no_groups') }}</p>
                <a href="{{ route('bookmark-groups.create') }}"
                   class="mt-4 inline-flex items-center gap-2 rounded-lg border border-amber-400/25 bg-amber-400/10 px-4 py-2 text-xs font-bold text-amber-200 transition hover:border-amber-400/50 hover:bg-amber-400/15">
                    + {{ __('bookmarks.new_group') }}
                </a>
            </div>
        @else
            <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($groups as $group)
                    <div class="group relative overflow-hidden rounded-2xl border border-amber-400/15 bg-gradient-to-br from-red-950/45 via-black/35 to-black/50 shadow-xl shadow-black/40 backdrop-blur transition hover:-translate-y-0.5 hover:border-amber-400/30">
                        <div class="h-1 bg-gradient-to-r from-amber-500/30 via-amber-300 to-amber-500/30"></div>

                        <div class="p-5">
                            <div class="flex items-start justify-between gap-3">
                                <span class="grid h-11 w-11 place-items-center rounded-xl border border-amber-400/25 bg-amber-400/10 text-amber-300">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                    </svg>
                                </span>

                                <span class="rounded-full border border-amber-400/20 bg-black/25 px-2.5 py-1 text-[10px] font-bold text-amber-200/60">
                                    {{ $group->bookmarks_count }} {{ __('bookmarks.saved_articles') }}
                                </span>
                            </div>

                            <a href="{{ route('bookmark-groups.show', $group) }}"
                               class="mt-4 block truncate font-display text-lg font-bold text-amber-50 transition hover:text-amber-200">
                                {{ $group->name }}
                            </a>

                            @if ($group->description)
                                <p class="mt-1.5 min-h-[2.5rem] text-sm leading-6 text-amber-100/45 line-clamp-2">
                                    {{ $group->description }}
                                </p>
                            @else
                                <p class="mt-1.5 min-h-[2.5rem] text-sm leading-6 text-amber-100/20">—</p>
                            @endif

                            <div class="mt-4 flex items-center justify-between border-t border-amber-400/10 pt-3">
                                <a href="{{ route('bookmark-groups.show', $group) }}"
                                   class="text-xs font-bold text-amber-300/80 transition hover:text-amber-200">
                                    {{ __('bookmarks.view') }} →
                                </a>
                                <a href="{{ route('bookmark-groups.edit', $group) }}"
                                   class="text-xs text-amber-100/35 transition hover:text-amber-100">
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
                    <h2 class="font-display text-lg font-bold text-amber-100">{{ __('bookmarks.uncategorized') }}</h2>
                    <span class="rounded-full border border-amber-400/15 bg-black/25 px-2.5 py-1 text-[10px] font-bold text-amber-200/50">
                        {{ $uncategorized->count() }}
                    </span>
                </div>

                <div class="mt-4 space-y-3">
                    @foreach ($uncategorized as $bookmark)
                        <div class="flex items-start gap-3 rounded-xl border border-amber-400/15 bg-black/25 p-4 backdrop-blur transition hover:border-amber-400/25">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg border border-amber-400/20 bg-gradient-to-br from-red-900/60 to-black text-amber-300">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                </svg>
                            </span>

                            <div class="min-w-0 flex-1">
                                <a href="{{ route('articles.show', $bookmark->article) }}"
                                   class="block truncate text-sm font-semibold text-amber-100 transition hover:text-amber-300">
                                    {{ $bookmark->article->title }}
                                </a>
                                <p class="mt-0.5 text-xs text-amber-100/40">
                                    {{ $bookmark->article->author->firstname }} {{ $bookmark->article->author->lastname }}
                                    <span class="text-amber-400/25">·</span>
                                    {{ $bookmark->created_at->diffForHumans() }}
                                </p>
                            </div>

                            <form method="POST" action="{{ route('bookmarks.destroy', $bookmark) }}" class="shrink-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="rounded-lg border border-red-400/20 bg-red-950/20 px-3 py-1.5 text-xs font-semibold text-red-200/70 transition hover:border-red-400/40 hover:text-red-100">
                                    {{ __('bookmarks.remove') }}
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="mt-10 text-center">
            <a href="{{ route('articles.index') }}" class="text-xs font-semibold text-amber-100/35 transition hover:text-amber-100">
                {{ __('articles.back_to_articles') }}
            </a>
        </div>
    </div>
@endsection
