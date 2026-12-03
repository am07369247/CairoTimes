@extends('layouts.guest')

@section('title', __('feed.for_you') . ' — CairoTimes')

@section('content')
    <x-feed-shell active="foryou" :top-users="$topUsers" :top-articles="$topArticles">

        <div class="mb-4 flex items-end justify-between gap-3">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-amber-300/60">
                    {{ __('feed.for_you') }}
                </p>
                <h1 class="mt-1 font-display text-2xl font-bold text-amber-50">
                    {{ __('feed.discover') }}
                </h1>
            </div>

            <span class="shrink-0 rounded-full border border-amber-400/15 bg-black/25 px-3 py-1 text-[10px] font-bold text-amber-200/50">
                {{ $latestArticles->count() }} {{ __('articles.stories') }}
            </span>
        </div>

        @if ($latestArticles->isEmpty())
            <div class="rounded-2xl border border-dashed border-amber-400/20 bg-black/20 px-6 py-16 text-center backdrop-blur">
                <span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl border border-amber-400/20 bg-amber-400/10 text-amber-300/60">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </span>

                <p class="mt-4 font-display text-lg font-bold text-amber-100">
                    {{ __('feed.no_articles') }}
                </p>

                @if (auth()->user()->hasVerifiedEmail())
                    <a href="{{ route('articles.create') }}"
                       class="mt-5 inline-flex items-center gap-2 rounded-xl border border-amber-400/25 bg-amber-400/10 px-5 py-2.5 text-sm font-bold text-amber-200 transition hover:border-amber-400/50 hover:bg-amber-400/15">
                        + {{ __('articles.write') }}
                    </a>
                @endif
            </div>
        @else
            <div class="space-y-3">
                @foreach ($latestArticles as $article)
                    <x-feed-article :article="$article" />
                @endforeach
            </div>

            <div class="mt-6 text-center">
                <a href="{{ route('articles.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-amber-400/20 bg-black/25 px-5 py-2.5 text-sm font-semibold text-amber-200 transition hover:border-amber-400/40 hover:bg-black/40">
                    {{ __('feed.see_more') }}
                    <svg class="h-4 w-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5-5 5M6 12h12"/>
                    </svg>
                </a>
            </div>
        @endif

    </x-feed-shell>
@endsection
