@extends('layouts.blog')

@section('title', __('authors.title') . ' — CairoTimes')
@section('meta_description', e(__('authors.subtitle')))

@section('content')
    @php
        $spotlight = $authors->onFirstPage() ? $authors->first() : null;
        $initials = fn ($person) => mb_substr($person->firstname ?? '', 0, 1)
            . mb_substr($person->lastname ?? '', 0, 1);
        $avatarUrl = fn ($person) => $person->avatar
            ? (Str::startsWith($person->avatar, ['http://', 'https://', '//']) ? $person->avatar : Storage::url($person->avatar))
            : null;
    @endphp

    <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">

        {{-- Hero --}}
        <section class="relative overflow-hidden rounded-[2rem] border border-amber-400/15 bg-gradient-to-br from-red-950/60 via-black/40 to-black/50 p-8 shadow-2xl shadow-black/50 backdrop-blur fade-up sm:p-12">
            <div class="pointer-events-none absolute -end-12 -top-12 h-56 w-56 rounded-full bg-amber-400/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-20 -start-10 h-64 w-64 rounded-full bg-red-700/20 blur-3xl"></div>
            <span class="pointer-events-none absolute end-8 top-1/2 hidden -translate-y-1/2 select-none font-display text-[11rem] leading-none text-amber-400/5 md:block" aria-hidden="true">☥</span>

            <div class="relative">
                <p class="text-[10px] font-bold uppercase tracking-[0.35em] text-amber-300/70 rtl:tracking-normal">
                    {{ __('authors.title') }}
                </p>

                <h1 class="mt-3 max-w-3xl font-display text-3xl font-bold leading-tight text-amber-50 sm:text-5xl">
                    {{ __('authors.subtitle') }}
                </h1>

                <div class="mt-7 flex flex-wrap items-center gap-2.5">
                    <span class="inline-flex items-center gap-2 rounded-full border border-amber-400/20 bg-black/25 px-3.5 py-1.5 text-xs font-semibold text-amber-200/80">
                        <svg class="h-3.5 w-3.5 text-amber-400/70" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        {{ __('authors.title') }}
                        <span class="text-amber-100/30">·</span>
                        {{ number_format($authors->total()) }}
                    </span>

                </div>
            </div>
        </section>

        @if ($authors->isEmpty())
            <div class="mt-6 rounded-[2rem] border border-dashed border-amber-400/20 bg-black/20 px-6 py-20 text-center backdrop-blur">
                <span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl border border-amber-400/20 bg-amber-400/10 font-display text-2xl text-amber-300/60">☥</span>
                <p class="mt-4 font-display text-lg font-bold text-amber-100">{{ __('authors.no_authors') }}</p>
            </div>
        @else
            {{-- Spotlight: the most followed author on page one --}}
            @if ($spotlight)
                @php
                    $spotlightInitials = $initials($spotlight);
                    $spotlightAvatar = $avatarUrl($spotlight);
                @endphp

                <section class="mt-6 fade-up" aria-label="{{ __('authors.title') }}">
                    <article class="group relative overflow-hidden rounded-[1.75rem] border border-amber-400/20 bg-gradient-to-br from-red-950/50 via-black/30 to-black/40 p-6 shadow-xl shadow-black/40 backdrop-blur transition duration-300 hover:border-amber-400/35 sm:p-8">
                        <div class="pointer-events-none absolute -end-10 -top-10 h-48 w-48 rounded-full bg-amber-400/10 blur-3xl"></div>
                        <div class="pointer-events-none absolute -bottom-16 start-1/3 h-40 w-40 rounded-full bg-red-600/15 blur-3xl"></div>

                        <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center">
                            <a href="{{ route('authors.show', $spotlight) }}" class="relative shrink-0 self-start sm:self-center">
                                <span class="absolute -inset-1 rounded-full bg-gradient-to-br from-amber-400/60 via-orange-500/30 to-red-600/20 blur-sm"></span>
                                <span class="relative grid h-24 w-24 place-items-center overflow-hidden rounded-full border-4 border-[#160806] bg-gradient-to-br from-red-600 to-red-950 font-display text-2xl font-bold text-amber-200 shadow-2xl shadow-black/50">
                                    @if ($spotlightAvatar)
                                        <img src="{{ $spotlightAvatar }}" alt="{{ $spotlight->firstname }} {{ $spotlight->lastname }}" class="h-full w-full object-cover">
                                    @else
                                        {{ $spotlightInitials }}
                                    @endif
                                </span>
                            </a>

                            <div class="min-w-0 flex-1">
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-400/30 bg-amber-400/10 px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.2em] text-amber-300 rtl:tracking-normal">
                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                                    {{ __('authors.top_author') }}
                                </span>

                                <h2 class="mt-2.5 font-display text-2xl font-bold text-amber-50 sm:text-3xl">
                                    <a href="{{ route('authors.show', $spotlight) }}" class="transition hover:text-amber-300">
                                        {{ $spotlight->firstname }} {{ $spotlight->lastname }}
                                    </a>
                                </h2>

                                @if ($spotlight->username)
                                    <p class="mt-0.5 text-sm font-semibold text-red-400/90">{{ '@'.$spotlight->username }}</p>
                                @endif

                                <p class="mt-2 max-w-xl line-clamp-2 text-sm leading-6 text-amber-100/50">
                                    {{ $spotlight->bio ?: __('authors.no_bio') }}
                                </p>

                                <div class="mt-4 flex flex-wrap items-center gap-2 text-[10px] font-semibold uppercase tracking-[0.15em] rtl:tracking-normal">
                                    <span class="rounded-full border border-amber-400/15 bg-amber-400/[0.06] px-2.5 py-1 text-amber-200/70">
                                        {{ __('authors.articles') }}
                                        <span class="text-amber-400/30">·</span>
                                        {{ number_format($spotlight->articles_count) }}
                                    </span>
                                    <span class="rounded-full border border-amber-400/15 bg-amber-400/[0.06] px-2.5 py-1 text-amber-200/70">
                                        {{ __('authors.followers') }}
                                        <span class="text-amber-400/30">·</span>
                                        {{ number_format($spotlight->followers_count) }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex shrink-0 flex-col gap-2 sm:w-40">
                                <div class="flex justify-center sm:justify-end">
                                    <x-follow-button :user="$spotlight" />
                                </div>
                                <a href="{{ route('authors.show', $spotlight) }}"
                                   class="rounded-xl border border-amber-400/20 bg-black/20 px-3 py-2 text-center text-xs font-semibold text-amber-100/70 transition hover:border-amber-400/40 hover:bg-black/30 hover:text-amber-100">
                                    {{ __('authors.view_profile') }}
                                </a>
                                <a href="{{ route('authors.articles', $spotlight) }}"
                                   class="rounded-xl bg-gradient-to-r from-red-700 to-red-600 px-3 py-2 text-center text-xs font-bold text-white shadow-md shadow-red-950/30 transition hover:from-red-600 hover:to-red-500">
                                    {{ __('authors.view_articles') }}
                                </a>
                            </div>
                        </div>
                    </article>
                </section>
            @endif

            {{-- Author grid --}}
            @if ($authors->count() > ($spotlight ? 1 : 0))
                <section class="mt-8">
                    <div class="mb-4 flex items-end justify-between gap-3 border-b border-amber-400/10 pb-3">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-amber-300/60 rtl:tracking-normal">
                                {{ __('authors.subtitle') }}
                            </p>
                            <h2 class="mt-1 font-display text-2xl font-bold text-amber-50">
                                {{ __('authors.title') }}
                            </h2>
                        </div>

                        <span class="shrink-0 rounded-full border border-amber-400/15 bg-black/25 px-3 py-1 text-[10px] font-bold text-amber-200/50">
                            {{ __('authors.title') }}
                            <span class="text-amber-100/25">·</span>
                            {{ number_format($authors->total()) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($authors as $author)
                            @continue($spotlight && $loop->first)

                            @php
                                $authorInitials = $initials($author);
                                $authorAvatar = $avatarUrl($author);
                            @endphp

                            <article class="group relative flex flex-col overflow-hidden rounded-2xl border border-amber-400/10 bg-black/30 backdrop-blur transition duration-300 hover:-translate-y-1 hover:border-amber-400/30 hover:bg-black/40 hover:shadow-2xl hover:shadow-black/50">
                                <div class="h-px bg-gradient-to-r from-transparent via-amber-400/0 to-transparent transition duration-300 group-hover:via-amber-400/60"></div>

                                <div class="flex flex-1 flex-col p-5">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="flex min-w-0 items-center gap-3">
                                            <a href="{{ route('authors.show', $author) }}" class="relative shrink-0">
                                                <span class="absolute -inset-0.5 rounded-full bg-gradient-to-br from-amber-400/40 to-red-500/20 blur-[1px]"></span>
                                                <span class="relative grid h-14 w-14 place-items-center overflow-hidden rounded-full border border-amber-400/30 bg-gradient-to-br from-red-700 to-red-950 text-sm font-bold text-amber-200">
                                                    @if ($authorAvatar)
                                                        <img src="{{ $authorAvatar }}" alt="{{ $author->firstname }} {{ $author->lastname }}" class="h-full w-full object-cover">
                                                    @else
                                                        {{ $authorInitials }}
                                                    @endif
                                                </span>
                                            </a>

                                            <div class="min-w-0">
                                                <a href="{{ route('authors.show', $author) }}"
                                                   class="block truncate font-display text-lg font-bold text-amber-50 transition hover:text-amber-300">
                                                    {{ $author->firstname }} {{ $author->lastname }}
                                                </a>
                                                @if ($author->username)
                                                    <p class="truncate text-xs font-semibold text-red-400/90">{{ '@'.$author->username }}</p>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="shrink-0">
                                            <x-follow-button :user="$author" />
                                        </div>
                                    </div>

                                    <p class="mt-3 line-clamp-2 text-sm leading-6 text-amber-100/50">
                                        {{ $author->bio ?: __('authors.no_bio') }}
                                    </p>

                                    <div class="mt-4 grid grid-cols-2 gap-2">
                                        <div class="rounded-xl border border-amber-400/10 bg-amber-400/[0.04] px-3 py-2 transition group-hover:border-amber-400/20 group-hover:bg-amber-400/[0.06]">
                                            <div class="font-display text-base font-bold text-amber-100">{{ number_format($author->articles_count) }}</div>
                                            <div class="text-[9px] font-bold uppercase tracking-[0.15em] text-amber-100/35 rtl:tracking-normal">{{ __('authors.articles') }}</div>
                                        </div>
                                        <div class="rounded-xl border border-amber-400/10 bg-amber-400/[0.04] px-3 py-2 transition group-hover:border-amber-400/20 group-hover:bg-amber-400/[0.06]">
                                            <div class="font-display text-base font-bold text-amber-100">{{ number_format($author->followers_count) }}</div>
                                            <div class="text-[9px] font-bold uppercase tracking-[0.15em] text-amber-100/35 rtl:tracking-normal">{{ __('authors.followers') }}</div>
                                        </div>
                                    </div>

                                    <div class="mt-4 flex items-center gap-2">
                                        <a href="{{ route('authors.show', $author) }}"
                                           class="flex-1 rounded-xl border border-amber-400/15 px-3 py-2 text-center text-xs font-semibold text-amber-100/60 transition hover:border-amber-400/35 hover:bg-amber-400/5 hover:text-amber-100">
                                            {{ __('authors.view_profile') }}
                                        </a>
                                        <a href="{{ route('authors.articles', $author) }}"
                                           class="flex-1 rounded-xl bg-gradient-to-r from-red-700 to-red-600 px-3 py-2 text-center text-xs font-bold text-white shadow-md shadow-red-950/25 transition hover:from-red-600 hover:to-red-500">
                                            {{ __('authors.view_articles') }}
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($authors->hasPages())
                @php $paginator = $authors->withQueryString(); @endphp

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
