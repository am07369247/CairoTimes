@extends('layouts.guest')

@section('title', __('feed.following') . ' — CairoTimes')

@section('content')
    <x-feed-shell active="following" :top-users="$topUsers" :top-articles="$topArticles">

        <div class="mb-4 flex items-end justify-between gap-3">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-amber-300/60">
                    {{ __('feed.following') }}
                </p>
                <h1 class="mt-1 font-display text-2xl font-bold text-amber-50">
                    {{ __('feed.from_authors_you_follow') }}
                </h1>
            </div>

            <span class="shrink-0 rounded-full border border-amber-400/15 bg-black/25 px-3 py-1 text-[10px] font-bold text-amber-200/50">
                @if ($followingArticles->hasPages())
                    <div class="mt-6">
                        {{ $followingArticles->links() }}
                    </div>
                @endif
            </span>
        </div>

        @if ($followingArticles->isEmpty())
            <div class="overflow-hidden rounded-2xl border border-amber-400/15 bg-gradient-to-br from-red-950/35 via-black/30 to-black/40 text-center backdrop-blur">
                <div class="h-px bg-gradient-to-r from-transparent via-amber-400/50 to-transparent"></div>

                <div class="px-6 py-14">
                    <span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl border border-amber-400/20 bg-amber-400/10 text-amber-300/70">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </span>

                    <h2 class="mt-5 font-display text-xl font-bold text-amber-100">
                        {{ __('feed.no_follows_yet') }}
                    </h2>

                    <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-amber-100/45">
                        {{ __('feed.follow_hint') }}
                    </p>

                    <a href="{{ route('feed.foryou') }}"
                       class="mt-6 inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-amber-500 to-amber-400 px-5 py-2.5 text-sm font-bold text-red-950 shadow-lg shadow-amber-950/30 transition hover:from-amber-400 hover:to-amber-300">
                        {{ __('feed.discover') }}
                        <svg class="h-4 w-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5-5 5M6 12h12"/>
                        </svg>
                    </a>
                </div>
            </div>
        @else
            <div class="space-y-3">
                @foreach ($followingArticles as $article)
                    <x-feed-article :article="$article" />
                @endforeach
            </div>
        @endif

    </x-feed-shell>
@endsection
