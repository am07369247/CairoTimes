@extends('layouts.blog')

@section('title', __('articles.title') . ' — CairoTimes')
@section('meta_description', __('articles.subtitle'))

@section('content')
    @php
        $isFiltered = request('category') || request('tag');
        $featured = $articles->first();
        $plain = fn ($t) => Str::limit(trim(strip_tags($t)), 200);
        $initials = fn ($u) => mb_substr($u->firstname, 0, 1) . mb_substr($u->lastname, 0, 1);
    @endphp

    <div class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8">
        <section class="mb-10 text-center fade-up">
            <div class="mx-auto mb-4 grid h-16 w-16 place-items-center rounded-2xl border border-amber-400/30 bg-gradient-to-br from-red-700/80 to-red-950/90 text-4xl text-amber-300 shadow-lg shadow-black/40">☥</div>
            <h1 class="mt-2 font-display text-3xl font-bold tracking-widest text-amber-400 sm:text-5xl">CAIRO<span class="text-orange-200">TIMES</span></h1>
            <p class="mx-auto mt-3 max-w-xl text-sm leading-7 text-amber-100/55">{{ __('articles.subtitle') }}</p>

            @if (auth()->check() && auth()->user()->hasVerifiedEmail())
                <a href="{{ route('articles.create') }}" class="mt-6 inline-flex items-center gap-2 rounded-xl border border-amber-400/30 bg-gradient-to-r from-red-700 to-red-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-red-950/50 transition hover:-translate-y-0.5 hover:from-red-600 hover:to-red-500">
                    <span class="text-base leading-none">+</span> {{ __('articles.write') }}
                </a>
            @endif
        </section>

        <nav class="mb-10 flex flex-wrap justify-center gap-2" aria-label="{{ __('articles.field_category') }}">
            @php $allActive = ! $isFiltered; @endphp
            <a href="{{ route('articles.index') }}" @class(['rounded-full border px-4 py-1.5 text-xs font-semibold transition', 'border-amber-400/40 bg-gradient-to-r from-red-700 to-red-600 text-white shadow-md shadow-red-950/40' => $allActive, 'border-amber-400/15 bg-black/25 text-amber-100/60 hover:border-amber-400/30 hover:text-amber-100' => ! $allActive])>
                {{ __('articles.all') }}
            </a>
            @foreach ($categories as $category)
                @php $active = request('category') == $category->id; @endphp
                <a href="{{ route('articles.index', ['category' => $category->id]) }}" @class(['rounded-full border px-4 py-1.5 text-xs font-semibold transition', 'border-amber-400/40 bg-gradient-to-r from-red-700 to-red-600 text-white shadow-md shadow-red-950/40' => $active, 'border-amber-400/15 bg-black/25 text-amber-100/60 hover:border-amber-400/30 hover:text-amber-100' => ! $active])>
                    {{ $category->name }} <span class="ms-1 opacity-60">{{ $category->articles_count }}</span>
                </a>
            @endforeach
        </nav>

        @if ($articles->isEmpty())
            <div class="rounded-2xl border border-amber-400/15 bg-red-950/25 px-6 py-16 text-center backdrop-blur">
                <h2 class="font-display text-2xl font-bold text-amber-100">{{ __('articles.empty') }}</h2>
                @if (auth()->check() && auth()->user()->hasVerifiedEmail())
                    <a href="{{ route('articles.create') }}" class="mt-5 inline-flex rounded-xl border border-amber-400/30 bg-gradient-to-r from-red-700 to-red-600 px-5 py-2.5 text-sm font-bold text-white transition hover:from-red-600 hover:to-red-500">
                        {{ __('articles.start_writing') }}
                    </a>
                @endif
            </div>
        @else
            @if ($articles->onFirstPage() && ! $isFiltered)
                <article class="mb-10 rounded-2xl border border-amber-400/25 bg-gradient-to-br from-red-950/45 via-black/30 to-black/40 p-6 shadow-2xl shadow-black/40 backdrop-blur fade-up sm:p-9">
                    <div class="flex flex-wrap items-center gap-2.5 text-[11px] font-semibold uppercase tracking-[0.2em]">
                        <span class="rounded-full border border-amber-400/30 bg-amber-400/10 px-2.5 py-0.5 text-amber-300">{{ __('articles.featured') }}</span>
                        @if ($featured->category)
                            <span class="text-amber-400">{{ $featured->category->name }}</span>
                        @endif
                    </div>

                    <h2 class="mt-4 font-display text-2xl font-bold leading-snug text-amber-100 sm:text-4xl">
                        <a href="{{ route('articles.show', $featured) }}" class="transition hover:text-amber-300">{{ $featured->title }}</a>
                    </h2>

                    <p class="mt-3 line-clamp-3 max-w-3xl text-sm leading-7 text-amber-100/60">{{ $plain($featured->content) }}</p>

                    <div class="mt-6 flex items-center justify-between border-t border-amber-400/10 pt-4 text-xs">
                        <div class="flex items-center gap-3">
                            <span class="grid h-8 w-8 place-items-center rounded-full border border-amber-400/40 bg-red-900/70 text-[11px] font-bold text-amber-300">{{ $initials($featured->author) }}</span>
                            <div>
                               <div class="flex items-center gap-2 flex-wrap">
                                    <p class="font-semibold text-amber-100">
                                        {{ $featured->author->firstname }} {{ $featured->author->lastname }}
                                    </p>
                                    <x-follow-button :user="$featured->author" />
                                </div>
                                <p class="text-amber-100/40">{{ $featured->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                        <a href="{{ route('articles.show', $featured) }}" class="font-semibold text-amber-300 transition hover:text-amber-200">→</a>
                    </div>
                </article>
            @endif

            <section class="fade-up">
                <div class="mb-4 flex items-center justify-between border-b border-amber-400/10 pb-3">
                    <h2 class="text-[10px] font-bold uppercase tracking-[0.25em] text-amber-300/80">{{ __('articles.latest') }}</h2>
                    <span class="text-xs text-amber-100/35">{{ $articles->total() }} {{ __('articles.stories') }}</span>
                </div>

                <div class="space-y-3">
                    @foreach ($articles as $article)
                        @continue($articles->onFirstPage() && ! $isFiltered && $loop->first)

                        <article class="group rounded-2xl border border-amber-400/10 bg-black/25 p-5 transition hover:border-amber-400/30 hover:bg-black/40 sm:p-6">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                <div class="flex items-center gap-3">
                                    @if ($article->category)
                                        <a href="{{ route('articles.index', ['category' => $article->category->id]) }}" class="font-semibold uppercase tracking-[0.18em] text-amber-400 hover:text-amber-300">{{ $article->category->name }}</a>
                                    @endif
                                    <span class="text-amber-100/35">{{ $article->created_at->format('M d, Y') }}</span>
                                </div>
                            </div>

                            <h3 class="mt-2.5 font-display text-xl font-bold text-amber-100 transition group-hover:text-amber-300 sm:text-2xl">
                                <a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a>
                            </h3>

                            <p class="mt-2 line-clamp-2 text-sm leading-7 text-amber-100/55">{{ $plain($article->content) }}</p>

                            <div class="mt-4 flex items-center gap-2.5 text-xs text-amber-100/50">
                                <span class="grid h-6 w-6 place-items-center rounded-full border border-amber-400/30 bg-red-900/60 text-[10px] font-bold text-amber-300">{{ $initials($article->author) }}</span>
                                <span>{{ $article->author->firstname }} {{ $article->author->lastname }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($articles->hasPages())
                    @php $paginator = $articles->withQueryString(); @endphp
                    <nav class="mt-10 flex items-center justify-center gap-1.5" aria-label="Pagination">
                        @if (! $paginator->onFirstPage())
                            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="grid h-9 min-w-9 place-items-center rounded-lg border border-amber-400/15 px-3 text-xs text-amber-100/70 hover:border-amber-400/40">‹</a>
                        @endif
                        @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                            <a href="{{ $url }}" @class(['grid h-9 min-w-9 place-items-center rounded-lg border px-3 text-xs transition', 'border-amber-400/40 bg-gradient-to-r from-red-700 to-red-600 font-bold text-white' => $page == $paginator->currentPage(), 'border-amber-400/15 text-amber-100/65 hover:border-amber-400/40' => $page != $paginator->currentPage()])>{{ $page }}</a>
                        @endforeach
                        @if ($paginator->hasMorePages())
                            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="grid h-9 min-w-9 place-items-center rounded-lg border border-amber-400/15 px-3 text-xs text-amber-100/70 hover:border-amber-400/40">›</a>
                        @endif
                    </nav>
                @endif
            </section>
        @endif
    </div>
@endsection
