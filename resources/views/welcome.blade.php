@extends('layouts.blog')

@section('title', config('app.name', 'CairoTimes'))
@section('meta_description', __('auth.welcome_guest_subtitle'))

@section('content')
    @php
        $isAuth = auth()->check();
        $user = auth()->user();
        $isVerified = $user?->hasVerifiedEmail();

        $writeHref = ! $isAuth
            ? route('register')
            : ($isVerified ? route('articles.create') : route('verification.notice'));

        $prevSlideLabel = app()->getLocale() === 'ar' ? 'الشريحة السابقة' : 'Previous slide';
        $nextSlideLabel = app()->getLocale() === 'ar' ? 'الشريحة التالية' : 'Next slide';

        $slides = [
            [
                'key' => 'read',
                'eyebrow' => __('articles.latest'),
                'title' => __('articles.title'),
                'text' => __('articles.subtitle'),
                'href' => route('articles.index'),
                'cta' => __('feed.explore_stories'),
                'tone' => 'from-pink-500/25 to-rose-500/5',
                'color' => 'text-pink-300',
                'ring' => 'border-pink-400/20',
            ],
            [
                'key' => 'write',
                'eyebrow' => __('articles.start_writing'),
                'title' => __('articles.write'),
                'text' => __('articles.create_subtitle'),
                'href' => $writeHref,
                'cta' => ! $isAuth
                    ? __('auth.submit_register')
                    : ($isVerified ? __('articles.start_writing') : __('auth.verify_email_button')),
                'tone' => 'from-fuchsia-500/25 to-violet-500/5',
                'color' => 'text-fuchsia-300',
                'ring' => 'border-fuchsia-400/20',
            ],
            [
                'key' => 'follow',
                'eyebrow' => __('authors.top_author'),
                'title' => __('authors.title'),
                'text' => __('authors.subtitle'),
                'href' => route('authors.index'),
                'cta' => __('feed.see_more'),
                'tone' => 'from-violet-500/25 to-indigo-500/5',
                'color' => 'text-violet-300',
                'ring' => 'border-violet-400/20',
            ],
            [
                'key' => 'feed',
                'eyebrow' => __('feed.discover'),
                'title' => __('feed.for_you'),
                'text' => __('feed.explore_stories'),
                'href' => $isAuth ? route('feed.foryou') : route('login'),
                'cta' => $isAuth ? __('feed.for_you') : __('auth.submit_login'),
                'tone' => 'from-sky-500/25 to-pink-500/5',
                'color' => 'text-sky-300',
                'ring' => 'border-sky-400/20',
            ],
        ];
    @endphp

    <div class="mx-auto w-full max-w-6xl px-4 py-10 sm:px-6 sm:py-16 lg:px-8">

        {{-- Hero --}}
        <section class="fade-up text-center">
            <div class="flex items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.22em] text-zinc-600">
                <span>{{ now()->locale(app()->getLocale())->translatedFormat('l, F j, Y') }}</span>
                <span class="h-1 w-1 rounded-full bg-pink-500/80"></span>
                <span>{{ __('auth.welcome_tagline') }}</span>
            </div>

            <h1 class="mx-auto mt-6 max-w-4xl font-display text-4xl font-bold leading-[1.04] tracking-tight sm:text-6xl lg:text-7xl">
                <span class="gradient-text">
                    @if ($isAuth)
                        {{ __('auth.welcome_user_title', ['name' => $user->firstname]) }}
                    @else
                        {{ __('auth.welcome_guest_title') }}
                    @endif
                </span>
            </h1>

            <p class="mx-auto mt-5 max-w-2xl text-base leading-8 text-zinc-400 sm:text-lg">
                @if ($isAuth)
                    {{ __('auth.welcome_user_subtitle') }}
                @else
                    {{ __('auth.welcome_guest_subtitle') }}
                @endif
            </p>

            <div class="mt-8 flex justify-center">
                @if ($isAuth)
                    <a href="{{ route('feed.foryou') }}" class="btn-primary w-full px-6 py-3 sm:w-auto">
                        {{ __('feed.for_you') }}
                        <svg class="h-4 w-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>
                @else
                    <a href="{{ route('articles.index') }}" class="btn-primary w-full px-6 py-3 sm:w-auto">
                        {{ __('feed.explore_stories') }}
                        <svg class="h-4 w-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>
                @endif
            </div>
        </section>

        {{-- Feature tour --}}
        <section class="mt-16 fade-up sm:mt-20" aria-labelledby="tour-title" data-tour>
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="section-label">{{ __('feed.for_you') }}</p>
                    <h2 id="tour-title" class="mt-3 font-display text-2xl font-bold text-white sm:text-3xl">
                        {{ __('feed.discover') }}
                    </h2>
                </div>

                <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-zinc-600" data-tour-count dir="ltr">
                    1 / {{ count($slides) }}
                </span>
            </div>

            <div class="no-scrollbar mx-auto mt-6 flex max-w-xl snap-x snap-mandatory overflow-x-auto scroll-smooth"
                 id="tour-track"
                 data-tour-track tabindex="0" aria-label="{{ __('feed.discover') }}">
                @foreach ($slides as $slide)
                    <div data-tour-slide class="w-full shrink-0 snap-center">
                        <article class="surface group relative flex h-full flex-col overflow-hidden rounded-3xl p-6 sm:p-8">
                            <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>
                            <div class="pointer-events-none absolute -end-12 -top-12 h-40 w-40 rounded-full bg-gradient-to-br {{ $slide['tone'] }} opacity-60 blur-2xl transition duration-500 group-hover:opacity-90"></div>

                            <span class="pointer-events-none absolute end-5 top-1 font-display text-8xl font-bold leading-none text-white/[0.04]">
                                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            <span class="relative grid h-14 w-14 place-items-center rounded-2xl border {{ $slide['ring'] }} bg-gradient-to-br {{ $slide['tone'] }} {{ $slide['color'] }} shadow-lg shadow-black/30">
                                @switch($slide['key'])
                                    @case('read')
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                        </svg>
                                        @break
                                    @case('write')
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        @break
                                    @case('follow')
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        @break
                                    @default
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M5 3v4M3 5h4M6 17v4m-2-2h4M13 3l2.5 6.5L22 12l-6.5 2.5L13 21l-2.5-6.5L4 12l6.5-2.5L13 3z"/>
                                        </svg>
                                @endswitch
                            </span>

                            <p class="relative mt-5 text-[10px] font-bold uppercase tracking-[0.2em] {{ $slide['color'] }}">
                                {{ $slide['eyebrow'] }}
                            </p>
                            <h3 class="relative mt-1.5 font-display text-2xl font-bold text-white">
                                {{ $slide['title'] }}
                            </h3>
                            <p class="relative mt-2 text-sm leading-7 text-zinc-500">
                                {{ $slide['text'] }}
                            </p>

                            {{-- Mini app preview --}}
                            <div class="relative mt-6 rounded-xl border border-white/[0.06] bg-black/20 p-3.5">
                                @switch($slide['key'])
                                    @case('read')
                                        <div class="space-y-3">
                                            @foreach (range(1, 2) as $row)
                                                <div class="flex items-center gap-3">
                                                    <span class="h-10 w-10 shrink-0 rounded-lg bg-gradient-to-br from-pink-500/35 to-violet-500/20"></span>
                                                    <span class="flex-1 space-y-1.5">
                                                        <span class="block h-1.5 w-4/5 rounded-full bg-white/15"></span>
                                                        <span class="block h-1.5 w-3/5 rounded-full bg-white/[0.07]"></span>
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>
                                        @break
                                    @case('write')
                                        <div>
                                            <div class="h-1.5 w-2/3 rounded-full bg-white/15"></div>
                                            <div class="mt-3 space-y-1.5">
                                                <div class="h-1.5 w-full rounded-full bg-white/[0.07]"></div>
                                                <div class="h-1.5 w-11/12 rounded-full bg-white/[0.07]"></div>
                                                <div class="h-1.5 w-4/5 rounded-full bg-white/[0.07]"></div>
                                            </div>
                                            <div class="mt-3.5 flex items-center justify-between">
                                                <span class="h-5 w-14 rounded-md border border-white/10 bg-white/[0.03]"></span>
                                                <span class="h-5 w-16 rounded-md bg-gradient-to-r from-pink-500/60 to-violet-500/60"></span>
                                            </div>
                                        </div>
                                        @break
                                    @case('follow')
                                        <div class="space-y-3">
                                            @foreach (range(1, 2) as $row)
                                                <div class="flex items-center gap-3">
                                                    <span class="h-8 w-8 shrink-0 rounded-full bg-gradient-to-br from-violet-500/40 to-pink-500/20"></span>
                                                    <span class="h-1.5 flex-1 rounded-full bg-white/10"></span>
                                                    <span class="h-5 w-12 rounded-full border border-pink-400/30 bg-pink-500/10"></span>
                                                </div>
                                            @endforeach
                                        </div>
                                        @break
                                    @default
                                        <div>
                                            <div class="flex gap-1 rounded-lg bg-white/[0.03] p-1">
                                                <span class="h-5 flex-1 rounded-md bg-white/[0.10]"></span>
                                                <span class="h-5 flex-1 rounded-md"></span>
                                            </div>
                                            <div class="mt-3 space-y-2.5">
                                                @foreach (range(1, 2) as $row)
                                                    <div class="flex items-center gap-3">
                                                        <span class="h-8 w-8 shrink-0 rounded-md bg-gradient-to-br from-sky-500/35 to-pink-500/20"></span>
                                                        <span class="flex-1 space-y-1.5">
                                                            <span class="block h-1.5 w-3/4 rounded-full bg-white/15"></span>
                                                            <span class="block h-1.5 w-1/2 rounded-full bg-white/[0.07]"></span>
                                                        </span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                @endswitch
                            </div>

                            <a href="{{ $slide['href'] }}"
                               class="relative mt-auto inline-flex items-center gap-1.5 pt-6 text-xs font-bold text-zinc-400 transition group-hover:text-pink-300">
                                {{ $slide['cta'] }}
                                <svg class="h-3.5 w-3.5 transition group-hover:translate-x-0.5 rtl:rotate-180 rtl:group-hover:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </article>
                    </div>
                @endforeach
            </div>

            {{-- Slide controls --}}
            <div class="mt-5 flex items-center justify-center gap-3">
                <button type="button"
                        data-tour-prev
                        disabled
                        aria-controls="tour-track"
                        aria-label="{{ $prevSlideLabel }}"
                        class="grid h-9 w-9 place-items-center rounded-full border border-white/[0.07] bg-white/[0.02] text-zinc-500 transition hover:border-white/15 hover:bg-white/[0.05] hover:text-white disabled:pointer-events-none disabled:opacity-30">
                    <span class="inline-block text-lg leading-none rtl:rotate-180" aria-hidden="true">‹</span>
                </button>

                <div class="flex items-center justify-center gap-2" data-tour-dots>
                    @foreach ($slides as $slide)
                        <button type="button" data-tour-dot
                                class="h-1.5 w-1.5 rounded-full bg-white/15 transition-all duration-300 hover:bg-white/30"
                                aria-controls="tour-track"
                                aria-label="{{ $slide['title'] }}"></button>
                    @endforeach
                </div>

                <button type="button"
                        data-tour-next
                        aria-controls="tour-track"
                        aria-label="{{ $nextSlideLabel }}"
                        class="grid h-9 w-9 place-items-center rounded-full border border-white/[0.07] bg-white/[0.02] text-zinc-500 transition hover:border-white/15 hover:bg-white/[0.05] hover:text-white disabled:pointer-events-none disabled:opacity-30">
                    <span class="inline-block text-lg leading-none rtl:rotate-180" aria-hidden="true">›</span>
                </button>
            </div>

            @auth
                <div class="mt-6 flex flex-wrap items-center justify-center gap-2">
                    <a href="{{ route('feed.following') }}" class="pill">
                        <svg class="h-3.5 w-3.5 text-violet-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        {{ __('feed.following') }}
                    </a>

                    <a href="{{ route('bookmark-groups.index') }}" class="pill">
                        <svg class="h-3.5 w-3.5 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                        </svg>
                        {{ __('bookmarks.title') }}
                    </a>

                    <a href="{{ route('notifications.index') }}" class="pill">
                        <svg class="h-3.5 w-3.5 text-sky-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        {{ __('notifications.title') }}
                    </a>

                    <a href="{{ route('profile.show') }}" class="pill">
                        <svg class="h-3.5 w-3.5 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        {{ __('auth.profile_title') }}
                    </a>
                </div>
            @endauth
        </section>

        {{-- Closing invitation --}}
        @guest
            <section class="mt-16 sm:mt-20">
                <div class="surface relative overflow-hidden rounded-3xl px-6 py-12 text-center fade-up sm:px-12 sm:py-16">
                    <div class="pointer-events-none absolute -top-32 left-1/2 h-64 w-[520px] -translate-x-1/2 rounded-full bg-pink-500/15 blur-3xl"></div>
                    <div class="pointer-events-none absolute -bottom-40 -end-20 h-64 w-64 rounded-full bg-violet-500/10 blur-3xl"></div>

                    <div class="relative">
                        <h2 class="mx-auto max-w-2xl font-display text-3xl font-bold leading-tight text-white sm:text-4xl">
                            {{ __('auth.register_title') }}
                        </h2>

                        <p class="mx-auto mt-3 max-w-xl text-sm leading-7 text-zinc-400 sm:text-base">
                            {{ __('auth.register_subtitle') }}
                        </p>

                        <div class="mt-7 flex justify-center">
                            <a href="{{ route('register') }}" class="btn-primary px-6 py-3">
                                {{ __('auth.submit_register') }}
                                <svg class="h-4 w-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        @endguest

    </div>
