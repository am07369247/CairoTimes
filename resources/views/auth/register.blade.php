@extends('layouts.guest')

@section('title', __('auth.register_title') . ' — CairoTimes')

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
                <div class="font-display text-2xl font-bold tracking-wider text-amber-50">CAIRO<span class="text-amber-400">TIMES</span></div>
                <div class="text-[10px] uppercase tracking-[0.3em] text-amber-200/60">{{ __('auth.brand_tagline') }}</div>
            </div>
        </div>

        {{-- Card --}}
        <div class="relative rounded-2xl bg-gradient-to-b from-white to-orange-50/40 shadow-2xl shadow-black/60 ring-1 ring-amber-200/20 overflow-hidden">
            <div class="h-1 bg-gradient-to-r from-amber-400 via-red-600 to-amber-400"></div>

            <div class="absolute top-3 {{ app()->getLocale() === 'ar' ? 'left-3' : 'right-3' }} text-amber-900/10 pointer-events-none text-5xl leading-none font-display select-none">☥</div>
            <div class="absolute bottom-3 {{ app()->getLocale() === 'ar' ? 'right-3' : 'left-3' }} text-amber-900/10 pointer-events-none text-5xl leading-none font-display select-none">𓂀</div>

            <div class="relative p-7 md:p-8">

                <div class="text-center mb-6">
                    <h1 class="font-display text-2xl md:text-3xl font-bold text-gray-900">{{ __('auth.register_title') }}</h1>
                    <p class="mt-1.5 text-sm text-gray-500">{{ __('auth.register_subtitle') }}</p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 bg-red-50 border-l-4 border-red-600 text-red-800 p-3 rounded-lg">
                        <div class="flex items-center gap-2 mb-1.5">
                            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <span class="font-semibold text-sm">{{ __('auth.fix_errors') }}</span>
                        </div>
                        <ul class="list-disc list-inside text-xs space-y-0.5 ms-6">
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
                        <div class="relative group">
                            <div class="absolute inset-y-0 start-0 ps-3 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-gray-400 group-focus-within:text-red-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <input type="text" name="firstname" id="firstname" placeholder="{{ __('auth.firstname') }}" value="{{ old('firstname') }}"
                                   @class([
                                       'w-full ps-9 pe-3 py-2.5 border rounded-lg text-sm text-gray-900 transition-all duration-150 focus:outline-none focus:ring-2 placeholder-gray-400 bg-white',
                                       'border-red-400 bg-red-50 focus:border-red-500 focus:ring-red-300' => $errors->has('firstname'),
                                       'border-gray-200 focus:border-red-500 focus:ring-red-200' => ! $errors->has('firstname'),
                                   ])>
                        </div>
                        <div class="relative group">
                            <div class="absolute inset-y-0 start-0 ps-3 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-gray-400 group-focus-within:text-red-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <input type="text" name="lastname" id="lastname" placeholder="{{ __('auth.lastname') }}" value="{{ old('lastname') }}"
                                   @class([
                                       'w-full ps-9 pe-3 py-2.5 border rounded-lg text-sm text-gray-900 transition-all duration-150 focus:outline-none focus:ring-2 placeholder-gray-400 bg-white',
                                       'border-red-400 bg-red-50 focus:border-red-500 focus:ring-red-300' => $errors->has('lastname'),
                                       'border-gray-200 focus:border-red-500 focus:ring-red-200' => ! $errors->has('lastname'),
                                   ])>
                        </div>
                    </div>

                    {{-- Username --}}
                    <div class="relative group">
                        <span class="absolute inset-y-0 start-0 ps-3.5 flex items-center text-red-500 group-focus-within:text-red-700 font-semibold text-sm pointer-events-none transition-colors">@</span>
                        <input type="text" name="username" id="username" placeholder="{{ __('auth.username') }}" value="{{ old('username') }}"
                               @class([
                                   'w-full ps-8 pe-3 py-2.5 border rounded-lg text-sm text-gray-900 transition-all duration-150 focus:outline-none focus:ring-2 placeholder-gray-400 bg-white',
                                   'border-red-400 bg-red-50 focus:border-red-500 focus:ring-red-300' => $errors->has('username'),
                                   'border-gray-200 focus:border-red-500 focus:ring-red-200' => ! $errors->has('username'),
                               ])>
                    </div>

                    {{-- Email --}}
                    <div class="relative group">
                        <div class="absolute inset-y-0 start-0 ps-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400 group-focus-within:text-red-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <input type="email" name="email" id="email" placeholder="{{ __('auth.email') }}" value="{{ old('email') }}"
                               @class([
                                   'w-full ps-9 pe-3 py-2.5 border rounded-lg text-sm text-gray-900 transition-all duration-150 focus:outline-none focus:ring-2 placeholder-gray-400 bg-white',
                                   'border-red-400 bg-red-50 focus:border-red-500 focus:ring-red-300' => $errors->has('email'),
                                   'border-gray-200 focus:border-red-500 focus:ring-red-200' => ! $errors->has('email'),
                               ])>
                    </div>

                    {{-- Phone --}}
                    <div class="relative group">
                        <div class="absolute inset-y-0 start-0 ps-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400 group-focus-within:text-red-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <input type="text" name="phone" id="phone" placeholder="{{ __('auth.phone') }}" value="{{ old('phone') }}"
                               class="w-full ps-9 pe-3 py-2.5 border border-gray-200 rounded-lg text-sm text-gray-900 focus:border-red-500 focus:ring-2 focus:ring-red-200 focus:outline-none transition-all duration-150 placeholder-gray-400 bg-white">
                    </div>

                    {{-- Password --}}
                    <div class="relative group">
                        <div class="absolute inset-y-0 start-0 ps-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400 group-focus-within:text-red-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input type="password" name="password" id="password" placeholder="{{ __('auth.password') }}"
                               @class([
                                   'w-full ps-9 pe-3 py-2.5 border rounded-lg text-sm text-gray-900 transition-all duration-150 focus:outline-none focus:ring-2 placeholder-gray-400 bg-white',
                                   'border-red-400 bg-red-50 focus:border-red-500 focus:ring-red-300' => $errors->has('password'),
                                   'border-gray-200 focus:border-red-500 focus:ring-red-200' => ! $errors->has('password'),
                               ])>
                    </div>

                    {{-- Confirm password --}}
                    <div class="relative group">
                        <div class="absolute inset-y-0 start-0 ps-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400 group-focus-within:text-red-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <input type="password" name="password_confirmation" id="password_confirmation" placeholder="{{ __('auth.password_confirmation') }}"
                               class="w-full ps-9 pe-3 py-2.5 border border-gray-200 rounded-lg text-sm text-gray-900 focus:border-red-500 focus:ring-2 focus:ring-red-200 focus:outline-none transition-all duration-150 placeholder-gray-400 bg-white">
                    </div>

                    <p class="text-[11px] text-gray-500 -mt-1 ms-1">{{ __('auth.password_hint') }}</p>

                    <button type="submit"
                            class="shimmer relative overflow-hidden w-full bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-bold py-3 rounded-lg shadow-lg shadow-red-500/30 transition-all duration-200 transform hover:-translate-y-0.5 hover:shadow-xl hover:shadow-red-500/40 flex items-center justify-center gap-2">
                        <span>{{ __('auth.submit_register') }}</span>
                        <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </button>
                </form>

                <div class="mt-5 pt-4 border-t border-gray-200/70 text-center text-sm text-gray-600">
                    {{--
                    This is Laravel's translation helper.
                    It looks for a translation key named have_account inside the auth translation file.
                    --}}
                    {{ __('auth.have_account') }}
                    <a href="{{ route('login') }}" class="text-red-600 font-semibold hover:text-red-700 hover:underline">{{ __('auth.login_link') }}</a>
                </div>
            </div>
        </div>

        <p class="text-center mt-6 text-[10px] uppercase tracking-[0.3em] text-amber-200/50">
            {{ __('auth.brand_footer') }}
        </p>
    </div>
@endsection
