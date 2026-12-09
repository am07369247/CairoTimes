@extends('layouts.guest')

@section('title', __('auth.verify_email_title'))

@section('content')
<div class="w-full max-w-md fade-up">

    <div class="relative overflow-hidden rounded-2xl border border-white/[0.08] bg-[#101015] p-8 text-center shadow-2xl shadow-black/60">
        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-pink-500 via-fuchsia-500 to-violet-500"></div>

        <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl border border-white/10 bg-gradient-to-br from-pink-500/15 to-violet-500/10 text-pink-300">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </span>

        <h1 class="mt-5 font-display text-3xl font-bold text-white">
            {{ __('auth.verify_email_heading') }}
        </h1>

        <p class="mt-4 text-sm leading-7 text-zinc-500">
            {{ __('auth.verify_email_message') }}
        </p>

        @if (session('status'))
            <div class="mt-5 rounded-lg border border-emerald-400/20 bg-emerald-500/10 p-3 text-sm text-emerald-300">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-5 rounded-lg border border-rose-400/20 bg-rose-500/10 p-3 text-sm text-rose-200">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}" class="mt-7">
            @csrf

            <button type="submit" class="btn-primary w-full py-3">
                {{ __('auth.resend_verification') }}
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf

            <button type="submit" class="text-sm text-zinc-500 transition hover:text-pink-300">
                {{ __('auth.logout') }}
            </button>
        </form>
    </div>
</div>
@endsection
