@extends('layouts.guest')

@section('title', __('auth.reset_password_title'))

@section('content')
<div class="w-full max-w-md rounded-2xl border border-amber-500/20 bg-black/60 p-8 text-amber-50 shadow-2xl backdrop-blur-xl fade-up">

    <h1 class="font-display text-center text-3xl font-bold text-amber-400">
        {{ __('auth.reset_password_heading') }}
    </h1>

    @if ($errors->any())
        <div class="mt-5 rounded-lg bg-red-500/10 p-3 text-sm text-red-300">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" class="mt-7 space-y-5">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <input type="hidden" name="email" value="{{ old('email', request('email')) }}">

        <div>
            <label for="password" class="mb-2 block text-sm font-semibold">
                {{ __('auth.new_password') }}
            </label>

            <input id="password" name="password" type="password" required
                class="w-full rounded-xl border border-amber-500/20 bg-white/5 px-4 py-3 text-white outline-none focus:border-amber-400">
        </div>

        <div>
            <label for="password_confirmation" class="mb-2 block text-sm font-semibold">
                {{ __('auth.confirm_password') }}
            </label>

            <input id="password_confirmation" name="password_confirmation"
                type="password" required
                class="w-full rounded-xl border border-amber-500/20 bg-white/5 px-4 py-3 text-white outline-none focus:border-amber-400">
        </div>

        <button type="submit"
            class="w-full rounded-xl bg-amber-500 px-5 py-3 font-bold text-black transition hover:bg-amber-400">
            {{ __('auth.reset_password_button') }}
        </button>
    </form>
</div>
@endsection
