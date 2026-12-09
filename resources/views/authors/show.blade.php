@extends('layouts.blog')

@section('title', e($author->firstname . ' ' . $author->lastname . ' — CairoTimes'))
@section('meta_description', e(Str::limit(strip_tags($author->bio ?: __('authors.subtitle')), 155)))

@section('content')
    @php
        $initials = mb_substr($author->firstname ?? '', 0, 1) . mb_substr($author->lastname ?? '', 0, 1);
        $authorAvatar = $author->avatar
            ? (Str::startsWith($author->avatar, ['http://', 'https://', '//']) ? $author->avatar : Storage::url($author->avatar))
            : null;
    @endphp

    <div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">

        <a href="{{ route('authors.index') }}"
           class="group inline-flex items-center gap-2 text-sm font-semibold text-zinc-500 transition hover:text-white">
            <span class="transition group-hover:-translate-x-1 rtl:group-hover:translate-x-1">{{ __('authors.back_to_authors') }}</span>
        </a>

        <section class="relative mt-6 overflow-hidden rounded-3xl border border-white/[0.08] bg-[#0f0f15] shadow-2xl shadow-black/50 fade-up">

            {{-- Banner --}}
            <div class="relative h-52 overflow-hidden bg-gradient-to-br from-pink-500/20 via-[#0f0f15] to-violet-500/20 sm:h-60">
                <div class="pointer-events-none absolute inset-0 bg-grid opacity-70"></div>
                <div class="pointer-events-none absolute -end-16 -top-16 h-64 w-64 rounded-full bg-pink-500/20 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-20 -start-10 h-56 w-56 rounded-full bg-violet-500/20 blur-3xl"></div>

                <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-[#0f0f15] to-transparent"></div>

                <div class="absolute start-6 top-5 end-6 sm:start-8 sm:top-7 sm:end-8">
                    <p class="section-label">{{ __('authors.title') }}</p>
                    <h1 class="mt-3 max-w-xl font-display text-3xl font-bold leading-tight text-white drop-shadow-lg sm:text-4xl">
                        {{ $author->firstname }} {{ $author->lastname }}
                    </h1>
                    @if ($author->username)
                        <p class="mt-1 text-sm font-semibold text-pink-300/90">{{ '@'.$author->username }}</p>
                    @endif
                </div>
            </div>

            <div class="relative px-6 pb-8 sm:px-8">
                <div class="-mt-14 flex flex-col gap-4 sm:-mt-16 sm:flex-row sm:items-end sm:justify-between">
                    <div class="flex items-end gap-4">
                        <div class="relative shrink-0">
                            <span class="absolute -inset-1 rounded-full bg-gradient-to-br from-pink-500/70 via-fuchsia-500/40 to-violet-600/30 blur-sm"></span>
                            <div class="relative grid h-28 w-28 place-items-center overflow-hidden rounded-full border-4 border-[#0f0f15] bg-gradient-to-br from-pink-500/30 to-violet-500/30 font-display text-3xl font-bold text-pink-100 shadow-2xl shadow-black/60">
                                @if ($authorAvatar)
                                    <img src="{{ $authorAvatar }}" alt="{{ $author->firstname }} {{ $author->lastname }}" class="h-full w-full object-cover">
                                @else
                                    {{ $initials }}
                                @endif
                            </div>
                        </div>

                        <div class="hidden pb-1 sm:block">
                            <span class="inline-flex items-center gap-1.5 rounded-lg border border-white/[0.07] bg-white/[0.02] px-3 py-1.5 text-[10px] font-semibold text-zinc-500">
                                <svg class="h-3.5 w-3.5 text-pink-400/70" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ __('authors.member_since') }} {{ $author->created_at?->locale(app()->getLocale())->translatedFormat('F Y') }}
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5 sm:pb-2">
                        <x-follow-button :user="$author" />
                        <a href="{{ route('authors.articles', $author) }}" class="btn-primary">
                            {{ __('authors.view_articles') }}
                            <svg class="h-4 w-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5-5 5M6 12h12"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <p class="mt-4 inline-flex items-center gap-1.5 text-[10px] font-semibold text-zinc-600 sm:hidden">
                    <svg class="h-3.5 w-3.5 text-pink-400/70" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ __('authors.member_since') }} {{ $author->created_at?->locale(app()->getLocale())->translatedFormat('F Y') }}
                </p>

                {{-- Stats --}}
                <div class="mt-7 grid grid-cols-3 gap-2.5">
                    <div class="group rounded-2xl border border-white/[0.06] bg-white/[0.02] px-3 py-4 text-center transition hover:border-pink-500/25 hover:bg-pink-500/[0.04]">
                        <svg class="mx-auto mb-2 h-4 w-4 text-pink-400/50 transition group-hover:text-pink-400/80" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                        <div class="font-display text-2xl font-bold text-white">{{ number_format($author->articles_count) }}</div>
                        <div class="mt-1 text-[9px] font-bold uppercase tracking-[0.2em] text-zinc-600 rtl:tracking-normal">{{ __('authors.articles') }}</div>
                    </div>

                    <div class="group rounded-2xl border border-white/[0.06] bg-white/[0.02] px-3 py-4 text-center transition hover:border-pink-500/25 hover:bg-pink-500/[0.04]">
                        <svg class="mx-auto mb-2 h-4 w-4 text-pink-400/50 transition group-hover:text-pink-400/80" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <div class="font-display text-2xl font-bold text-white">{{ number_format($author->followers_count) }}</div>
                        <div class="mt-1 text-[9px] font-bold uppercase tracking-[0.2em] text-zinc-600 rtl:tracking-normal">{{ __('authors.followers') }}</div>
                    </div>

                    <div class="group rounded-2xl border border-white/[0.06] bg-white/[0.02] px-3 py-4 text-center transition hover:border-pink-500/25 hover:bg-pink-500/[0.04]">
                        <svg class="mx-auto mb-2 h-4 w-4 text-pink-400/50 transition group-hover:text-pink-400/80" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <div class="font-display text-2xl font-bold text-white">{{ number_format($author->following_count) }}</div>
                        <div class="mt-1 text-[9px] font-bold uppercase tracking-[0.2em] text-zinc-600 rtl:tracking-normal">{{ __('authors.following') }}</div>
                    </div>
                </div>

                {{-- Bio --}}
                <div class="relative mt-6 overflow-hidden rounded-2xl border border-white/[0.06] bg-white/[0.02] p-5 ps-11">
                    <span class="pointer-events-none absolute start-4 top-2 select-none font-display text-3xl text-pink-500/25" aria-hidden="true">&ldquo;</span>

                    @if ($author->bio)
                        <p class="text-sm leading-7 text-zinc-400">{{ $author->bio }}</p>
                    @else
                        <p class="text-sm italic text-zinc-600">{{ __('authors.no_bio') }}</p>
                    @endif
                </div>

                {{-- Articles CTA --}}
                <a href="{{ route('authors.articles', $author) }}"
                   class="group mt-6 flex items-center justify-between gap-4 rounded-2xl border border-white/[0.07] bg-gradient-to-r from-pink-500/[0.06] via-transparent to-violet-500/[0.06] p-5 transition hover:border-pink-500/25">
                    <div class="min-w-0">
                        <p class="truncate font-display text-lg font-bold text-white">
                            {{ __('authors.articles_by', ['name' => $author->firstname . ' ' . $author->lastname]) }}
                        </p>
                        <p class="mt-0.5 text-xs text-zinc-600">
                            {{ __('authors.articles') }}
                            <span class="text-zinc-700">·</span>
                            {{ number_format($author->articles_count) }}
                        </p>
                    </div>

                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full border border-white/10 bg-white/[0.03] text-pink-300 transition group-hover:translate-x-1 group-hover:border-pink-500/30 rtl:group-hover:-translate-x-1">
                        <svg class="h-4 w-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5-5 5M6 12h12"/>
                        </svg>
                    </span>
                </a>
            </div>
        </section>
    </div>
@endsection
