@extends('layouts.blog')

@section('title', __('articles.title') . ' — CairoTimes')
@section('meta_description', __('articles.subtitle'))

@section('content')
    @php
        $isFiltered = request('category') || request('tag');
        $featured = $articles->first();
        $plain = fn ($t) => Str::limit(trim(strip_tags(preg_replace('/\[\[media:\d+\]\]/', '', $t ?? ''))), 200);
        $initials = fn ($u) => mb_substr($u->firstname, 0, 1) . mb_substr($u->lastname, 0, 1);
    @endphp

    <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">

        {{-- Header --}}
        <section class="fade-up">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="section-label">{{ __('articles.latest') }}</p>
                    <h1 class="mt-4 font-display text-4xl font-bold tracking-tight text-white sm:text-6xl">
                        {{ __('articles.title') }}
                    </h1>
                    <p class="mt-4 max-w-2xl text-base leading-8 text-zinc-500">
                        {{ __('articles.subtitle') }}
                    </p>
                </div>
            </div>

            {{-- Category filter --}}
            <nav class="mt-9 flex flex-wrap gap-2" aria-label="{{ __('articles.field_category') }}">
                @php $allActive = ! $isFiltered; @endphp
                <a href="{{ route('articles.index') }}" @class([
                    'pill',
                    'border-pink-500/30 bg-pink-500/10 text-pink-200' => $allActive,
                ])>
                    {{ __('articles.all') }}
                </a>

                @foreach ($categories as $category)
                    @php $active = request('category') == $category->id; @endphp
                    <a href="{{ route('articles.index', ['category' => $category->id]) }}" @class([
                        'pill',
                        'border-pink-500/30 bg-pink-500/10 text-pink-200' => $active,
                    ])>
                        {{ $category->name }}
                        <span class="text-[10px] opacity-50">{{ $category->articles_count }}</span>
                    </a>
                @endforeach
            </nav>
        </section>

        @if ($articles->isEmpty())
            <div class="surface mt-10 rounded-3xl px-6 py-20 text-center fade-up">
                <span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl border border-white/10 bg-gradient-to-br from-pink-500/15 to-violet-500/10 text-pink-300">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                </span>
                <h2 class="mt-5 font-display text-2xl font-bold text-white">{{ __('articles.empty') }}</h2>
            </div>
        @else
            {{-- Featured story --}}
            @if ($articles->onFirstPage() && ! $isFiltered)
                <article class="group relative mt-10 overflow-hidden rounded-3xl border border-white/[0.08] bg-[#0f0f15] p-6 fade-up sm:p-10">
                    <div class="pointer-events-none absolute -end-24 -top-24 h-72 w-72 rounded-full bg-pink-500/10 blur-3xl transition group-hover:bg-pink-500/15"></div>
                    <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-pink-500/40 to-transparent"></div>

                    <div class="relative flex flex-wrap items-center gap-2.5 text-[11px] font-semibold uppercase tracking-[0.2em]">
                        <span class="rounded-md border border-pink-500/25 bg-pink-500/10 px-2.5 py-1 text-pink-300">{{ __('articles.featured') }}</span>
                        @if ($featured->category)
                            <a href="{{ route('articles.index', ['category' => $featured->category->id]) }}" class="text-zinc-500 transition hover:text-zinc-300">
                                {{ $featured->category->name }}
                            </a>
                        @endif
                        <span class="text-zinc-700">/</span>
                        <span class="text-zinc-600">{{ $featured->created_at->format('M d, Y') }}</span>
                    </div>

                    <h2 class="relative mt-5 max-w-3xl font-display text-3xl font-bold leading-tight text-white transition group-hover:text-pink-100 sm:text-5xl">
                        <a href="{{ route('articles.show', $featured) }}">{{ $featured->title }}</a>
                    </h2>

                    <p class="relative mt-4 max-w-3xl text-sm leading-8 text-zinc-500 sm:text-base">
                        {{ $plain($featured->content) }}
                    </p>

                    <div class="relative mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-white/[0.07] pt-5">
                        <div class="flex items-center gap-3">
                            <span class="grid h-9 w-9 place-items-center rounded-full border border-white/10 bg-gradient-to-br from-pink-500/20 to-violet-500/20 text-[11px] font-bold text-pink-200">
                                {{ $initials($featured->author) }}
                            </span>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="text-sm font-semibold text-zinc-200">{{ $featured->author->firstname }} {{ $featured->author->lastname }}</p>
                                    <x-follow-button :user="$featured->author" />
                                </div>
                                <p class="text-xs text-zinc-600">{{ $featured->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>

                        <a href="{{ route('articles.show', $featured) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-pink-400 transition hover:text-pink-300">
                            {{ __('feed.read_story') }}
                            <svg class="h-4 w-4 transition group-hover:translate-x-0.5 rtl:group-hover:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </a>
                    </div>
                </article>
            @endif

            {{-- Latest stories --}}
            <section class="mt-12 fade-up">
                <div class="mb-5 flex items-center justify-between gap-3">
                    <p class="section-label">{{ __('articles.latest') }}</p>
                    <span class="text-xs text-zinc-600">{{ $articles->total() }} {{ __('articles.stories') }}</span>
                </div>

                <div class="grid gap-3">
                    @foreach ($articles as $article)
                        @continue($articles->onFirstPage() && ! $isFiltered && $loop->first)

                        <article class="surface surface-hover group rounded-2xl p-5 sm:p-6">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.16em]">
                                        @if ($article->category)
                                            <a href="{{ route('articles.index', ['category' => $article->category->id]) }}" class="text-pink-400 transition hover:text-pink-300">
                                                {{ $article->category->name }}
                                            </a>
                                            <span class="text-zinc-700">/</span>
                                        @endif
                                        <span class="text-zinc-600">{{ $article->created_at->format('M d, Y') }}</span>
                                    </div>

                                    <h3 class="mt-2.5 font-display text-xl font-bold leading-snug text-white transition group-hover:text-pink-100 sm:text-2xl">
                                        <a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a>
                                    </h3>

                                    <p class="mt-2 line-clamp-2 text-sm leading-7 text-zinc-500">
                                        {{ $plain($article->content) }}
                                    </p>

                                    <div class="mt-4 flex items-center gap-2.5 text-xs text-zinc-500">
                                        <span class="grid h-7 w-7 place-items-center rounded-full border border-white/10 bg-gradient-to-br from-pink-500/15 to-violet-500/15 text-[10px] font-bold text-pink-200">
                                            {{ $initials($article->author) }}
                                        </span>
                                        <span>{{ $article->author->firstname }} {{ $article->author->lastname }}</span>
                                        <x-follow-button :user="$article->author" />
                                    </div>
                                </div>

                                <a href="{{ route('articles.show', $article) }}"
                                   class="grid h-10 w-10 shrink-0 place-items-center rounded-xl border border-white/[0.07] bg-white/[0.02] text-zinc-500 transition group-hover:border-pink-500/25 group-hover:text-pink-300">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($articles->hasPages())
                    @php $paginator = $articles->withQueryString(); @endphp
                    <nav class="mt-9 flex items-center justify-center gap-1.5" aria-label="Pagination">
                        @if (! $paginator->onFirstPage())
                            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="grid h-9 min-w-9 place-items-center rounded-lg border border-white/[0.07] px-3 text-xs text-zinc-500 transition hover:border-white/15 hover:text-white">‹</a>
                        @endif

                        @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                            <a href="{{ $url }}" @class([
                                'grid h-9 min-w-9 place-items-center rounded-lg border px-3 text-xs transition',
                                'border-pink-500/30 bg-pink-500/10 font-bold text-pink-200' => $page == $paginator->currentPage(),
                                'border-white/[0.07] text-zinc-500 hover:border-white/15 hover:text-white' => $page != $paginator->currentPage(),
                            ])>{{ $page }}</a>
                        @endforeach

                        @if ($paginator->hasMorePages())
                            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="grid h-9 min-w-9 place-items-center rounded-lg border border-white/[0.07] px-3 text-xs text-zinc-500 transition hover:border-white/15 hover:text-white">›</a>
                        @endif
                    </nav>
                @endif
            </section>
        @endif
    </div>
@endsection
