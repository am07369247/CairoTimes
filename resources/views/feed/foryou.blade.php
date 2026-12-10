@extends('layouts.guest')

@section('title', __('feed.for_you') . ' — CairoTimes')

@section('content')
    @php
        $latestArticles = \App\Models\Article::query()
            ->where('status', 'published')
            ->with(['author', 'category'])
            ->withCount(['comments', 'reactions', 'bookmarks'])
            ->latest()
            ->paginate(12)
            ->withQueryString();
    @endphp

    <x-feed-shell active="foryou" :top-users="$topUsers" :top-articles="$topArticles">

        <div class="mb-4 flex items-end justify-between gap-3">
            <div>
                <h1 class="mt-3 font-display text-3xl font-bold text-white">
                    {{ __('feed.discover') }}
                </h1>
            </div>

            <span class="shrink-0 rounded-lg border border-white/[0.07] bg-white/[0.02] px-3 py-1 text-[10px] font-bold text-zinc-500">
                {{ $latestArticles->total() }} {{ __('articles.stories') }}
            </span>
        </div>

        @if ($latestArticles->isEmpty())
            <div class="rounded-2xl border border-dashed border-white/10 bg-white/[0.02] px-6 py-16 text-center backdrop-blur">
                <span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl border border-white/10 bg-gradient-to-br from-pink-500/15 to-violet-500/10 text-pink-300">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </span>

                <p class="mt-4 font-display text-lg font-bold text-white">
                    {{ __('feed.no_articles') }}
                </p>
            </div>
        @else
            <div class="space-y-3">
                @foreach ($latestArticles as $article)
                    <x-feed-article :article="$article" />
                @endforeach
            </div>

            <x-pagination :paginator="$latestArticles" class="mt-6" />
        @endif

    </x-feed-shell>
@endsection
