@extends('layouts.guest')

@section('title', __('auth.login_title') . ' — CairoTimes')

@section('content')
    <div class="w-full max-w-md fade-up">


        <div class="relative overflow-hidden rounded-2xl border border-white/[0.08] bg-[#101015] shadow-2xl shadow-black/60">

            <div class="h-1 bg-gradient-to-r from-pink-500 via-fuchsia-500 to-violet-500"></div>

            <div class="relative p-7 md:p-8">

                {{-- Heading --}}
                <div class="mb-6 text-center">
                    <h1 class="font-display text-2xl font-bold text-white md:text-3xl">
                        {{ __('auth.login_title') }}
                    </h1>

                    <p class="mt-1.5 text-sm text-zinc-500">
                        {{ __('auth.login_subtitle') }}
                    </p>
                </div>

                {{-- Success message --}}
                @if (session('status'))
                    <div class="mb-5 rounded-lg border border-emerald-400/20 bg-emerald-500/10 p-3 text-sm text-emerald-300">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Validation errors --}}
                @if ($errors->any())
                    <div class="mb-5 rounded-lg border border-rose-400/20 bg-rose-500/10 p-3 text-rose-200">

                        <div class="mb-1.5 flex items-center gap-2">
                            <svg class="h-4 w-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>

                            <span class="text-sm font-semibold">
                                {{ __('auth.fix_errors') }}
                            </span>
                        </div>

                        <ul class="ms-6 list-inside list-disc space-y-0.5 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Login form --}}
                <form method="POST" action="{{ route('login') }}" class="space-y-3.5">
                    @csrf

                    {{-- Email --}}
                    <div class="group relative">
                        <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3">
                            <svg class="h-4 w-4 text-zinc-600 transition-colors group-focus-within:text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            placeholder="{{ __('auth.email') }}"
                            value="{{ old('email') }}"
                            autofocus
                            autocomplete="username"
                            required
                            @class([
                                'w-full rounded-lg border bg-white/[0.03] py-2.5 pe-3 ps-9 text-sm text-zinc-100 transition-all duration-150 placeholder-zinc-600 focus:outline-none focus:ring-2',
                                'border-rose-400/50 focus:border-rose-400 focus:ring-rose-500/20' => $errors->has('email'),
                                'border-white/10 focus:border-pink-500/60 focus:ring-pink-500/15' => ! $errors->has('email'),
                            ])
                        >
                    </div>

                    {{-- Password --}}
                    <div class="group relative">
                        <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3">
                            <svg class="h-4 w-4 text-zinc-600 transition-colors group-focus-within:text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="{{ __('auth.password') }}"
                            autocomplete="current-password"
                            required
                            @class([
                                'w-full rounded-lg border bg-white/[0.03] py-2.5 pe-3 ps-9 text-sm text-zinc-100 transition-all duration-150 placeholder-zinc-600 focus:outline-none focus:ring-2',
                                'border-rose-400/50 focus:border-rose-400 focus:ring-rose-500/20' => $errors->has('password'),
                                'border-white/10 focus:border-pink-500/60 focus:ring-pink-500/15' => ! $errors->has('password'),
                            ])
                        >
                    </div>

                    {{-- Forgot password --}}
                    <div class="flex justify-end text-sm">
                        <a href="{{ route('password.request') }}"
                           class="font-semibold text-pink-400 transition hover:text-pink-300 hover:underline">
                            {{ __('auth.forgot_password') }}
                        </a>
                    </div>

                    {{-- Remember me --}}
                    <label class="flex items-center gap-2 text-sm text-zinc-500">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-white/15 bg-white/[0.04] text-pink-500 focus:ring-pink-500/30">
                        {{ __('auth.remember_me') }}
                    </label>

                    {{-- Submit --}}
                    <button type="submit" class="btn-primary w-full py-3">
                        <span>{{ __('auth.submit_login') }}</span>

                        <svg class="h-4 w-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </button>
                </form>

                {{-- Register link --}}
                <div class="mt-5 border-t border-white/[0.07] pt-4 text-center text-sm text-zinc-500">
                    {{ __('auth.no_account') }}

                    <a href="{{ route('register') }}"
                       class="font-semibold text-pink-400 transition hover:text-pink-300 hover:underline">
                        {{ __('auth.register_link') }}
                    </a>
                </div>

            </div>
        </div>

        {{-- Footer --}}
        <p class="mt-6 text-center text-[10px] uppercase tracking-[0.3em] text-zinc-600">
            {{ __('auth.brand_footer') }}
        </p>

    </div>
@endsection
