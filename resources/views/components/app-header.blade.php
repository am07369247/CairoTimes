@php
    $user = auth()->user();
    $isVerified = $user?->hasVerifiedEmail();
    $isAdmin = $user?->role === 'admin';
    $unreadCount = $user ? $user->unreadNotifications()->count() : 0;
    $locales = config('app.available_locales', ['en' => 'English']);
    $currentLocale = app()->getLocale();

    $navLink = 'rounded-lg px-3 py-2 text-sm font-medium transition';
    $navActive = 'bg-white/[0.06] text-white';
    $navIdle = 'text-zinc-500 hover:bg-white/[0.04] hover:text-white';

    $navItems = [
        ['route' => 'home', 'label' => __('articles.nav_home'), 'active' => request()->routeIs('home')],
        ['route' => 'articles.index', 'label' => __('articles.title'), 'active' => request()->routeIs('articles.*')],
        ['route' => 'authors.index', 'label' => __('authors.title'), 'active' => request()->routeIs('authors.*')],
    ];

    if ($user) {
        $navItems[] = ['route' => 'feed.foryou', 'label' => __('feed.for_you'), 'active' => request()->routeIs('feed.*')];
        $navItems[] = ['route' => 'bookmark-groups.index', 'label' => __('bookmarks.title'), 'active' => request()->routeIs('bookmark-groups.*')];
    }

    $initials = $user
        ? mb_substr($user->firstname, 0, 1) . mb_substr($user->lastname, 0, 1)
        : null;
@endphp

