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
           class="group inline-flex items-center gap-2 text-sm font-semibold text-amber-200/60 transition hover:text-amber-100">
            <span class="transition group-hover:-translate-x-1 rtl:group-hover:translate-x-1">{{ __('authors.back_to_authors') }}</span>
        </a>

        <section class="relative mt-6 overflow-hidden rounded-[2rem] border border-amber-400/15 bg-black/30 shadow-2xl shadow-black/50 backdrop-blur fade-up">

            {{-- Cinematic banner --}}
            <div class="relative h-52 overflow-hidden bg-gradient-to-br from-red-700 via-red-900 to-[#120604] sm:h-60">
                <div class="pointer-events-none absolute inset-0 opacity-60"
                     style="background-image: radial-gradient(circle at 18% 22%, rgba(251,191,36,0.28) 0, transparent 24%), radial-gradient(circle at 82% 70%, rgba(239,68,68,0.28) 0, transparent 30%);"></div>

                <span class="pointer-events-none absolute -end-6 -top-16 select-none font-display text-[13rem] leading-none text-amber-300/10 sm:text-[16rem]" aria-hidden="true">☥</span>

                <span class="pointer-events-none absolute -bottom-24 -start-12 h-64 w-64 rounded-full border border-amber-300/10"></span>
                <span class="pointer-events-none absolute -bottom-16 start-24 h-48 w-48 rounded-full border border-amber-300/10"></span>
                <span class="pointer-events-none absolute end-32 top-8 h-3 w-3 rounded-full bg-amber-200/40 blur-[1px]"></span>
                <span class="pointer-events-none absolute end-48 top-20 h-2 w-2 rounded-full bg-orange-100/40 blur-[1px]"></span>

                <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-[#120604] to-transparent"></div>

                <div class="absolute start-6 top-5 end-6 sm:start-8 sm:top-7 sm:end-8">
                    <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-amber-300/70 rtl:tracking-normal">
                        {{ __('authors.title') }}
                    </p>
                    <h1 class="mt-1.5 max-w-xl font-display text-3xl font-bold leading-tight text-white drop-shadow-lg sm:text-4xl">
                        {{ $author->firstname }} {{ $author->lastname }}
                    </h1>
                    @if ($author->username)
                        <p class="mt-1 text-sm font-semibold text-amber-200/80">{{ '@'.$author->username }}</p>
                    @endif
                </div>
            </div>

            <div class="relative px-6 pb-8 sm:px-8">
                <div class="-mt-14 flex flex-col gap-4 sm:-mt-16 sm:flex-row sm:items-end sm:justify-between">
                    <div class="flex items-end gap-4">
                        <div class="relative shrink-0">
                            <span class="absolute -inset-1 rounded-full bg-gradient-to-br from-amber-400/70 via-orange-500/40 to-red-600/20 blur-sm"></span>
                            <div class="relative grid h-28 w-28 place-items-center overflow-hidden rounded-full border-4 border-[#120604] bg-gradient-to-br from-red-600 to-red-950 font-display text-3xl font-bold text-amber-200 shadow-2xl shadow-black/60">
                                @if ($authorAvatar)
                                    <img src="{{ $authorAvatar }}" alt="{{ $author->firstname }} {{ $author->lastname }}" class="h-full w-full object-cover">
                                @else
                                    {{ $initials }}
                                @endif
                            </div>
                        </div>

                        <div class="hidden pb-1 sm:block">
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-400/15 bg-black/25 px-3 py-1.5 text-[10px] font-semibold text-amber-100/50">
                                <svg class="h-3.5 w-3.5 text-amber-400/60" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ __('authors.member_since') }} {{ $author->created_at?->locale(app()->getLocale())->translatedFormat('F Y') }}
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5 sm:pb-2">
                        <x-follow-button :user="$author" />
                        <a href="{{ route('authors.articles', $author) }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-red-700 to-red-600 px-4 py-2.5 text-sm font-bold text-white shadow-md shadow-red-950/40 transition hover:from-red-600 hover:to-red-500 hover:shadow-red-900/50">
                            {{ __('authors.view_articles') }}
                            <svg class="h-4 w-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5-5 5M6 12h12"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <p class="mt-4 inline-flex items-center gap-1.5 text-[10px] font-semibold text-amber-100/40 sm:hidden">
                    <svg class="h-3.5 w-3.5 text-amber-400/60" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ __('authors.member_since') }} {{ $author->created_at?->locale(app()->getLocale())->translatedFormat('F Y') }}
                </p>

                {{-- Stats --}}
                <div class="mt-7 grid grid-cols-3 gap-2.5">
                    <div class="group rounded-2xl border border-amber-400/10 bg-amber-400/[0.04] px-3 py-4 text-center transition hover:border-amber-400/25 hover:bg-amber-400/[0.07]">
                        <svg class="mx-auto mb-2 h-4 w-4 text-amber-400/45 transition group-hover:text-amber-400/70" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                        <div class="font-display text-2xl font-bold text-amber-50">{{ number_format($author->articles_count) }}</div>
                        <div class="mt-1 text-[9px] font-bold uppercase tracking-[0.2em] text-amber-100/35 rtl:tracking-normal">{{ __('authors.articles') }}</div>
                    </div>

                    <div class="group rounded-2xl border border-amber-400/10 bg-amber-400/[0.04] px-3 py-4 text-center transition hover:border-amber-400/25 hover:bg-amber-400/[0.07]">
                        <svg class="mx-auto mb-2 h-4 w-4 text-amber-400/45 transition group-hover:text-amber-400/70" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <div class="font-display text-2xl font-bold text-amber-50">{{ number_format($author->followers_count) }}</div>
                        <div class="mt-1 text-[9px] font-bold uppercase tracking-[0.2em] text-amber-100/35 rtl:tracking-normal">{{ __('authors.followers') }}</div>
                    </div>

                    <div class="group rounded-2xl border border-amber-400/10 bg-amber-400/[0.04] px-3 py-4 text-center transition hover:border-amber-400/25 hover:bg-amber-400/[0.07]">
                        <svg class="mx-auto mb-2 h-4 w-4 text-amber-400/45 transition group-hover:text-amber-400/70" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <div class="font-display text-2xl font-bold text-amber-50">{{ number_format($author->following_count) }}</div>
                        <div class="mt-1 text-[9px] font-bold uppercase tracking-[0.2em] text-amber-100/35 rtl:tracking-normal">{{ __('authors.following') }}</div>
                    </div>
                </div>

                {{-- Bio --}}
                <div class="relative mt-6 overflow-hidden rounded-2xl border border-amber-400/10 bg-black/20 p-5 ps-11">
                    <span class="pointer-events-none absolute start-4 top-2 select-none font-display text-3xl text-amber-400/25" aria-hidden="true">&ldquo;</span>

                    @if ($author->bio)
                        <p class="text-sm leading-7 text-amber-100/65">{{ $author->bio }}</p>
                    @else
                        <p class="text-sm italic text-amber-100/30">{{ __('authors.no_bio') }}</p>
                    @endif
                </div>

                {{-- Articles CTA --}}
                <a href="{{ route('authors.articles', $author) }}"
                   class="group mt-6 flex items-center justify-between gap-4 rounded-2xl border border-amber-400/15 bg-gradient-to-r from-red-950/50 via-black/25 to-black/20 p-5 transition hover:border-amber-400/30 hover:from-red-900/50 hover:to-black/30">
                    <div class="min-w-0">
                        <p class="truncate font-display text-lg font-bold text-amber-100">
                            {{ __('authors.articles_by', ['name' => $author->firstname . ' ' . $author->lastname]) }}
                        </p>
                        <p class="mt-0.5 text-xs text-amber-100/40">
                            {{ __('authors.articles') }}
                            <span class="text-amber-400/30">·</span>
                            {{ number_format($author->articles_count) }}
                        </p>
                    </div>

                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full border border-amber-400/25 bg-amber-400/10 text-amber-300 transition group-hover:translate-x-1 group-hover:border-amber-400/40 rtl:group-hover:-translate-x-1">
                        <svg class="h-4 w-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5-5 5M6 12h12"/>
                        </svg>
                    </span>
                </a>
            </div>
        </section>
    </div>
@endsection
