@extends('layouts.guest')

@section('title', __('auth.verify_email_title'))

@section('content')
<div class="w-full max-w-md rounded-2xl border border-amber-500/20 bg-black/60 p-8 text-center text-amber-50 shadow-2xl backdrop-blur-xl fade-up">

    <h1 class="font-display text-3xl font-bold text-amber-400">
        {{ __('auth.verify_email_heading') }}
    </h1>

    <p class="mt-4 text-sm leading-7 text-amber-100/70">
        {{ __('auth.verify_email_message') }}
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

    <form method="POST" action="{{ route('verification.send') }}" class="mt-7">
        @csrf

        <button type="submit"
            class="w-full rounded-xl bg-amber-500 px-5 py-3 font-bold text-black transition hover:bg-amber-400">
            {{ __('auth.resend_verification') }}
        </button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="mt-4">
        @csrf

        <button type="submit" class="text-sm text-amber-100/60 hover:text-amber-300">
            {{ __('auth.logout') }}
        </button>
    </form>
</div>
@endsection
