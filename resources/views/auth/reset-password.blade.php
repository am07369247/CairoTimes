@extends('layouts.guest')

@section('title', __('auth.reset_password_title'))

@section('content')
<div class="w-full max-w-md fade-up">

    <div class="relative overflow-hidden rounded-2xl border border-white/[0.08] bg-[#101015] p-8 shadow-2xl shadow-black/60">
        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-pink-500 via-fuchsia-500 to-violet-500"></div>

        <h1 class="font-display text-center text-3xl font-bold text-white">
            {{ __('auth.reset_password_heading') }}
        </h1>

        @if ($errors->any())
            <div class="mt-5 rounded-lg border border-rose-400/20 bg-rose-500/10 p-3 text-sm text-rose-200">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="mt-7 space-y-5">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <input type="hidden" name="email" value="{{ old('email', request('email')) }}">

            <div>
                <label for="password" class="mb-2 block text-sm font-semibold text-zinc-300">
                    {{ __('auth.new_password') }}
                </label>

                <input id="password" name="password" type="password" required
                    class="w-full rounded-xl border border-white/10 bg-white/[0.03] px-4 py-3 text-white outline-none transition placeholder-zinc-600 focus:border-pink-500/60 focus:ring-2 focus:ring-pink-500/15">
            </div>

            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-zinc-300">
                    {{ __('auth.confirm_password') }}
                </label>

                <input id="password_confirmation" name="password_confirmation"
                    type="password" required
                    class="w-full rounded-xl border border-white/10 bg-white/[0.03] px-4 py-3 text-white outline-none transition placeholder-zinc-600 focus:border-pink-500/60 focus:ring-2 focus:ring-pink-500/15">
            </div>

            <button type="submit" class="btn-primary w-full py-3">
                {{ __('auth.reset_password_button') }}
            </button>
        </form>
    </div>
</div>
@endsection
