@extends('layouts.guest')

@section('title', __('auth.profile_title') . ' — CairoTimes')

@section('content')

<div class="w-full max-w-3xl py-6 fade-up">

    {{-- Header --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-display text-4xl font-bold text-white">{{ __('auth.profile_title') }}</h1>
        </div>

        <a href="{{ route('profile.edit') }}" class="btn-primary self-start sm:self-auto">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            {{ __('auth.edit_profile') }}
        </a>
    </div>

    {{-- Profile card --}}
    <div class="surface overflow-hidden rounded-3xl">

        <div class="relative h-36 bg-gradient-to-br from-pink-500/20 via-fuchsia-500/10 to-violet-500/20 sm:h-44">
            <div class="absolute inset-0 bg-grid opacity-60"></div>
            <div class="absolute -end-10 -top-10 h-40 w-40 rounded-full bg-pink-500/20 blur-3xl"></div>
        </div>

        <div class="px-6 pb-7 sm:px-8">
            <div class="-mt-14 flex flex-col gap-5 sm:-mt-16 sm:flex-row sm:items-end sm:justify-between">
                <div class="flex flex-col items-center gap-4 text-center sm:flex-row sm:items-end sm:text-start">
                    @if ($user->avatar)
                        <img src="{{ Storage::url($user->avatar) }}" alt="{{ $user->firstname }}"
                             class="h-28 w-28 shrink-0 rounded-2xl border-4 border-[#101015] object-cover shadow-2xl shadow-black/50">
                    @else
                        <div class="grid h-28 w-28 shrink-0 place-items-center rounded-2xl border-4 border-[#101015] bg-gradient-to-br from-pink-500 to-violet-600 text-3xl font-bold text-white shadow-2xl shadow-black/50">
                            {{ mb_substr($user->firstname, 0, 1) }}{{ mb_substr($user->lastname, 0, 1) }}
                        </div>
                    @endif

                    <div class="min-w-0 pb-1">
                        <h2 class="font-display text-2xl font-bold text-white sm:text-3xl">
                            {{ $user->firstname }} {{ $user->lastname }}
                        </h2>

                        @if ($user->username)
                            <p class="mt-1 flex items-center justify-center gap-1.5 text-sm text-pink-400 sm:justify-start" dir="ltr">
                                <bdi class="font-medium tracking-wide">{{ '@' . $user->username }}</bdi>
                            </p>
                        @endif
                    </div>
                </div>

                <p class="pb-1 text-center text-xs text-zinc-600 sm:text-end">
                    {{ __('auth.member_since') }} {{ $user->created_at->format('M Y') }}
                </p>
            </div>

            {{-- Success message --}}
            @if (session('status'))
                <div class="mt-6 rounded-lg border border-emerald-400/20 bg-emerald-500/10 p-3 text-sm text-emerald-300">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Biography --}}
            @if ($user->bio)
                <div class="mt-7 border-t border-white/[0.07] pt-6">
                    <h2 class="section-label">{{ __('auth.about') }}</h2>
                    <p class="mt-3 text-sm leading-7 text-zinc-400">{{ $user->bio }}</p>
                </div>
            @endif

            {{-- Contact --}}
            <div class="mt-7 border-t border-white/[0.07] pt-6">
                <h2 class="section-label">{{ __('auth.contact_information') }}</h2>

                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    <div class="rounded-xl border border-white/[0.07] bg-white/[0.02] p-4">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-zinc-600">{{ __('auth.email') }}</p>
                        <p class="mt-1.5 break-all text-sm text-zinc-300" dir="ltr">{{ $user->email }}</p>
                    </div>

                    @if ($user->phone)
                        <div class="rounded-xl border border-white/[0.07] bg-white/[0.02] p-4">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-zinc-600">{{ __('auth.phone') }}</p>
                            <p class="mt-1.5 text-sm text-zinc-300" dir="ltr">{{ $user->phone }}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Activity --}}
            <div class="mt-7 border-t border-white/[0.07] pt-6">
                <h2 class="section-label">{{ __('auth.your_activity') }}</h2>

                <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @php
                        $stats = [
                            ['value' => $user->articles()->count(), 'label' => __('auth.stat_articles'), 'tone' => 'text-pink-300', 'icon' => 'M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01'],
                            ['value' => $user->followers()->count(), 'label' => __('auth.stat_followers'), 'tone' => 'text-violet-300', 'icon' => 'M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m12-13a4 4 0 11-8 0 4 4 0 018 0zm4 4v6m3-3h-6'],
                            ['value' => $user->following()->count(), 'label' => __('auth.stat_following'), 'tone' => 'text-rose-300', 'icon' => 'M15 19a6 6 0 00-12 0m6-10a4 4 0 110-8 4 4 0 010 8zm9-2v6m-3-3h6'],
                            ['value' => $user->bookmarks()->count(), 'label' => __('auth.stat_bookmarks'), 'tone' => 'text-fuchsia-300', 'icon' => 'M6 4.75A1.75 1.75 0 017.75 3h8.5A1.75 1.75 0 0118 4.75V21l-6-3.5L6 21V4.75z'],
                        ];
                    @endphp

                    @foreach ($stats as $stat)
                        <div class="rounded-xl border border-white/[0.07] bg-white/[0.02] p-4 text-center transition hover:border-pink-500/20 hover:bg-white/[0.04]">
                            <div class="mx-auto mb-3 grid h-9 w-9 place-items-center rounded-lg border border-white/10 bg-gradient-to-br from-pink-500/15 to-violet-500/10 {{ $stat['tone'] }}">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $stat['icon'] }}"/>
                                </svg>
                            </div>
                            <p class="font-display text-2xl font-bold text-white">{{ $stat['value'] }}</p>
                            <p class="mt-1 text-[11px] text-zinc-600">{{ $stat['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <p class="mt-8 text-center text-[10px] uppercase tracking-[0.3em] text-zinc-600">
        {{ __('auth.brand_footer') }}
    </p>

</div>

@endsection
