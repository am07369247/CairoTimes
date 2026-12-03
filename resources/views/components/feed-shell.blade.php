@props([
    'active' => 'foryou',
    'topUsers' => [],
    'topArticles' => [],
])

@php
    $user = auth()->user();

    $initials = fn ($person) => mb_substr($person->firstname ?? '', 0, 1)
        . mb_substr($person->lastname ?? '', 0, 1);

    $topUsers = collect($topUsers);
    $topArticles = collect($topArticles);

    $navBase = 'flex items-center gap-3 rounded-xl border px-3 py-2.5 text-sm font-semibold transition';
    $navActive = 'border-amber-400/20 bg-gradient-to-r from-red-800/70 to-red-900/30 text-amber-100 shadow-inner shadow-black/20';
    $navIdle = 'border-transparent text-amber-100/55 hover:bg-white/[0.04] hover:text-amber-100';
@endphp

<div class="flex w-full max-w-7xl items-start justify-center gap-5 self-start">

    {{-- ═══ LEFT RAIL ═══ --}}
    <aside class="hidden w-[220px] shrink-0 lg:block">
        <div class="sticky top-6 space-y-4">

            <a href="{{ route('home') }}" class="flex items-center gap-3 px-2 py-2">
                <span class="grid h-11 w-11 place-items-center rounded-2xl border border-amber-400/30 bg-gradient-to-br from-red-700 to-red-950 text-xl text-amber-300 shadow-lg shadow-black/40">
                    ☥
                </span>
                <span class="font-display text-sm font-bold tracking-widest text-amber-400">
                    CAIRO<span class="text-orange-200">TIMES</span>
                </span>
            </a>

            <nav class="space-y-1">
                <a href="{{ route('feed.foryou') }}"
                   @class([$navBase, $navActive => $active === 'foryou', $navIdle => $active !== 'foryou'])>
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/>
                    </svg>
                    <span>{{ __('feed.for_you') }}</span>
                </a>

                <a href="{{ route('feed.following') }}"
                   @class([$navBase, $navActive => $active === 'following', $navIdle => $active !== 'following'])>
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>{{ __('feed.following') }}</span>
                </a>

                <a href="{{ route('articles.index') }}"
                   @class([$navBase, $navActive => request()->routeIs('articles.*'), $navIdle => ! request()->routeIs('articles.*')])>
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                    <span>{{ __('articles.title') }}</span>
                </a>

                <a href="{{ route('bookmark-groups.index') }}"
                   @class([$navBase, $navActive => request()->routeIs('bookmark-groups.*'), $navIdle => ! request()->routeIs('bookmark-groups.*')])>
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                    <span>{{ __('bookmarks.title') }}</span>
                </a>

                <a href="{{ route('profile.show') }}"
                   @class([$navBase, $navActive => request()->routeIs('profile.*'), $navIdle => ! request()->routeIs('profile.*')])>
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span>{{ __('auth.profile_title') }}</span>
                </a>
            </nav>

            @if ($user && $user->hasVerifiedEmail())
                <a href="{{ route('articles.create') }}"
                   class="flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-amber-500 to-amber-400 px-4 py-3 text-sm font-bold text-red-950 shadow-lg shadow-amber-950/30 transition hover:from-amber-400 hover:to-amber-300">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    {{ __('articles.write') }}
                </a>
            @endif

            @if ($user)
                <a href="{{ route('profile.show') }}"
                   class="flex items-center gap-3 rounded-2xl border border-amber-400/10 bg-black/20 p-3 transition hover:border-amber-400/25 hover:bg-black/30">
                    <span class="grid h-10 w-10 shrink-0 place-items-center overflow-hidden rounded-full border border-amber-400/30 bg-gradient-to-br from-red-800 to-red-950 text-[11px] font-bold text-amber-300">
                        @if ($user->avatar)
                            <img src="{{ Storage::url($user->avatar) }}" alt="{{ $user->firstname }}" class="h-full w-full object-cover">
                        @else
                            {{ $initials($user) }}
                        @endif
                    </span>

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-amber-100">
                            {{ $user->firstname }} {{ $user->lastname }}
                        </p>
                        <p class="truncate text-xs text-amber-100/40">{{ '@'.$user->username }}</p>
                    </div>

                    <svg class="h-4 w-4 text-amber-100/25" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M6 10a2 2 0 110 4 2 2 0 010-4zm6 0a2 2 0 110 4 2 2 0 010-4zm6 0a2 2 0 110 4 2 2 0 010-4z"/>
                    </svg>
                </a>
            @endif
        </div>
    </aside>

    {{-- ═══ CENTER COLUMN ═══ --}}
    <main class="w-full min-w-0 max-w-2xl flex-1">

        {{-- Mobile top bar --}}
        <div class="mb-3 flex items-center justify-between rounded-2xl border border-amber-400/15 bg-black/30 px-4 py-3 backdrop-blur lg:hidden">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="grid h-8 w-8 place-items-center rounded-xl border border-amber-400/30 bg-gradient-to-br from-red-700 to-red-950 text-sm text-amber-300">☥</span>
                <span class="font-display text-xs font-bold tracking-widest text-amber-400">
                    CAIRO<span class="text-orange-200">TIMES</span>
                </span>
            </a>

            <div class="flex items-center gap-2">
                @if ($user && $user->hasVerifiedEmail())
                    <a href="{{ route('articles.create') }}"
                       class="grid h-9 w-9 place-items-center rounded-full border border-amber-400/25 bg-amber-400/10 text-amber-300 transition hover:border-amber-400/50"
                       aria-label="{{ __('articles.write') }}">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </a>
                @endif

                @if ($user)
                    <a href="{{ route('profile.show') }}"
                       class="grid h-9 w-9 place-items-center overflow-hidden rounded-full border border-amber-400/30 bg-red-900/70 text-[10px] font-bold text-amber-300"
                       aria-label="{{ __('auth.profile_title') }}">
                        @if ($user->avatar)
                            <img src="{{ Storage::url($user->avatar) }}" alt="" class="h-full w-full object-cover">
                        @else
                            {{ $initials($user) }}
                        @endif
                    </a>
                @endif
            </div>
        </div>

        {{-- Mobile quick nav --}}
        <div class="mb-3 grid grid-cols-3 gap-2 lg:hidden">
            <a href="{{ route('articles.index') }}"
               class="rounded-xl border border-amber-400/15 bg-black/25 px-3 py-2 text-center text-[11px] font-semibold text-amber-100/60 transition hover:border-amber-400/30 hover:text-amber-100">
                {{ __('articles.title') }}
            </a>
            <a href="{{ route('bookmark-groups.index') }}"
               class="rounded-xl border border-amber-400/15 bg-black/25 px-3 py-2 text-center text-[11px] font-semibold text-amber-100/60 transition hover:border-amber-400/30 hover:text-amber-100">
                {{ __('bookmarks.title') }}
            </a>
            <a href="{{ route('profile.show') }}"
               class="rounded-xl border border-amber-400/15 bg-black/25 px-3 py-2 text-center text-[11px] font-semibold text-amber-100/60 transition hover:border-amber-400/30 hover:text-amber-100">
                {{ __('auth.profile_title') }}
            </a>
        </div>

        {{-- Sticky tabs --}}
        <nav class="sticky top-0 z-30 mb-4 grid grid-cols-2 overflow-hidden rounded-2xl border border-amber-400/15 bg-[#160706]/95 p-1 backdrop-blur-xl">
            <a href="{{ route('feed.foryou') }}"
               @class([
                   'relative flex items-center justify-center rounded-xl px-4 py-3 text-sm font-bold transition',
                   'bg-amber-400/10 text-amber-100' => $active === 'foryou',
                   'text-amber-100/45 hover:bg-white/[0.04] hover:text-amber-100' => $active !== 'foryou',
               ])>
                {{ __('feed.for_you') }}
                @if ($active === 'foryou')
                    <span class="absolute inset-x-6 bottom-0 h-0.5 rounded-full bg-gradient-to-r from-transparent via-amber-400 to-transparent"></span>
                @endif
            </a>

            <a href="{{ route('feed.following') }}"
               @class([
                   'relative flex items-center justify-center rounded-xl px-4 py-3 text-sm font-bold transition',
                   'bg-amber-400/10 text-amber-100' => $active === 'following',
                   'text-amber-100/45 hover:bg-white/[0.04] hover:text-amber-100' => $active !== 'following',
               ])>
                {{ __('feed.following') }}
                @if ($active === 'following')
                    <span class="absolute inset-x-6 bottom-0 h-0.5 rounded-full bg-gradient-to-r from-transparent via-amber-400 to-transparent"></span>
                @endif
            </a>
        </nav>

        {{-- Composer prompt --}}
        @if ($user && $user->hasVerifiedEmail())
            <a href="{{ route('articles.create') }}"
               class="group mb-4 flex items-center gap-3 rounded-2xl border border-amber-400/15 bg-black/25 p-4 backdrop-blur transition hover:border-amber-400/30 hover:bg-black/35">
                <span class="grid h-10 w-10 shrink-0 place-items-center overflow-hidden rounded-full border border-amber-400/30 bg-gradient-to-br from-red-800 to-red-950 text-[11px] font-bold text-amber-300">
                    @if ($user->avatar)
                        <img src="{{ Storage::url($user->avatar) }}" alt="" class="h-full w-full object-cover">
                    @else
                        {{ $initials($user) }}
                    @endif
                </span>

                <div class="min-w-0 flex-1">
                    <p class="text-sm text-amber-100/40">{{ __('feed.whats_happening') }}</p>
                    <p class="mt-0.5 text-[10px] font-semibold uppercase tracking-[0.18em] text-amber-300/35">
                        {{ __('articles.tagline') }}
                    </p>
                </div>

                <span class="shrink-0 rounded-full bg-gradient-to-r from-amber-500 to-amber-400 px-4 py-2 text-xs font-bold text-red-950 shadow-md shadow-amber-950/30 transition group-hover:from-amber-400 group-hover:to-amber-300">
                    {{ __('articles.write') }}
                </span>
            </a>
        @endif

        {{ $slot }}
    </main>

    {{-- ═══ RIGHT RAIL ═══ --}}
    <aside class="hidden w-[320px] shrink-0 lg:block">
        <div class="sticky top-6 space-y-4">

            @if ($topUsers->isNotEmpty())
                <section class="overflow-hidden rounded-2xl border border-amber-400/15 bg-black/30 backdrop-blur">
                    <div class="flex items-center justify-between border-b border-amber-400/10 px-4 py-3">
                        <h2 class="font-display text-sm font-bold text-amber-100">{{ __('feed.who_to_follow') }}</h2>
                        <span class="text-[10px] font-bold uppercase tracking-[0.18em] text-amber-300/40">
                            {{ __('feed.suggested_for_you') }}
                        </span>
                    </div>

                    <div class="divide-y divide-amber-400/10">
                        @foreach ($topUsers as $author)
                            <div class="flex items-center gap-3 px-4 py-3 transition hover:bg-white/[0.03]">
                                <span class="grid h-10 w-10 shrink-0 place-items-center overflow-hidden rounded-full border border-amber-400/25 bg-gradient-to-br from-red-800 to-red-950 text-[11px] font-bold text-amber-300">
                                    @if ($author->avatar)
                                        <img src="{{ Storage::url($author->avatar) }}" alt="{{ $author->firstname }}" class="h-full w-full object-cover">
                                    @else
                                        {{ $initials($author) }}
                                    @endif
                                </span>

                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-amber-100">
                                        {{ $author->firstname }} {{ $author->lastname }}
                                    </p>
                                    <p class="flex flex-wrap items-center gap-x-1.5 text-xs text-amber-100/40">
                                        <span dir="ltr" class="min-w-0 truncate font-medium text-amber-100/55">
                                            {{ '@'.$author->username }}
                                        </span>

                                        <span aria-hidden="true" class="text-amber-400/30">·</span>

                                        <span class="whitespace-nowrap">
                                            {{ $author->followers_count }} {{ __('feed.followers') }}
                                        </span>
                                    </p>
                                </div>

                                <x-follow-button :user="$author" />
                            </div>
                        @endforeach
                    </div>

                    <a href="{{ route('articles.index') }}"
                       class="block border-t border-amber-400/10 px-4 py-3 text-xs font-bold text-amber-300/80 transition hover:bg-white/[0.03] hover:text-amber-200">
                        {{ __('feed.explore_stories') }} →
                    </a>
                </section>
            @endif

            @if ($topArticles->isNotEmpty())
                <section class="overflow-hidden rounded-2xl border border-amber-400/15 bg-black/30 backdrop-blur">
                    <div class="border-b border-amber-400/10 px-4 py-3">
                        <h2 class="font-display text-sm font-bold text-amber-100">{{ __('feed.top_articles') }}</h2>
                    </div>

                    <div class="divide-y divide-amber-400/10">
                        @foreach ($topArticles as $article)
                            <a href="{{ route('articles.show', $article) }}"
                               class="group block px-4 py-3 transition hover:bg-white/[0.03]">
                                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-amber-300/40">
                                    {{ $loop->iteration }}
                                    @if ($article->category)
                                        <span class="text-amber-400/25">·</span> {{ $article->category->name }}
                                    @endif
                                </p>

                                <p class="mt-1 line-clamp-2 text-sm font-semibold leading-5 text-amber-100 transition group-hover:text-amber-200">
                                    {{ $article->title }}
                                </p>

                                <p class="mt-1 text-[11px] text-amber-100/35">
                                    {{ $article->author->firstname }} {{ $article->author->lastname }}
                                    · {{ $article->reactions_count }} {{ __('feed.reactions') }}
                                </p>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

            <div class="px-2 text-[10px] leading-5 text-amber-100/25">
                <p>&copy; {{ date('Y') }} CairoTimes</p>
                <p>{{ __('articles.footer_made') }}</p>
            </div>
        </div>
    </aside>
</div>
