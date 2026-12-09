@extends('layouts.guest')

@section('title', __('feed.following') . ' — CairoTimes')

@section('content')
    <x-feed-shell active="following" :top-users="$topUsers" :top-articles="$topArticles">

        <div class="mb-4 flex items-end justify-between gap-3">
            <div>
                <h1 class="mt-3 font-display text-3xl font-bold text-white">
                    {{ __('feed.from_authors_you_follow') }}
                </h1>
            </div>
        </div>

        @if ($followingArticles->isEmpty())
            <div class="overflow-hidden rounded-2xl border border-white/[0.07] bg-white/[0.02] text-center backdrop-blur">
                <div class="h-px bg-gradient-to-r from-transparent via-pink-500/40 to-transparent"></div>

                <div class="px-6 py-14">
                    <span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl border border-white/10 bg-gradient-to-br from-pink-500/15 to-violet-500/10 text-pink-300">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </span>

                    <h2 class="mt-5 font-display text-xl font-bold text-white">
                        {{ __('feed.no_follows_yet') }}
                    </h2>

                    <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-zinc-500">
                        {{ __('feed.follow_hint') }}
                    </p>
                </div>
            </div>
        @else
            <div class="space-y-3">
                @foreach ($followingArticles as $article)
                    <x-feed-article :article="$article" />
                @endforeach
            </div>

            @if ($followingArticles->hasPages())
                <div class="mt-6">
                    {{ $followingArticles->links() }}
                </div>
            @endif
        @endif

    </x-feed-shell>
@endsection
