
@extends('layouts.guest')

@section('title', __('auth.profile_title') . ' — CairoTimes')

@section('content')

<div class="min-h-screen w-full flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-2xl mx-auto fade-up">

        {{-- Brand --}}
        <div class="text-center mb-8">
            <div class="mx-auto mb-5 w-20 h-20 rounded-2xl
                        bg-gradient-to-br from-red-600 to-red-950
                        border border-amber-400/30
                        flex items-center justify-center
                        shadow-lg shadow-red-950/40">
                <span class="text-5xl text-amber-300">☥</span>
            </div>

            <h2 class="font-display text-2xl md:text-3xl font-bold tracking-widest text-amber-400">
                CAIRO<span class="text-orange-200">TIMES</span>
            </h2>

            <p class="{{ app()->getLocale() === 'ar' ? 'text-xl' : 'text-xs' }} text-amber-100/40 tracking-[0.4em] mt-2 uppercase">
                {{ __('auth.welcome_tagline') }}
            </p>
        </div>

        {{-- Profile --}}
        <div class="bg-red-950/40 border border-amber-400/20 rounded-2xl p-6 md:p-8 shadow-xl">

            {{-- Success Message --}}
            @if (session('status'))
                <div class="mb-6 p-3 rounded-lg bg-green-900/40 border border-green-400/20 text-green-200 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            {{-- User Information --}}
            <div class="flex flex-col sm:flex-row items-center gap-5 text-center sm:text-left">

                @if ($user->avatar)
                    <img
                        src="{{ Storage::url($user->avatar) }}"
                        alt="{{ $user->firstname }}"
                        class="w-24 h-24 shrink-0 rounded-full object-cover border-2 border-amber-400/50"
                    >
                @else
                    <div class="w-24 h-24 shrink-0 rounded-full bg-red-800
                                border-2 border-amber-400/50
                                flex items-center justify-center
                                text-3xl font-bold text-amber-300">
                        {{ mb_substr($user->firstname, 0, 1) }}{{ mb_substr($user->lastname, 0, 1) }}
                    </div>
                @endif

                <div class="min-w-0">
                    <h1 class="font-display text-3xl font-bold text-amber-100">
                        {{ $user->firstname }} {{ $user->lastname }}
                    </h1>

                    {{-- Username: Proper RTL/LTR Handling --}}
                    @if ($user->username)
                        <p class="text-amber-300 text-sm mt-2 flex items-center justify-center sm:justify-start gap-2"
                           dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

                            <span class="text-amber-100/50">
                                {{ __('auth.username') }}:
                            </span>

                            <bdi dir="ltr" class="font-medium tracking-wide">
                                {{ '@' . $user->username }}
                            </bdi>
                        </p>
                    @endif

                    <p class="text-orange-100/50 text-xs mt-2">
                        {{ __('auth.member_since') }}
                        {{ $user->created_at->format('M Y') }}
                    </p>
                </div>
            </div>

            {{-- Biography --}}
            @if ($user->bio)
                <div class="mt-7 pt-6 border-t border-amber-400/15">
                    <h2 class="text-sm font-bold text-amber-300 mb-2">
                        {{ __('auth.about') }}
                    </h2>

                    <p class="text-sm text-orange-100/70 leading-7">
                        {{ $user->bio }}
                    </p>
                </div>
            @endif

            {{-- Contact Information --}}
            <div class="mt-7 pt-6 border-t border-amber-400/15">
                <h2 class="text-sm font-bold text-amber-300 mb-4">
                    {{ __('auth.contact_information') }}
                </h2>

                <div class="space-y-4 text-sm">

                    <div>
                        <p class="text-xs text-amber-100/40 mb-1">
                            {{ __('auth.email') }}
                        </p>

                        <p class="text-amber-100 break-all" dir="ltr">
                            {{ $user->email }}
                        </p>
                    </div>

                    @if ($user->phone)
                        <div>
                            <p class="text-xs text-amber-100/40 mb-1">
                                {{ __('auth.phone') }}
                            </p>

                            <p class="text-amber-100" dir="ltr">
                                {{ $user->phone }}
                            </p>
                        </div>
                    @endif

                </div>
            </div>

            {{-- Activity --}}
            <div class="mt-7 pt-6 border-t border-amber-400/15">

                <h2 class="text-sm font-bold text-amber-300 mb-4">
                    {{ __('auth.your_activity') }}
                </h2>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">

                    {{-- Articles --}}
                    <div class="rounded-xl border border-amber-400/15 bg-black/10 p-4 text-center">
                        <div class="w-10 h-10 mx-auto mb-3 rounded-lg bg-red-900/60 text-amber-300 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                            </svg>
                        </div>

                        <p class="text-2xl font-bold text-amber-100">
                            {{ $user->articles()->count() }}
                        </p>

                        <p class="text-xs text-amber-100/50 mt-1">
                            {{ __('auth.stat_articles') }}
                        </p>
                    </div>

                    {{-- Followers --}}
                    <div class="rounded-xl border border-amber-400/15 bg-black/10 p-4 text-center">
                        <div class="w-10 h-10 mx-auto mb-3 rounded-lg bg-amber-900/40 text-amber-300 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m12-13a4 4 0 11-8 0 4 4 0 018 0zm4 4v6m3-3h-6"/>
                            </svg>
                        </div>

                        <p class="text-2xl font-bold text-amber-100">
                            {{ $user->followers()->count() }}
                        </p>

                        <p class="text-xs text-amber-100/50 mt-1">
                            {{ __('auth.stat_followers') }}
                        </p>
                    </div>

                    {{-- Following --}}
                    <div class="rounded-xl border border-amber-400/15 bg-black/10 p-4 text-center">
                        <div class="w-10 h-10 mx-auto mb-3 rounded-lg bg-red-900/60 text-amber-300 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M15 19a6 6 0 00-12 0m6-10a4 4 0 110-8 4 4 0 010 8zm9-2v6m-3-3h6"/>
                            </svg>
                        </div>

                        <p class="text-2xl font-bold text-amber-100">
                            {{ $user->following()->count() }}
                        </p>

                        <p class="text-xs text-amber-100/50 mt-1">
                            {{ __('auth.stat_following') }}
                        </p>
                    </div>

                    {{-- Bookmarks --}}
                    <div class="rounded-xl border border-amber-400/15 bg-black/10 p-4 text-center">
                        <div class="w-10 h-10 mx-auto mb-3 rounded-lg bg-amber-900/40 text-amber-300 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M6 4.75A1.75 1.75 0 017.75 3h8.5A1.75 1.75 0 0118 4.75V21l-6-3.5L6 21V4.75z"/>
                            </svg>
                        </div>

                        <p class="text-2xl font-bold text-amber-100">
                            {{ $user->bookmarks()->count() }}
                        </p>

                        <p class="text-xs text-amber-100/50 mt-1">
                            {{ __('auth.stat_bookmarks') }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- Edit Profile Button --}}
            <div class="mt-8">
                <a href="{{ route('profile.edit') }}"
                   class="block w-full text-center px-6 py-3 rounded-lg
                          bg-gradient-to-r from-red-700 to-red-600
                          hover:from-red-600 hover:to-red-500
                          text-white font-bold border border-red-400/30
                          shadow-lg shadow-red-950/40 transition duration-300">
                    {{ __('auth.edit_profile') }}
                </a>
            </div>

        </div>

        {{-- Footer --}}
        <p class="mt-8 text-center text-xs text-amber-100/40 tracking-[0.3em] uppercase">
            {{ __('auth.brand_footer') }}
        </p>

    </div>
</div>

@endsection
