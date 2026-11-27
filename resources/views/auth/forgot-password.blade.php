@extends('layouts.guest')

@section('title', __('auth.forgot_password_title'))

@section('content')
<div class="w-full max-w-md rounded-2xl border border-amber-500/20 bg-black/60 p-8 text-amber-50 shadow-2xl backdrop-blur-xl fade-up">

    <h1 class="font-display text-center text-3xl font-bold text-amber-400">
        {{ __('auth.forgot_password_heading') }}
    </h1>

    <p class="mt-4 text-center text-sm leading-7 text-amber-100/70">
        {{ __('auth.forgot_password_message') }}
    </p>

    @if (session('status'))
        <div class="mt-5 rounded-lg bg-green-500/10 p-3 text-sm text-green-300">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mt-5 rounded-lg bg-red-500/10 p-3 text-sm text-red-300">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="mt-7 space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-2 block text-sm font-semibold">
                {{ __('auth.email') }}
            </label>

            <input id="email" name="email" type="email"
                value="{{ old('email') }}" required autofocus
                class="w-full rounded-xl border border-amber-500/20 bg-white/5 px-4 py-3 text-white outline-none focus:border-amber-400">
        </div>

        <button type="submit"
            class="w-full rounded-xl bg-amber-500 px-5 py-3 font-bold text-black transition hover:bg-amber-400">
            {{ __('auth.send_reset_link') }}
        </button>
    </form>

    <a href="{{ route('login') }}"
       class="mt-6 block text-center text-sm text-amber-100/60 hover:text-amber-300">
        {{ __('auth.back_to_login') }}
    </a>
</div>
@endsection
