@extends('layouts.guest')

@section('title', __('auth.register_title') . ' — CairoTimes')

@section('content')
    <div class="w-full max-w-md fade-up">


        <div class="relative overflow-hidden rounded-2xl border border-white/[0.08] bg-[#101015] shadow-2xl shadow-black/60">

            <div class="h-1 bg-gradient-to-r from-pink-500 via-fuchsia-500 to-violet-500"></div>

            <div class="relative p-7 md:p-8">

                <div class="mb-6 text-center">
                    <h1 class="font-display text-2xl font-bold text-white md:text-3xl">{{ __('auth.register_title') }}</h1>
                    <p class="mt-1.5 text-sm text-zinc-500">{{ __('auth.register_subtitle') }}</p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 rounded-lg border border-rose-400/20 bg-rose-500/10 p-3 text-rose-200">
                        <div class="mb-1.5 flex items-center gap-2">
                            <svg class="h-4 w-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-sm font-semibold">{{ __('auth.fix_errors') }}</span>
                        </div>
                        <ul class="ms-6 list-inside list-disc space-y-0.5 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-3.5">
                    @csrf

                    {{-- First / Last name --}}
                    <div class="grid grid-cols-2 gap-3">
                        <div class="group relative">
                            <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3">
                                <svg class="h-4 w-4 text-zinc-600 transition-colors group-focus-within:text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <input type="text" name="firstname" id="firstname" placeholder="{{ __('auth.firstname') }}" value="{{ old('firstname') }}"
                                   @class([
                                       'w-full rounded-lg border bg-white/[0.03] py-2.5 pe-3 ps-9 text-sm text-zinc-100 transition-all duration-150 placeholder-zinc-600 focus:outline-none focus:ring-2',
                                       'border-rose-400/50 focus:border-rose-400 focus:ring-rose-500/20' => $errors->has('firstname'),
                                       'border-white/10 focus:border-pink-500/60 focus:ring-pink-500/15' => ! $errors->has('firstname'),
                                   ])>
                        </div>
                        <div class="group relative">
                            <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3">
                                <svg class="h-4 w-4 text-zinc-600 transition-colors group-focus-within:text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <input type="text" name="lastname" id="lastname" placeholder="{{ __('auth.lastname') }}" value="{{ old('lastname') }}"
                                   @class([
                                       'w-full rounded-lg border bg-white/[0.03] py-2.5 pe-3 ps-9 text-sm text-zinc-100 transition-all duration-150 placeholder-zinc-600 focus:outline-none focus:ring-2',
                                       'border-rose-400/50 focus:border-rose-400 focus:ring-rose-500/20' => $errors->has('lastname'),
                                       'border-white/10 focus:border-pink-500/60 focus:ring-pink-500/15' => ! $errors->has('lastname'),
                                   ])>
                        </div>
                    </div>

                    {{-- Username --}}
                    <div class="group relative">
                        <span class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3.5 text-sm font-semibold text-pink-500 transition-colors group-focus-within:text-pink-300">@</span>
                        <input type="text" name="username" id="username" placeholder="{{ __('auth.username') }}" value="{{ old('username') }}"
                               @class([
                                   'w-full rounded-lg border bg-white/[0.03] py-2.5 pe-3 ps-8 text-sm text-zinc-100 transition-all duration-150 placeholder-zinc-600 focus:outline-none focus:ring-2',
                                   'border-rose-400/50 focus:border-rose-400 focus:ring-rose-500/20' => $errors->has('username'),
                                   'border-white/10 focus:border-pink-500/60 focus:ring-pink-500/15' => ! $errors->has('username'),
                               ])>
                    </div>

                    {{-- Email --}}
                    <div class="group relative">
                        <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3">
                            <svg class="h-4 w-4 text-zinc-600 transition-colors group-focus-within:text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <input type="email" name="email" id="email" placeholder="{{ __('auth.email') }}" value="{{ old('email') }}"
                               @class([
                                   'w-full rounded-lg border bg-white/[0.03] py-2.5 pe-3 ps-9 text-sm text-zinc-100 transition-all duration-150 placeholder-zinc-600 focus:outline-none focus:ring-2',
                                   'border-rose-400/50 focus:border-rose-400 focus:ring-rose-500/20' => $errors->has('email'),
                                   'border-white/10 focus:border-pink-500/60 focus:ring-pink-500/15' => ! $errors->has('email'),
                               ])>
                    </div>

                    {{-- Phone --}}
                    <div class="group relative">
                        <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3">
                            <svg class="h-4 w-4 text-zinc-600 transition-colors group-focus-within:text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <input type="text" name="phone" id="phone" placeholder="{{ __('auth.phone') }}" value="{{ old('phone') }}"
                               class="w-full rounded-lg border border-white/10 bg-white/[0.03] py-2.5 pe-3 ps-9 text-sm text-zinc-100 transition-all duration-150 placeholder-zinc-600 focus:border-pink-500/60 focus:outline-none focus:ring-2 focus:ring-pink-500/15">
                    </div>

                    {{-- Password --}}
                    <div class="group relative">
                        <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3">
                            <svg class="h-4 w-4 text-zinc-600 transition-colors group-focus-within:text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input type="password" name="password" id="password" placeholder="{{ __('auth.password') }}"
                               @class([
                                   'w-full rounded-lg border bg-white/[0.03] py-2.5 pe-3 ps-9 text-sm text-zinc-100 transition-all duration-150 placeholder-zinc-600 focus:outline-none focus:ring-2',
                                   'border-rose-400/50 focus:border-rose-400 focus:ring-rose-500/20' => $errors->has('password'),
                                   'border-white/10 focus:border-pink-500/60 focus:ring-pink-500/15' => ! $errors->has('password'),
                               ])>
                    </div>

                    {{-- Confirm password --}}
                    <div class="group relative">
                        <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3">
                            <svg class="h-4 w-4 text-zinc-600 transition-colors group-focus-within:text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <input type="password" name="password_confirmation" id="password_confirmation" placeholder="{{ __('auth.password_confirmation') }}"
                               class="w-full rounded-lg border border-white/10 bg-white/[0.03] py-2.5 pe-3 ps-9 text-sm text-zinc-100 transition-all duration-150 placeholder-zinc-600 focus:border-pink-500/60 focus:outline-none focus:ring-2 focus:ring-pink-500/15">
                    </div>

                    <p class="-mt-1 ms-1 text-[11px] text-zinc-600">{{ __('auth.password_hint') }}</p>

                    <button type="submit" class="btn-primary w-full py-3">
                        <span>{{ __('auth.submit_register') }}</span>
                        <svg class="h-4 w-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </button>
                </form>

                <div class="mt-5 border-t border-white/[0.07] pt-4 text-center text-sm text-zinc-500">
                    {{ __('auth.have_account') }}
                    <a href="{{ route('login') }}" class="font-semibold text-pink-400 transition hover:text-pink-300 hover:underline">{{ __('auth.login_link') }}</a>
                </div>
            </div>
        </div>

        <p class="mt-6 text-center text-[10px] uppercase tracking-[0.3em] text-zinc-600">
            {{ __('auth.brand_footer') }}
        </p>
    </div>
@endsection
