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
        <section class="relative overflow-hidden rounded-3xl border border-white/[0.08] bg-[#0f0f15] p-8 shadow-2xl shadow-black/50 fade-up sm:p-12">
            <div class="pointer-events-none absolute -end-12 -top-12 h-56 w-56 rounded-full bg-pink-500/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-20 -start-10 h-64 w-64 rounded-full bg-violet-500/10 blur-3xl"></div>
            <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-pink-500/40 to-transparent"></div>

            <div class="relative">
                <p class="section-label">{{ __('authors.title') }}</p>

                <h1 class="mt-4 max-w-3xl font-display text-3xl font-bold leading-tight text-white sm:text-5xl">
                    {{ __('authors.subtitle') }}
                </h1>

                <div class="mt-7 flex flex-wrap items-center gap-2.5">
                    <span class="pill">
                        <svg class="h-3.5 w-3.5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        {{ __('authors.title') }}
                        <span class="text-zinc-600">·</span>
                        {{ number_format($authors->total()) }}
                    </span>
                </div>
            </div>
        </section>

        @if ($authors->isEmpty())
            <div class="surface mt-6 rounded-3xl px-6 py-20 text-center">
                <span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl border border-white/10 bg-gradient-to-br from-pink-500/15 to-violet-500/10 text-pink-300">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </span>
                <p class="mt-4 font-display text-lg font-bold text-white">{{ __('authors.no_authors') }}</p>
            </div>
        @else
            {{-- Spotlight --}}
            @if ($spotlight)
                @php
                    $spotlightInitials = $initials($spotlight);
                    $spotlightAvatar = $avatarUrl($spotlight);
                @endphp

                <section class="mt-6 fade-up" aria-label="{{ __('authors.title') }}">
                    <article class="group relative overflow-hidden rounded-3xl border border-pink-500/20 bg-gradient-to-br from-pink-500/[0.07] via-[#0f0f15] to-[#0f0f15] p-6 shadow-xl shadow-black/40 sm:p-8">
                        <div class="pointer-events-none absolute -end-10 -top-10 h-48 w-48 rounded-full bg-pink-500/10 blur-3xl"></div>
                        <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-pink-500/50 to-transparent"></div>

                        <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center">
                            <a href="{{ route('authors.show', $spotlight) }}" class="relative shrink-0 self-start sm:self-center">
                                <span class="absolute -inset-1 rounded-full bg-gradient-to-br from-pink-500/60 via-fuchsia-500/30 to-violet-600/30 blur-sm"></span>
                                <span class="relative grid h-24 w-24 place-items-center overflow-hidden rounded-full border-4 border-[#101015] bg-gradient-to-br from-pink-500/30 to-violet-500/30 font-display text-2xl font-bold text-pink-100 shadow-2xl shadow-black/50">
                                    @if ($spotlightAvatar)
                                        <img src="{{ $spotlightAvatar }}" alt="{{ $spotlight->firstname }} {{ $spotlight->lastname }}" class="h-full w-full object-cover">
                                    @else
                                        {{ $spotlightInitials }}
                                    @endif
                                </span>
                            </a>

                            <div class="min-w-0 flex-1">
                                <span class="inline-flex items-center gap-1.5 rounded-md border border-pink-500/30 bg-pink-500/10 px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.2em] text-pink-300 rtl:tracking-normal">
                                    <span class="h-1.5 w-1.5 rounded-full bg-pink-400"></span>
                                    {{ __('authors.top_author') }}
                                </span>

                                <h2 class="mt-2.5 font-display text-2xl font-bold text-white sm:text-3xl">
                                    <a href="{{ route('authors.show', $spotlight) }}" class="transition hover:text-pink-200">
                                        {{ $spotlight->firstname }} {{ $spotlight->lastname }}
                                    </a>
                                </h2>

                                @if ($spotlight->username)
                                    <p class="mt-0.5 text-sm font-semibold text-pink-400/90">{{ '@'.$spotlight->username }}</p>
                                @endif

                                <p class="mt-2 max-w-xl line-clamp-2 text-sm leading-6 text-zinc-500">
                                    {{ $spotlight->bio ?: __('authors.no_bio') }}
                                </p>

                                <div class="mt-4 flex flex-wrap items-center gap-2">
                                    <span class="pill">
                                        {{ __('authors.articles') }}
                                        <span class="text-zinc-600">·</span>
                                        {{ number_format($spotlight->articles_count) }}
                                    </span>
                                    <span class="pill">
                                        {{ __('authors.followers') }}
                                        <span class="text-zinc-600">·</span>
                                        {{ number_format($spotlight->followers_count) }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex shrink-0 flex-col gap-2 sm:w-40">
                                <div class="flex justify-center sm:justify-end">
                                    <x-follow-button :user="$spotlight" />
                                </div>
                                <a href="{{ route('authors.show', $spotlight) }}" class="btn-ghost px-3 py-2 text-xs">
                                    {{ __('authors.view_profile') }}
                                </a>
                                <a href="{{ route('authors.articles', $spotlight) }}" class="btn-primary px-3 py-2 text-xs">
                                    {{ __('authors.view_articles') }}
                                </a>
                            </div>
                        </div>
                    </article>
                </section>
            @endif

            {{-- Author grid --}}
            @if ($authors->count() > ($spotlight ? 1 : 0))
                <section class="mt-10">
                    <div class="mb-4 flex items-end justify-between gap-3 border-b border-white/[0.07] pb-3">
                        <div>
                            <p class="section-label">{{ __('authors.subtitle') }}</p>
                            <h2 class="mt-2 font-display text-2xl font-bold text-white">
                                {{ __('authors.title') }}
                            </h2>
                        </div>

                        <span class="shrink-0 rounded-lg border border-white/[0.07] bg-white/[0.02] px-3 py-1 text-[10px] font-bold text-zinc-500">
                            {{ __('authors.title') }}
                            <span class="text-zinc-700">·</span>
                            {{ number_format($authors->total()) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($authors as $author)
                            @continue($spotlight && $loop->first)

                            @php
                                $authorInitials = $initials($author);
                                $authorAvatar = $avatarUrl($author);
                            @endphp

                            <article class="surface surface-hover group relative flex flex-col overflow-hidden rounded-2xl">
                                <div class="h-px bg-gradient-to-r from-transparent via-pink-500/0 to-transparent transition duration-300 group-hover:via-pink-500/50"></div>

                                <div class="flex flex-1 flex-col p-5">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="flex min-w-0 items-center gap-3">
                                            <a href="{{ route('authors.show', $author) }}" class="relative shrink-0">
                                                <span class="absolute -inset-0.5 rounded-full bg-gradient-to-br from-pink-500/40 to-violet-500/20 blur-[1px]"></span>
                                                <span class="relative grid h-14 w-14 place-items-center overflow-hidden rounded-full border border-white/10 bg-gradient-to-br from-pink-500/25 to-violet-500/25 text-sm font-bold text-pink-100">
                                                    @if ($authorAvatar)
                                                        <img src="{{ $authorAvatar }}" alt="{{ $author->firstname }} {{ $author->lastname }}" class="h-full w-full object-cover">
                                                    @else
                                                        {{ $authorInitials }}
                                                    @endif
                                                </span>
                                            </a>

                                            <div class="min-w-0">
                                                <a href="{{ route('authors.show', $author) }}"
                                                   class="block truncate font-display text-lg font-bold text-white transition hover:text-pink-200">
                                                    {{ $author->firstname }} {{ $author->lastname }}
                                                </a>
                                                @if ($author->username)
                                                    <p class="truncate text-xs font-semibold text-pink-400/80">{{ '@'.$author->username }}</p>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="shrink-0">
                                            <x-follow-button :user="$author" />
                                        </div>
                                    </div>

                                    <p class="mt-3 line-clamp-2 text-sm leading-6 text-zinc-500">
                                        {{ $author->bio ?: __('authors.no_bio') }}
                                    </p>

                                    <div class="mt-4 grid grid-cols-2 gap-2">
                                        <div class="rounded-xl border border-white/[0.06] bg-white/[0.02] px-3 py-2 transition group-hover:border-pink-500/20 group-hover:bg-pink-500/[0.04]">
                                            <div class="font-display text-base font-bold text-white">{{ number_format($author->articles_count) }}</div>
                                            <div class="text-[9px] font-bold uppercase tracking-[0.15em] text-zinc-600 rtl:tracking-normal">{{ __('authors.articles') }}</div>
                                        </div>
                                        <div class="rounded-xl border border-white/[0.06] bg-white/[0.02] px-3 py-2 transition group-hover:border-pink-500/20 group-hover:bg-pink-500/[0.04]">
                                            <div class="font-display text-base font-bold text-white">{{ number_format($author->followers_count) }}</div>
                                            <div class="text-[9px] font-bold uppercase tracking-[0.15em] text-zinc-600 rtl:tracking-normal">{{ __('authors.followers') }}</div>
                                        </div>
                                    </div>

                                    <div class="mt-4 flex items-center gap-2">
                                        <a href="{{ route('authors.show', $author) }}"
                                           class="flex-1 rounded-lg border border-white/[0.07] px-3 py-2 text-center text-xs font-semibold text-zinc-400 transition hover:border-pink-500/30 hover:bg-white/[0.03] hover:text-white">
                                            {{ __('authors.view_profile') }}
                                        </a>
                                        <a href="{{ route('authors.articles', $author) }}"
                                           class="flex-1 rounded-lg bg-gradient-to-r from-pink-500 to-violet-500 px-3 py-2 text-center text-xs font-bold text-white shadow-md shadow-pink-950/25 transition hover:brightness-110">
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
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="grid h-9 min-w-9 place-items-center rounded-lg border border-white/[0.07] px-3 text-xs text-zinc-500 transition hover:border-white/15 hover:text-white">
                            <span class="inline-block rtl:rotate-180">‹</span>
                        </a>
                    @endif

                    @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                        <a href="{{ $url }}" @class([
                            'grid h-9 min-w-9 place-items-center rounded-lg border px-3 text-xs transition',
                            'border-pink-500/30 bg-pink-500/10 font-bold text-pink-200' => $page == $paginator->currentPage(),
                            'border-white/[0.07] text-zinc-500 hover:border-white/15 hover:text-white' => $page != $paginator->currentPage(),
                        ])>{{ $page }}</a>
                    @endforeach

                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="grid h-9 min-w-9 place-items-center rounded-lg border border-white/[0.07] px-3 text-xs text-zinc-500 transition hover:border-white/15 hover:text-white">
                            <span class="inline-block rtl:rotate-180">›</span>
                        </a>
                    @endif
                </nav>
            @endif
        @endif
    </div>
@endsection
