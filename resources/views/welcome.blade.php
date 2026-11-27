
@extends('layouts.guest')

@section('title', config('app.name', 'CairoTimes'))

@section('content')

<div class="w-full max-w-4xl mx-auto text-center fade-up">

    {{-- Brand Icon --}}
    <div class="mx-auto mb-8 w-24 h-24 rounded-2xl
                bg-gradient-to-br from-red-600 to-red-950
                border border-amber-400/30
                flex items-center justify-center
                shadow-xl shadow-red-950/50">

        <span class="text-5xl text-amber-300">☥</span>

    </div>

    {{-- Brand Name --}}
    <div class="mb-8">
        <h2 class="font-display text-2xl md:text-3xl
                   font-bold tracking-widest text-amber-400">
            CAIRO<span class="text-orange-200">TIMES</span>
        </h2>

        <p class="{{ app()->getLocale() === 'ar' ? 'text-xl' : 'text-xs'}}  text-amber-100/40 tracking-[0.4em] mt-2 uppercase">
            {{ __('auth.welcome_tagline') }}
        </p>
    </div>

    {{-- Authentication --}}
    @auth

        {{-- Welcome with Full Name --}}
        <h1 class="font-display text-4xl md:text-6xl font-bold text-amber-100 mb-6">
            {{ __('auth.welcome_user_title', ['name' => auth()->user()->firstname]) }}
        </h1>


        {{-- Welcome Subtitle --}}
        <p class="text-orange-100/70 text-lg md:text-xl
                  leading-relaxed mb-10">
            {{ __('auth.welcome_user_subtitle') }}
        </p>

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
