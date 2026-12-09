@extends('layouts.guest')

@section('title', $group->name . ' — CairoTimes')

@section('content')
    <div class="w-full max-w-4xl py-4">
        <a href="{{ route('bookmark-groups.index') }}"
           class="inline-flex items-center gap-1.5 text-xs font-semibold text-zinc-500 transition hover:text-pink-300">
            <span class="rtl:rotate-180">←</span>
            {{ __('bookmarks.back_to_groups') }}
        </a>

        {{-- Group header --}}
        <div class="mt-5 overflow-hidden rounded-2xl border border-white/[0.08] bg-[#101015] shadow-2xl shadow-black/40">
            <div class="h-1 bg-gradient-to-r from-pink-500/40 via-fuchsia-500 to-violet-500/40"></div>

            <div class="p-6 sm:p-8">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                    <div class="flex items-start gap-4">
                        <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl border border-pink-500/20 bg-pink-500/10 text-pink-300">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                            </svg>
                        </span>

                        <div class="min-w-0">
                            <p class="section-label">{{ __('bookmarks.title') }}</p>
                            <h1 class="mt-2 font-display text-2xl font-bold text-white sm:text-3xl">{{ $group->name }}</h1>

                            @if ($group->description)
                                <p class="mt-1.5 max-w-xl text-sm leading-6 text-zinc-500">{{ $group->description }}</p>
                            @endif

                            <p class="mt-2 text-xs text-zinc-600">
                                {{ $group->bookmarks->count() }} {{ __('bookmarks.saved_articles') }}
                            </p>
                        </div>
                    </div>

                    <a href="{{ route('bookmark-groups.edit', $group) }}" class="btn-ghost shrink-0 self-start px-4 py-2 text-xs">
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
            <div class="mt-4 rounded-2xl border border-dashed border-white/10 bg-white/[0.02] px-6 py-14 text-center backdrop-blur">
                <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl border border-white/10 bg-gradient-to-br from-pink-500/15 to-violet-500/10 text-pink-300">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                </span>
                <p class="mt-4 font-display text-sm text-zinc-500">{{ __('bookmarks.no_bookmarks_in_group') }}</p>
                <a href="{{ route('articles.index') }}" class="btn-ghost mt-4 px-4 py-2 text-xs">
                    {{ __('articles.title') }} →
                </a>
            </div>
        @else
            <div class="mt-4 space-y-3">
                @foreach ($group->bookmarks as $bookmark)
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
                                @if ($bookmark->article->category)
                                    <span class="text-zinc-700">·</span>
                                    {{ $bookmark->article->category->name }}
                                @endif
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
        @endif
    </div>
@endsection
