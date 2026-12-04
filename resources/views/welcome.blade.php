@extends('layouts.guest')

@section('title', config('app.name', 'CairoTimes'))

@section('content')

<div class="w-full max-w-4xl mx-auto text-center fade-up">

    {{-- Brand Icon --}}
    <div class="mx-auto mb-8 w-24 h-24 rounded-2xl
                bg-gradient-to-br from-red-600 to-red-950
                border border-amber-400/30
                flex items-center justify-center
                shadow-xl shadow-red-950/50
                hover:scale-105 transition duration-300">

        <span class="text-5xl text-amber-300">☥</span>

    </div>

    {{-- Brand Name --}}
    <div class="mb-8">
        <h2 class="font-display text-2xl md:text-3xl
                   font-bold tracking-widest text-amber-400">
            CAIRO<span class="text-orange-200">TIMES</span>
        </h2>

        <p class="{{ app()->getLocale() === 'ar' ? 'text-xl' : 'text-xs' }} text-amber-100/40 tracking-[0.4em] mt-2 uppercase">
            {{ __('auth.welcome_tagline') }}
        </p>
    </div>

    {{-- Authentication --}}
    @auth

        {{-- Welcome --}}
        <h1 class="font-display text-4xl md:text-6xl font-bold text-amber-100 mb-6">
            {{ __('auth.welcome_user_title', ['name' => auth()->user()->firstname]) }}
        </h1>

        {{-- Welcome Subtitle --}}
        <p class="text-orange-100/70 text-lg md:text-xl
                  leading-relaxed mb-10">
            {{ __('auth.welcome_user_subtitle') }}
        </p>

        {{-- Primary Navigation & Admin Dashboard --}}
        <div class="mb-5 flex flex-wrap items-center justify-center gap-4">
            {{-- Feed --}}
            <a href="{{ route('feed.foryou') }}"
            class="group inline-flex items-center gap-3 px-7 py-4 rounded-xl
                    bg-gradient-to-r from-amber-400 to-yellow-500
                    text-zinc-950 font-bold
                    shadow-lg shadow-amber-500/20
                    hover:shadow-amber-400/40 hover:-translate-y-1
                    transition duration-300">

                <svg class="w-5 h-5 group-hover:rotate-12 transition duration-300"
                    fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>

                {{ __('feed.for_you') }}

                <span class="text-lg group-hover:translate-x-1 transition duration-300">→</span>
            </a>

            <a href="{{ route('articles.index') }}"
               class="group inline-flex items-center gap-3 px-7 py-4 rounded-xl
                      bg-gradient-to-r from-amber-400 to-yellow-500
                      text-zinc-950 font-bold
                      shadow-lg shadow-amber-500/20
                      hover:shadow-amber-400/40 hover:-translate-y-1
                      transition duration-300">

                <svg class="w-5 h-5 group-hover:rotate-12 transition duration-300"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2"
                          d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                </svg>

                {{ __('articles.title') }}

                <span class="text-lg group-hover:translate-x-1 transition duration-300">→</span>
            </a>

            {{-- Authors --}}
            <a href="{{ route('authors.index') }}"
            class="group inline-flex items-center gap-3 px-7 py-4 rounded-xl
                    bg-gradient-to-r from-amber-400 to-yellow-500
                    text-zinc-950 font-bold
                    shadow-lg shadow-amber-500/20
                    hover:shadow-amber-400/40 hover:-translate-y-1
                    transition duration-300">

                <svg class="w-5 h-5 group-hover:rotate-12 transition duration-300"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>

                {{ __('authors.title') }}

                <span class="text-lg group-hover:translate-x-1 transition duration-300">→</span>
            </a>

            {{-- Notifications --}}
            <a href="{{ route('notifications.index') }}"
            class="group inline-flex items-center gap-3 px-7 py-4 rounded-xl
                    bg-gradient-to-r from-amber-400 to-yellow-500
                    text-zinc-950 font-bold
                    shadow-lg shadow-amber-500/20
                    hover:shadow-amber-400/40 hover:-translate-y-1
                    transition duration-300">

                <div class="relative">
                    <svg class="w-5 h-5 group-hover:rotate-12 transition duration-300"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    @php $unreadCount = auth()->user()->unreadNotifications()->count(); @endphp
                    @if ($unreadCount > 0)
                        <span class="absolute -top-2 -end-2 bg-red-600 text-white text-[9px] font-bold rounded-full min-w-[16px] h-[16px] flex items-center justify-center px-1">
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>
                    @endif
                </div>

                {{ __('notifications.title') }}

                <span class="text-lg group-hover:translate-x-1 transition duration-300">→</span>
            </a>

            {{-- Bookmarks --}}

            <a href="{{ route('bookmark-groups.index') }}"
               class="group inline-flex items-center gap-3 px-7 py-4 rounded-xl
                      bg-gradient-to-r from-amber-400 to-yellow-500
                      text-zinc-950 font-bold
                      shadow-lg shadow-amber-500/20
                      hover:shadow-amber-400/40 hover:-translate-y-1
                      transition duration-300">

                <svg class="w-5 h-5 group-hover:rotate-12 transition duration-300"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2"
                          d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                </svg>

                {{ __('bookmarks.title') }}

                <span class="text-lg group-hover:translate-x-1 transition duration-300">→</span>
            </a>

            {{-- Profile --}}

            <a href="{{ route('profile.show') }}"
               class="group inline-flex items-center gap-3 px-7 py-4 rounded-xl
                      bg-gradient-to-r from-amber-400 to-yellow-500
                      text-zinc-950 font-bold
                      shadow-lg shadow-amber-500/20
                      hover:shadow-amber-400/40 hover:-translate-y-1
                      transition duration-300">

                <svg class="w-5 h-5 group-hover:rotate-12 transition duration-300"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2"
                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>

                {{ __('auth.profile_title') }}

                <span class="text-lg group-hover:translate-x-1 transition duration-300">→</span>
            </a>

            {{-- Admin Dashboard --}}

            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}"
                   class="group inline-flex items-center gap-3 px-7 py-4 rounded-xl
                          bg-gradient-to-r from-amber-400 to-yellow-500
                          text-zinc-950 font-bold
                          shadow-lg shadow-amber-500/20
                          hover:shadow-amber-400/40 hover:-translate-y-1
                          transition duration-300">

                    <svg class="w-5 h-5 group-hover:rotate-12 transition duration-300"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>

                    {{ __('admin.dashboard_link') }}

                    <span class="text-lg group-hover:translate-x-1 transition duration-300">→</span>
                </a>
            @endif
        </div>

        {{-- Logout --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                class="px-10 py-4 rounded-xl
                       bg-gradient-to-r from-red-700 to-red-600
                       hover:from-red-600 hover:to-red-500
                       text-white font-bold
                       border border-red-400/30
                       shadow-lg shadow-red-950/50
                       transition duration-300">
                {{ __('auth.logout') }}
            </button>
        </form>

    @else

        {{-- Guest Welcome --}}
        <h1 class="font-display text-4xl md:text-6xl
                   font-bold text-amber-100 mb-6">
            {{ __('auth.welcome_guest_title') }}
        </h1>

        <p class="text-orange-100/70 text-lg md:text-xl
                  leading-relaxed mb-10 max-w-2xl mx-auto">
            {{ __('auth.welcome_guest_subtitle') }}
        </p>

        {{-- Authentication Buttons --}}
        <div class="flex flex-col sm:flex-row
                    items-center justify-center gap-5">

            @if (Route::has('login'))
                <a href="{{ route('login') }}"
                   class="w-full sm:w-auto px-10 py-4 rounded-xl
                          bg-gradient-to-r from-red-700 to-red-600
                          hover:from-red-600 hover:to-red-500
                          text-white font-bold
                          border border-red-400/30
                          shadow-lg shadow-red-950/50
                          transition duration-300 shimmer
                          relative overflow-hidden">
                    {{ __('auth.submit_login') }}
                </a>
            @endif

            @if (Route::has('register'))
                <a href="{{ route('register') }}"
                   class="w-full sm:w-auto px-10 py-4 rounded-xl
                          border border-amber-400/60
                          text-amber-300
                          hover:bg-amber-400
                          hover:text-black
                          font-bold
                          transition duration-300">
                    {{ __('auth.submit_register') }}
                </a>
            @endif

        </div>

    @endauth

    {{-- Decorative Divider --}}
    <div class="mt-16 flex items-center justify-center gap-5">

        <div class="h-px w-16 bg-gradient-to-r
                    from-transparent to-amber-500/60"></div>

        <span class="text-amber-400 text-2xl">☥</span>

        <div class="h-px w-16 bg-gradient-to-l
                    from-transparent to-amber-500/60"></div>

    </div>

    {{-- Footer --}}
    <p class="mt-6 text-xs md:text-sm
              text-amber-100/40 tracking-[0.3em] uppercase">
        {{ __('auth.brand_footer') }}
    </p>

</div>

@endsection