@endsection

@push('scripts')
    <style>
        .no-scrollbar { scrollbar-width: none; -ms-overflow-style: none; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const track = document.querySelector('[data-tour-track]');
            if (!track) return;

            const slides = [...track.querySelectorAll('[data-tour-slide]')];
            const dots = [...document.querySelectorAll('[data-tour-dot]')];
            const counter = document.querySelector('[data-tour-count]');
            const prevButton = document.querySelector('[data-tour-prev]');
            const nextButton = document.querySelector('[data-tour-next]');
            let frame = null;
            let activeIndex = 0;

            const setActive = (index) => {
                activeIndex = index;

                dots.forEach((dot, i) => {
                    dot.className = i === index
                        ? 'h-1.5 w-6 rounded-full bg-gradient-to-r from-pink-500 to-violet-500 transition-all duration-300'
                        : 'h-1.5 w-1.5 rounded-full bg-white/15 transition-all duration-300 hover:bg-white/30';
                    dot.setAttribute('aria-current', i === index ? 'true' : 'false');
                });

                if (counter) counter.textContent = `${index + 1} / ${slides.length}`;
                if (prevButton) prevButton.disabled = index === 0;
                if (nextButton) nextButton.disabled = index === slides.length - 1;
            };

            const goTo = (index) => {
                const target = Math.max(0, Math.min(slides.length - 1, index));
                slides[target]?.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
                setActive(target);
            };

            const nearest = () => {
                const trackRect = track.getBoundingClientRect();
                const center = trackRect.left + trackRect.width / 2;

                let best = 0;
                let bestDistance = Infinity;

                slides.forEach((slide, index) => {
                    const rect = slide.getBoundingClientRect();
                    const distance = Math.abs((rect.left + rect.width / 2) - center);

                    if (distance < bestDistance) {
                        bestDistance = distance;
                        best = index;
                    }
                });

                return best;
            };

            const update = () => {
                frame = null;
                setActive(nearest());
            };

            track.addEventListener('scroll', () => {
                if (frame === null) frame = requestAnimationFrame(update);
            }, { passive: true });

            window.addEventListener('resize', update);

            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    goTo(index);
                });
            });

            prevButton?.addEventListener('click', () => goTo(activeIndex - 1));
            nextButton?.addEventListener('click', () => goTo(activeIndex + 1));

            setActive(0);
        });
    </script>
@endpush
