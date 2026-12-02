@extends('layouts.guest')

@section('title', $group->name . ' — CairoTimes')

@section('content')
    <div class="w-full max-w-4xl">
        <a href="{{ route('bookmark-groups.index') }}"
           class="inline-flex items-center gap-1.5 text-xs font-semibold text-amber-100/40 transition hover:text-amber-100">
            <span class="rtl:rotate-180">←</span>
            {{ __('bookmarks.back_to_groups') }}
        </a>

        {{-- Group header --}}
        <div class="mt-5 overflow-hidden rounded-2xl border border-amber-400/20 bg-gradient-to-br from-red-950/50 via-black/35 to-black/50 shadow-2xl shadow-black/40 backdrop-blur">
            <div class="h-1 bg-gradient-to-r from-amber-500/30 via-amber-300 to-amber-500/30"></div>

            <div class="p-6 sm:p-8">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                    <div class="flex items-start gap-4">
                        <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl border border-amber-400/30 bg-amber-400/10 text-amber-300">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                            </svg>
                        </span>

                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-amber-300/60">{{ __('bookmarks.title') }}</p>
                            <h1 class="mt-1 font-display text-2xl font-bold text-amber-50 sm:text-3xl">{{ $group->name }}</h1>

                            @if ($group->description)
                                <p class="mt-1.5 max-w-xl text-sm leading-6 text-amber-100/50">{{ $group->description }}</p>
                            @endif

                            <p class="mt-2 text-xs text-amber-100/35">
                                {{ $group->bookmarks->count() }} {{ __('bookmarks.saved_articles') }}
                            </p>
                        </div>
                    </div>

                    <a href="{{ route('bookmark-groups.edit', $group) }}"
                       class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg border border-amber-400/25 bg-black/25 px-4 py-2 text-xs font-bold text-amber-200 transition hover:border-amber-400/50 hover:bg-black/40">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        {{ __('bookmarks.edit') }}
                    </a>
                </div>
            </div>
        </div>

        {{-- Bookmarks --}}
        @if ($group->bookmarks->isEmpty())
            <div class="mt-4 rounded-2xl border border-dashed border-amber-400/20 bg-black/20 px-6 py-14 text-center backdrop-blur">
                <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl border border-amber-400/20 bg-amber-400/10 text-amber-300/60">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                </span>
                <p class="mt-4 font-display text-sm text-amber-100/60">{{ __('bookmarks.no_bookmarks_in_group') }}</p>
                <a href="{{ route('articles.index') }}"
                   class="mt-4 inline-flex items-center gap-2 rounded-lg border border-amber-400/25 bg-amber-400/10 px-4 py-2 text-xs font-bold text-amber-200 transition hover:border-amber-400/50 hover:bg-amber-400/15">
                    {{ __('articles.title') }} →
                </a>
            </div>
        @else
            <div class="mt-4 space-y-3">
                @foreach ($group->bookmarks as $bookmark)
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
                                @if ($bookmark->article->category)
                                    <span class="text-amber-400/25">·</span>
                                    {{ $bookmark->article->category->name }}
                                @endif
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
        @endif
    </div>
@endsection
