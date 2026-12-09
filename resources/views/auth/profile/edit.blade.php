@extends('layouts.guest')

@section('title', __('auth.profile_title') . ' — CairoTimes')

@section('content')

<div class="w-full max-w-3xl py-6 fade-up">

    {{-- Header --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-display text-4xl font-bold text-white">{{ __('auth.edit_profile') }}</h1>
            <p class="mt-2 text-sm text-zinc-500">{{ __('auth.update_profile_text') }}</p>
        </div>

    </div>

    <div class="surface overflow-hidden rounded-3xl">
        <div class="h-1 bg-gradient-to-r from-pink-500 via-fuchsia-500 to-violet-500"></div>

        <div class="p-6 sm:p-8">

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="mb-6 rounded-lg border border-rose-400/20 bg-rose-500/10 p-4 text-sm text-rose-200">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('profile.update') }}"
                  enctype="multipart/form-data"
                  class="space-y-5"
                  dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

                @csrf
                @method('PATCH')

                {{-- First and Last Name --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="firstname" class="mb-2 block text-sm font-semibold text-zinc-300">
                            {{ __('auth.firstname') }}
                        </label>
                        <input id="firstname" name="firstname" type="text"
                               value="{{ old('firstname', $user->firstname) }}" required
                               class="w-full rounded-xl border border-white/10 bg-white/[0.03] px-4 py-3 text-zinc-100 outline-none transition placeholder-zinc-600 focus:border-pink-500/60 focus:ring-2 focus:ring-pink-500/15">
                    </div>

                    <div>
                        <label for="lastname" class="mb-2 block text-sm font-semibold text-zinc-300">
                            {{ __('auth.lastname') }}
                        </label>
                        <input id="lastname" name="lastname" type="text"
                               value="{{ old('lastname', $user->lastname) }}" required
                               class="w-full rounded-xl border border-white/10 bg-white/[0.03] px-4 py-3 text-zinc-100 outline-none transition placeholder-zinc-600 focus:border-pink-500/60 focus:ring-2 focus:ring-pink-500/15">
                    </div>
                </div>

                {{-- Username --}}
                <div>
                    <label for="username" class="mb-2 block text-sm font-semibold text-zinc-300">
                        {{ __('auth.username') }}
                    </label>
                    <input id="username" name="username" type="text" dir="ltr"
                           value="{{ old('username', $user->username) }}"
                           class="w-full rounded-xl border border-white/10 bg-white/[0.03] px-4 py-3 text-zinc-100 outline-none transition placeholder-zinc-600 focus:border-pink-500/60 focus:ring-2 focus:ring-pink-500/15">
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-zinc-300">
                        {{ __('auth.email') }}
                    </label>
                    <input id="email" name="email" type="email" dir="ltr"
                           value="{{ old('email', $user->email) }}" required
                           class="w-full rounded-xl border border-white/10 bg-white/[0.03] px-4 py-3 text-zinc-100 outline-none transition placeholder-zinc-600 focus:border-pink-500/60 focus:ring-2 focus:ring-pink-500/15">
                </div>

                {{-- Phone --}}
                <div>
                    <label for="phone" class="mb-2 block text-sm font-semibold text-zinc-300">
                        {{ __('auth.phone') }}
                    </label>
                    <input id="phone" name="phone" type="text" dir="ltr"
                           value="{{ old('phone', $user->phone) }}"
                           class="w-full rounded-xl border border-white/10 bg-white/[0.03] px-4 py-3 text-zinc-100 outline-none transition placeholder-zinc-600 focus:border-pink-500/60 focus:ring-2 focus:ring-pink-500/15">
                </div>

                {{-- Biography --}}
                <div>
                    <label for="bio" class="mb-2 block text-sm font-semibold text-zinc-300">
                        {{ __('auth.bio') }}
                    </label>
                    <textarea id="bio" name="bio" rows="4"
                              class="w-full resize-y rounded-xl border border-white/10 bg-white/[0.03] px-4 py-3 text-zinc-100 outline-none transition placeholder-zinc-600 focus:border-pink-500/60 focus:ring-2 focus:ring-pink-500/15">{{ old('bio', $user->bio) }}</textarea>
                </div>

                {{-- Avatar --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-zinc-300">
                        {{ __('auth.profile_picture') }}
                    </label>

                    @if ($user->avatar)
                        <img src="{{ Storage::url($user->avatar) }}"
                             alt="{{ __('auth.current_profile_picture') }}"
                             class="mb-3 h-16 w-16 rounded-2xl border border-white/10 object-cover">
                    @endif

                    <div class="flex flex-col items-start gap-3 sm:flex-row sm:items-center">
                        <label for="avatar"
                               class="cursor-pointer rounded-xl border border-white/10 bg-white/[0.04] px-4 py-2.5 text-sm font-semibold text-zinc-300 transition hover:border-pink-500/30 hover:text-white">
                            {{ __('auth.choose_file') }}
                        </label>

                        <span id="avatar-file-name" class="text-sm text-zinc-600">
                            {{ __('auth.no_file_chosen') }}
                        </span>

                        <input id="avatar" name="avatar" type="file" accept="image/*"
                               class="hidden"
                               onchange="document.getElementById('avatar-file-name').textContent = this.files.length ? this.files[0].name : @js(__('auth.no_file_chosen'))">
                    </div>
                </div>

                {{-- Change Password --}}
                <div class="border-t border-white/[0.07] pt-5">
                    <h3 class="font-display text-lg font-semibold text-white">
                        {{ __('auth.change_password') }}
                    </h3>

                    <p class="mb-4 mt-1 text-sm text-zinc-500">
                        {{ __('auth.password_hint') }}
                    </p>

                    <div class="space-y-4">

                        {{-- Current Password --}}
                        <div>
                            <label for="current_password" class="mb-2 block text-sm font-semibold text-zinc-300">
                                {{ __('auth.current_password') }}
                            </label>
                            <input id="current_password" name="current_password"
                                   type="password" autocomplete="current-password"
                                   class="w-full rounded-xl border border-white/10 bg-white/[0.03] px-4 py-3 text-zinc-100 outline-none transition placeholder-zinc-600 focus:border-pink-500/60 focus:ring-2 focus:ring-pink-500/15">
                        </div>

                        {{-- New Password --}}
                        <div>
                            <label for="password" class="mb-2 block text-sm font-semibold text-zinc-300">
                                {{ __('auth.new_password_optional') }}
                            </label>
                            <input id="password" name="password"
                                   type="password" autocomplete="new-password"
                                   class="w-full rounded-xl border border-white/10 bg-white/[0.03] px-4 py-3 text-zinc-100 outline-none transition placeholder-zinc-600 focus:border-pink-500/60 focus:ring-2 focus:ring-pink-500/15">
                        </div>

                        {{-- Confirm New Password --}}
                        <div>
                            <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-zinc-300">
                                {{ __('auth.password_confirmation') }}
                            </label>
                            <input id="password_confirmation" name="password_confirmation"
                                   type="password" autocomplete="new-password"
                                   class="w-full rounded-xl border border-white/10 bg-white/[0.03] px-4 py-3 text-zinc-100 outline-none transition placeholder-zinc-600 focus:border-pink-500/60 focus:ring-2 focus:ring-pink-500/15">
                        </div>

                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex flex-col gap-3 pt-4 sm:flex-row">
                    <button type="submit" class="btn-primary flex-1 py-3">
                        {{ __('auth.save_changes') }}
                    </button>

                    <a href="{{ route('profile.show') }}" class="btn-ghost flex-1 py-3">
                        {{ __('auth.cancel') }}
                    </a>
                </div>

            </form>
        </div>
    </div>

    {{-- Footer --}}
    <p class="mt-8 text-center text-[10px] uppercase tracking-[0.3em] text-zinc-600">
        {{ __('auth.brand_footer') }}
    </p>

</div>

@endsection