<header class="sticky top-0 z-50 border-b border-white/[0.06] bg-[#08080c]/85 backdrop-blur-2xl">
    <div class="mx-auto flex h-[72px] max-w-7xl items-center gap-3 px-4 sm:px-6 lg:px-8">

        {{-- Brand --}}
        <a href="{{ route('home') }}" class="group flex shrink-0 items-center gap-3">
            <img src="{{ asset('logo.png') }}" alt="CairoTimes"
                 class="h-10 w-10 rounded-full shadow-lg shadow-red-950/40 ring-1 ring-white/10 transition group-hover:brightness-110 group-hover:ring-red-400/40">
            <span class="font-display text-sm font-bold tracking-[0.2em] text-white">
                CAIRO<span class="text-pink-400">TIMES</span>
            </span>
        </a>

        {{-- Primary navigation --}}
        <nav class="hidden flex-1 items-center justify-center gap-1 lg:flex" aria-label="{{ __('articles.nav_menu') }}">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   @class([$navLink, $navActive => $item['active'], $navIdle => ! $item['active']])>
                    {{ $item['label'] }}
                </a>
            @endforeach

            @if ($isAdmin)
                <a href="{{ route('admin.dashboard') }}"
                   @class([$navLink, $navActive => request()->routeIs('admin.*'), $navIdle => ! request()->routeIs('admin.*')])>
                    {{ __('admin.dashboard_link') }}
                </a>
            @endif
        </nav>

        {{-- Actions --}}
        <div class="ms-auto flex items-center gap-2 lg:ms-0">
            <div class="hidden items-center rounded-full border border-white/[0.07] bg-white/[0.02] p-0.5 sm:flex"
                 role="group"
                 aria-label="{{ __('articles.language') }}">
                @foreach ($locales as $code => $name)
                    <a href="{{ request()->fullUrlWithQuery(['lang' => $code]) }}"
                       hreflang="{{ $code }}"
                       title="{{ $name }}"
                       @if ($currentLocale === $code) aria-current="true" @endif
                       @class([
                           'rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em] transition',
                           'bg-gradient-to-r from-pink-500 to-violet-500 text-white shadow-md shadow-pink-500/25' => $currentLocale === $code,
                           'text-zinc-500 hover:text-white' => $currentLocale !== $code,
                       ])>
                        {{ $code }}
                    </a>
                @endforeach
            </div>

            @auth
                @if ($isVerified)
                    <a href="{{ route('articles.create') }}" class="btn-primary hidden sm:inline-flex">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        {{ __('articles.write') }}
                    </a>
                @endif

                <a href="{{ route('notifications.index') }}"
                   class="group relative grid h-9 w-9 place-items-center rounded-full text-zinc-500 transition duration-200 hover:bg-white/[0.06] hover:text-white"
                   aria-label="{{ __('notifications.title') }}">
                    <svg class="h-[18px] w-[18px] transition duration-300 group-hover:-rotate-12 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>

                    @if ($unreadCount > 0)
                        <span class="absolute end-1 top-1 grid h-3.5 min-w-3.5 place-items-center rounded-full bg-pink-500 px-0.5 text-[8px] font-bold leading-none text-white shadow-[0_0_8px_rgba(236,72,153,.9)] ring-2 ring-[#08080c]">
                            {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('profile.show') }}"
                   class="grid h-10 w-10 place-items-center overflow-hidden rounded-xl border border-white/10 bg-gradient-to-br from-pink-500/25 to-violet-500/25 text-xs font-bold text-pink-100 ring-1 ring-white/5 transition hover:border-pink-400/40"
                   aria-label="{{ __('auth.profile_title') }}">
                    @if ($user->avatar)
                        <img src="{{ Storage::url($user->avatar) }}" alt="{{ $user->firstname }}" class="h-full w-full object-cover">
                    @else
                        {{ $initials }}
                    @endif
                </a>
            @else
                <a href="{{ route('login') }}" class="hidden rounded-lg px-3 py-2 text-sm font-medium text-zinc-400 transition hover:text-white sm:inline-flex">
                    {{ __('auth.submit_login') }}
                </a>
                <a href="{{ route('register') }}" class="btn-primary">
                    {{ __('auth.submit_register') }}
                </a>
            @endauth

            <button id="mobile-menu-button" type="button"
                    class="grid h-10 w-10 place-items-center rounded-xl border border-white/[0.07] bg-white/[0.03] text-zinc-300 transition hover:border-white/15 hover:text-white lg:hidden"
                    aria-label="{{ __('articles.nav_menu') }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div id="mobile-menu" class="hidden max-h-[calc(100vh-72px)] overflow-y-auto border-t border-white/[0.06] bg-[#08080c]/95 px-4 py-4 backdrop-blur-2xl lg:hidden">
        <nav class="mx-auto flex max-w-7xl flex-col gap-1 text-sm">
            <a href="{{ route('home') }}" class="rounded-xl px-3 py-2.5 text-zinc-300 transition hover:bg-white/[0.04] hover:text-white">{{ __('articles.nav_home') }}</a>
            <a href="{{ route('articles.index') }}" class="rounded-xl px-3 py-2.5 text-zinc-300 transition hover:bg-white/[0.04] hover:text-white">{{ __('articles.title') }}</a>
            <a href="{{ route('authors.index') }}" class="rounded-xl px-3 py-2.5 text-zinc-300 transition hover:bg-white/[0.04] hover:text-white">{{ __('authors.title') }}</a>

            @auth
                <a href="{{ route('feed.foryou') }}" class="rounded-xl px-3 py-2.5 text-zinc-300 transition hover:bg-white/[0.04] hover:text-white">{{ __('feed.for_you') }}</a>
                <a href="{{ route('feed.following') }}" class="rounded-xl px-3 py-2.5 text-zinc-300 transition hover:bg-white/[0.04] hover:text-white">{{ __('feed.following') }}</a>
                <a href="{{ route('bookmark-groups.index') }}" class="rounded-xl px-3 py-2.5 text-zinc-300 transition hover:bg-white/[0.04] hover:text-white">{{ __('bookmarks.title') }}</a>
                <a href="{{ route('notifications.index') }}" class="rounded-xl px-3 py-2.5 text-zinc-300 transition hover:bg-white/[0.04] hover:text-white">{{ __('notifications.title') }}</a>
                <a href="{{ route('profile.show') }}" class="rounded-xl px-3 py-2.5 text-zinc-300 transition hover:bg-white/[0.04] hover:text-white">{{ __('auth.profile_title') }}</a>

                @if ($isAdmin)
                    <a href="{{ route('admin.dashboard') }}" class="rounded-xl px-3 py-2.5 text-zinc-300 transition hover:bg-white/[0.04] hover:text-white">{{ __('admin.dashboard_link') }}</a>
                @endif

                @if ($isVerified)
                    <a href="{{ route('articles.create') }}" class="mt-2 rounded-xl bg-gradient-to-r from-pink-500 to-violet-500 px-3 py-2.5 text-center font-semibold text-white">{{ __('articles.write') }}</a>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="mt-1">
                    @csrf
                    <button type="submit" class="w-full rounded-xl border border-white/[0.07] px-3 py-2.5 text-start font-medium text-zinc-500 transition hover:border-rose-400/25 hover:text-rose-300">
                        {{ __('auth.logout') }}
                    </button>
                </form>
            @else
                <div class="mt-2 grid grid-cols-2 gap-2 border-t border-white/[0.06] pt-3">
                    <a href="{{ route('login') }}" class="rounded-lg border border-white/10 px-3 py-2.5 text-center font-semibold text-zinc-300">{{ __('auth.submit_login') }}</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-gradient-to-r from-pink-500 to-violet-500 px-3 py-2.5 text-center font-semibold text-white">{{ __('auth.submit_register') }}</a>
                </div>
            @endauth

            <div class="mt-2 border-t border-white/[0.06] pt-3" aria-label="{{ __('articles.language') }}">
                <p class="mb-1.5 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-zinc-600">
                    {{ __('articles.language') }}
                </p>

                <div class="grid grid-cols-2 gap-1.5">
                    @foreach ($locales as $code => $name)
                        <a href="{{ request()->fullUrlWithQuery(['lang' => $code]) }}"
                           hreflang="{{ $code }}"
                           title="{{ $name }}"
                           @if ($currentLocale === $code) aria-current="true" @endif
                           @class([
                               'rounded-xl border px-3 py-2 text-center text-xs font-semibold transition',
                               'border-pink-500/30 bg-pink-500/10 text-pink-200' => $currentLocale === $code,
                               'border-white/[0.07] text-zinc-400 hover:border-white/15 hover:text-white' => $currentLocale !== $code,
                           ])>
                            {{ $name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </nav>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const mobileBtn = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileBtn?.addEventListener('click', () => mobileMenu?.classList.toggle('hidden'));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') mobileMenu?.classList.add('hidden');
        });
    });
</script>
