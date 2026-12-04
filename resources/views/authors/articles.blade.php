@extends('layouts.blog')

@section('title', e(__('authors.articles_by', ['name' => $author->firstname . ' ' . $author->lastname]) . ' — CairoTimes'))
@section('meta_description', e(Str::limit(strip_tags($author->bio ?: __('authors.subtitle')), 155)))

@section('content')
    @php
        $initials = mb_substr($author->firstname ?? '', 0, 1) . mb_substr($author->lastname ?? '', 0, 1);
        $authorAvatar = $author->avatar
            ? (Str::startsWith($author->avatar, ['http://', 'https://', '//']) ? $author->avatar : Storage::url($author->avatar))
            : null;
    @endphp

    <div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">

        <a href="{{ route('authors.show', $author) }}"
           class="group inline-flex items-center gap-2 text-sm font-semibold text-amber-200/60 transition hover:text-amber-100">
            <span class="transition group-hover:-translate-x-1 rtl:group-hover:translate-x-1">{{ __('authors.back_to_profile') }}</span>
        </a>

        {{-- Author hero --}}
        <section class="relative mt-6 overflow-hidden rounded-[2rem] border border-amber-400/15 bg-gradient-to-br from-red-950/50 via-black/35 to-black/40 p-6 shadow-2xl shadow-black/50 backdrop-blur fade-up sm:p-8">
            <div class="pointer-events-none absolute -end-10 -top-12 h-48 w-48 rounded-full bg-amber-400/10 blur-3xl"></div>
            <span class="pointer-events-none absolute -bottom-20 end-8 select-none font-display text-[10rem] leading-none text-amber-400/5" aria-hidden="true">☥</span>

            <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex min-w-0 items-center gap-4">
                    <a href="{{ route('authors.show', $author) }}" class="relative shrink-0">
                        <span class="absolute -inset-1 rounded-full bg-gradient-to-br from-amber-400/60 via-orange-500/30 to-red-600/20 blur-sm"></span>
                        <span class="relative grid h-20 w-20 place-items-center overflow-hidden rounded-full border-4 border-[#160806] bg-gradient-to-br from-red-600 to-red-950 font-display text-2xl font-bold text-amber-200 shadow-2xl shadow-black/50">
                            @if ($authorAvatar)
                                <img src="{{ $authorAvatar }}" alt="{{ $author->firstname }} {{ $author->lastname }}" class="h-full w-full object-cover">
                            @else
                                {{ $initials }}
                            @endif
                        </span>
                    </a>

                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-amber-300/60 rtl:tracking-normal">
                            {{ __('authors.articles_by', ['name' => $author->firstname . ' ' . $author->lastname]) }}
                        </p>
                        <h1 class="mt-1 truncate font-display text-2xl font-bold text-amber-50 sm:text-3xl">
                            {{ $author->firstname }} {{ $author->lastname }}
                        </h1>
                        @if ($author->username)
                            <p class="mt-0.5 text-xs font-semibold text-red-400/90">{{ '@'.$author->username }}</p>
                        @endif
                        @if ($author->bio)
                            <p class="mt-1 line-clamp-1 text-xs text-amber-100/40">{{ $author->bio }}</p>
                        @endif
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 sm:shrink-0">
                    <x-follow-button :user="$author" />

                    <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-400/15 bg-amber-400/[0.06] px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.12em] text-amber-200/70 rtl:tracking-normal">
                        <svg class="h-3.5 w-3.5 text-amber-400/60" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                        {{ __('authors.articles') }}
                        <span class="text-amber-400/30">·</span>
                        {{ number_format($articles->total()) }}
                    </span>
                </div>
            </div>
        </section>

        {{-- Articles --}}
        <div class="mt-8 flex items-end justify-between gap-3 border-b border-amber-400/10 pb-3">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-amber-300/60 rtl:tracking-normal">
                    {{ __('authors.title') }}
                </p>
                <h2 class="mt-1 font-display text-2xl font-bold text-amber-50">
                    {{ __('articles.latest') }}
                </h2>
            </div>

            <span class="shrink-0 text-xs text-amber-100/35">
                {{ __('authors.articles') }}
                <span class="text-amber-100/20">·</span>
                {{ number_format($articles->total()) }}
            </span>
        </div>

        @if ($articles->isEmpty())
            <div class="mt-6 rounded-[2rem] border border-dashed border-amber-400/20 bg-black/20 px-6 py-20 text-center backdrop-blur">
                <span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl border border-amber-400/20 bg-amber-400/10 font-display text-2xl text-amber-300/60">☥</span>
                <p class="mt-4 font-display text-lg font-bold text-amber-100">{{ __('authors.no_articles') }}</p>
            </div>
        @else
            <div class="mt-5 space-y-3 fade-up">
                @foreach ($articles as $article)
                    <x-feed-article :article="$article" />
                @endforeach
            </div>

            @if ($articles->hasPages())
                @php $paginator = $articles->withQueryString(); @endphp

                <nav class="mt-10 flex items-center justify-center gap-1.5" aria-label="{{ __('authors.pagination') }}">
                    @if (! $paginator->onFirstPage())
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="grid h-9 min-w-9 place-items-center rounded-lg border border-amber-400/15 px-3 text-xs text-amber-100/70 transition hover:border-amber-400/40 hover:text-amber-100">
                            <span class="inline-block rtl:rotate-180">‹</span>
                        </a>
                    @endif

                    @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                        <a href="{{ $url }}" @class([
                            'grid h-9 min-w-9 place-items-center rounded-lg border px-3 text-xs transition',
                            'border-amber-400/40 bg-gradient-to-r from-red-700 to-red-600 font-bold text-white shadow-md shadow-red-950/30' => $page == $paginator->currentPage(),
                            'border-amber-400/15 text-amber-100/65 hover:border-amber-400/40 hover:text-amber-100' => $page != $paginator->currentPage(),
                        ])>{{ $page }}</a>
                    @endforeach

                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="grid h-9 min-w-9 place-items-center rounded-lg border border-amber-400/15 px-3 text-xs text-amber-100/70 transition hover:border-amber-400/40 hover:text-amber-100">
                            <span class="inline-block rtl:rotate-180">›</span>
                        </a>
                    @endif
                </nav>
            @endif
        @endif
    </div>
@endsection
