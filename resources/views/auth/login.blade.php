```blade
@extends('layouts.guest')

@section('title', __('auth.login_title') . ' — CairoTimes')

@section('content')
    <div class="w-full max-w-md fade-up">

        {{-- Brand mark --}}
        <div class="flex items-center justify-center gap-3 mb-6">
            <div class="relative">
                <div class="absolute inset-0 bg-amber-400 rounded-full blur-xl opacity-40"></div>

                <div class="relative w-12 h-12 bg-gradient-to-br from-red-600 to-red-800 rounded-xl shadow-lg shadow-red-900/50 flex items-center justify-center">
                    <svg viewBox="0 0 100 150" class="w-5 h-8 text-amber-200" fill="none" stroke="currentColor" stroke-width="7" stroke-linecap="round">
                        <ellipse cx="50" cy="30" rx="18" ry="22"/>
                        <line x1="50" y1="52" x2="50" y2="145"/>
                        <line x1="22" y1="85" x2="78" y2="85"/>
                    </svg>
                </div>
            </div>

            <div>
                <div class="font-display text-2xl font-bold tracking-wider text-amber-50">
                    CAIRO<span class="text-amber-400">TIMES</span>
                </div>

                <div class="text-[10px] uppercase tracking-[0.3em] text-amber-200/60">
                    {{ __('auth.brand_tagline') }}
                </div>
            </div>
        </div>

        {{-- Card --}}
        <div class="relative rounded-2xl bg-gradient-to-b from-white to-orange-50/40 shadow-2xl shadow-black/60 ring-1 ring-amber-200/20 overflow-hidden">

            <div class="h-1 bg-gradient-to-r from-amber-400 via-red-600 to-amber-400"></div>

            <div class="absolute top-3 end-3 text-amber-900/10 pointer-events-none text-5xl leading-none font-display select-none">☥</div>
            <div class="absolute bottom-3 start-3 text-amber-900/10 pointer-events-none text-5xl leading-none font-display select-none">𓂀</div>

            <div class="relative p-7 md:p-8">

                {{-- Heading --}}
                <div class="text-center mb-6">
                    <h1 class="font-display text-2xl md:text-3xl font-bold text-gray-900">
                        {{ __('auth.login_title') }}
                    </h1>

                    <p class="mt-1.5 text-sm text-gray-500">
                        {{ __('auth.login_subtitle') }}
                    </p>
                </div>

                {{-- Success message --}}
                @if (session('status'))
                    <div class="mb-5 bg-green-50 border-s-4 border-green-600 text-green-800 p-3 rounded-lg text-sm">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Validation errors --}}
                @if ($errors->any())
                    <div class="mb-5 bg-red-50 border-s-4 border-red-600 text-red-800 p-3 rounded-lg">

                        <div class="flex items-center gap-2 mb-1.5">
                            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>

                            <span class="font-semibold text-sm">
                                {{ __('auth.fix_errors') }}
                            </span>
                        </div>

                        <ul class="list-disc list-inside text-xs space-y-0.5 ms-6">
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
                    <div class="relative group">
                        <div class="absolute inset-y-0 start-0 ps-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400 group-focus-within:text-red-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                'w-full ps-9 pe-3 py-2.5 border rounded-lg text-sm text-gray-900 transition-all duration-150 focus:outline-none focus:ring-2 placeholder-gray-400 bg-white',
                                'border-red-400 bg-red-50 focus:border-red-500 focus:ring-red-300' => $errors->has('email'),
                                'border-gray-200 focus:border-red-500 focus:ring-red-200' => ! $errors->has('email'),
                            ])
                        >
                    </div>

                    {{-- Password --}}
                    <div class="relative group">
                        <div class="absolute inset-y-0 start-0 ps-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400 group-focus-within:text-red-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                'w-full ps-9 pe-3 py-2.5 border rounded-lg text-sm text-gray-900 transition-all duration-150 focus:outline-none focus:ring-2 placeholder-gray-400 bg-white',
                                'border-red-400 bg-red-50 focus:border-red-500 focus:ring-red-300' => $errors->has('password'),
                                'border-gray-200 focus:border-red-500 focus:ring-red-200' => ! $errors->has('password'),
                            ])
                        >
                    </div>

                    {{-- Forgot password --}}
                    @if (Route::has('password.request'))
                        <div class="flex justify-end text-sm">
                            <a href="{{ route('password.request') }}"
                               class="text-red-600 font-semibold hover:text-red-700 hover:underline">
                                {{ __('auth.forgot_password') }}
                            </a>
                        </div>
                    @endif

                    {{-- Submit --}}
                    <button
                        type="submit"
                        class="shimmer relative overflow-hidden w-full bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-bold py-3 rounded-lg shadow-lg shadow-red-500/30 transition-all duration-200 transform hover:-translate-y-0.5 hover:shadow-xl hover:shadow-red-500/40 flex items-center justify-center gap-2"
                    >
                        <span>{{ __('auth.submit_login') }}</span>

                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </button>
                </form>

                {{-- Register link --}}
                <div class="mt-5 pt-4 border-t border-gray-200/70 text-center text-sm text-gray-600">
                    {{ __('auth.no_account') }}

                    <a href="{{ route('register') }}"
                       class="text-red-600 font-semibold hover:text-red-700 hover:underline">
                        {{ __('auth.register_link') }}
                    </a>
                </div>

            </div>
        </div>

        {{-- Footer --}}
        <p class="text-center mt-6 text-[10px] uppercase tracking-[0.3em] text-amber-200/50">
            {{ __('auth.brand_footer') }}
        </p>

    </div>
@endsection
```
