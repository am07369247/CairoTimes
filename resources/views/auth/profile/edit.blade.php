@extends('layouts.guest')

@section('title', __('auth.profile_title') . ' — CairoTimes')

@section('content')

<div class="min-h-screen w-full flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-2xl mx-auto fade-up">

        {{-- Brand --}}
        <div class="text-center mb-8">
            <div class="mx-auto mb-5 w-20 h-20 rounded-2xl
                        bg-gradient-to-br from-red-600 to-red-950
                        border border-amber-400/30
                        flex items-center justify-center
                        shadow-lg shadow-red-950/40">
                <span class="text-5xl text-amber-300">☥</span>
            </div>

            <h2 class="font-display text-2xl md:text-3xl font-bold tracking-widest text-amber-400">
                CAIRO<span class="text-orange-200">TIMES</span>
            </h2>

            <p class="{{ app()->getLocale() === 'ar' ? 'text-xl' : 'text-xs' }} text-amber-100/40 tracking-[0.4em] mt-2 uppercase">
                {{ __('auth.welcome_tagline') }}
            </p>
        </div>

        {{-- Edit Form --}}
        <div class="bg-red-950/40 border border-amber-400/20 rounded-2xl p-6 md:p-8 shadow-xl"
             dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

            <h1 class="font-display text-2xl md:text-3xl font-bold text-amber-100 mb-2">
                {{ __('auth.edit_profile') }}
            </h1>

            <p class="text-orange-100/60 text-sm mb-7">
                {{ __('auth.update_profile_text') }}
            </p>

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-lg bg-red-900/50 border border-red-400/30 text-red-200 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('profile.update') }}"
                  enctype="multipart/form-data"
                  class="space-y-5">

                @csrf
                @method('PATCH')

                {{-- First and Last Name --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="firstname" class="block text-sm text-amber-100/80 mb-2">
                            {{ __('auth.firstname') }}
                        </label>
                        <input id="firstname" name="firstname" type="text"
                               value="{{ old('firstname', $user->firstname) }}" required
                               class="w-full rounded-lg bg-black/20 border border-amber-400/20 px-4 py-3 text-amber-100 placeholder-amber-100/30 focus:border-amber-400 focus:ring-1 focus:ring-amber-400 outline-none transition">
                    </div>

                    <div>
                        <label for="lastname" class="block text-sm text-amber-100/80 mb-2">
                            {{ __('auth.lastname') }}
                        </label>
                        <input id="lastname" name="lastname" type="text"
                               value="{{ old('lastname', $user->lastname) }}" required
                               class="w-full rounded-lg bg-black/20 border border-amber-400/20 px-4 py-3 text-amber-100 focus:border-amber-400 focus:ring-1 focus:ring-amber-400 outline-none transition">
                    </div>
                </div>

                {{-- Username --}}
                <div>
                    <label for="username" class="block text-sm text-amber-100/80 mb-2">
                        {{ __('auth.username') }}
                    </label>
                    <input id="username" name="username" type="text" dir="ltr"
                           value="{{ old('username', $user->username) }}"
                           class="w-full rounded-lg bg-black/20 border border-amber-400/20 px-4 py-3 text-amber-100 focus:border-amber-400 focus:ring-1 focus:ring-amber-400 outline-none transition">
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm text-amber-100/80 mb-2">
                        {{ __('auth.email') }}
                    </label>
                    <input id="email" name="email" type="email" dir="ltr"
                           value="{{ old('email', $user->email) }}" required
                           class="w-full rounded-lg bg-black/20 border border-amber-400/20 px-4 py-3 text-amber-100 focus:border-amber-400 focus:ring-1 focus:ring-amber-400 outline-none transition">
                </div>

                {{-- Phone --}}
                <div>
                    <label for="phone" class="block text-sm text-amber-100/80 mb-2">
                        {{ __('auth.phone') }}
                    </label>
                    <input id="phone" name="phone" type="text" dir="ltr"
                           value="{{ old('phone', $user->phone) }}"
                           class="w-full rounded-lg bg-black/20 border border-amber-400/20 px-4 py-3 text-amber-100 focus:border-amber-400 focus:ring-1 focus:ring-amber-400 outline-none transition">
                </div>

                {{-- Biography --}}
                <div>
                    <label for="bio" class="block text-sm text-amber-100/80 mb-2">
                        {{ __('auth.bio') }}
                    </label>
                    <textarea id="bio" name="bio" rows="4"
                              class="w-full rounded-lg bg-black/20 border border-amber-400/20 px-4 py-3 text-amber-100 placeholder-amber-100/30 focus:border-amber-400 focus:ring-1 focus:ring-amber-400 outline-none transition resize-y">{{ old('bio', $user->bio) }}</textarea>
                </div>

                {{-- Avatar --}}
                <div>
                    <label for="avatar" class="block text-sm text-amber-100/80 mb-2">
                        {{ __('auth.profile_picture') }}
                    </label>

                    @if ($user->avatar)
                        <img src="{{ Storage::url($user->avatar) }}"
                             alt="{{ __('auth.current_profile_picture') }}"
                             class="w-16 h-16 rounded-full object-cover mb-3 border border-amber-400/30">
                    @endif

                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
                        <label for="avatar"
                               class="px-4 py-2 rounded-lg border border-amber-400/30 bg-red-900 text-amber-200 hover:bg-red-800 cursor-pointer transition text-sm font-semibold">
                            {{ __('auth.choose_file') }}
                        </label>

                        <span id="avatar-file-name" class="text-sm text-amber-100/50">
                            {{ __('auth.no_file_chosen') }}
                        </span>

                        <input id="avatar" name="avatar" type="file" accept="image/*"
                               class="hidden"
                               onchange="document.getElementById('avatar-file-name').textContent = this.files.length ? this.files[0].name : @js(__('auth.no_file_chosen'))">
                    </div>
                </div>

                {{-- Change Password --}}
                <div class="border-t border-amber-400/20 pt-5">
                    <h3 class="text-lg font-semibold text-amber-200 mb-2">
                        {{ __('auth.change_password') }}
                    </h3>

                    <p class="text-sm text-amber-100/50 mb-4">
                        {{ __('auth.password_hint') }}
                    </p>

                    <div class="space-y-4">

                        {{-- Current Password --}}
                        <div>
                            <label for="current_password" class="block text-sm text-amber-100/80 mb-2">
                                {{ __('auth.current_password') }}
                            </label>
                            <input id="current_password" name="current_password"
                                   type="password" autocomplete="current-password"
                                   class="w-full rounded-lg bg-black/20 border border-amber-400/20 px-4 py-3 text-amber-100 focus:border-amber-400 focus:ring-1 focus:ring-amber-400 outline-none transition">
                        </div>

                        {{-- New Password --}}
                        <div>
                            <label for="password" class="block text-sm text-amber-100/80 mb-2">
                                {{ __('auth.new_password_optional') }}
                            </label>
                            <input id="password" name="password"
                                   type="password" autocomplete="new-password"
                                   class="w-full rounded-lg bg-black/20 border border-amber-400/20 px-4 py-3 text-amber-100 focus:border-amber-400 focus:ring-1 focus:ring-amber-400 outline-none transition">
                        </div>

                        {{-- Confirm New Password --}}
                        <div>
                            <label for="password_confirmation" class="block text-sm text-amber-100/80 mb-2">
                                {{ __('auth.password_confirmation') }}
                            </label>
                            <input id="password_confirmation" name="password_confirmation"
                                   type="password" autocomplete="new-password"
                                   class="w-full rounded-lg bg-black/20 border border-amber-400/20 px-4 py-3 text-amber-100 focus:border-amber-400 focus:ring-1 focus:ring-amber-400 outline-none transition">
                        </div>

                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex flex-col sm:flex-row gap-3 pt-4">
                    <button type="submit"
                            class="flex-1 px-6 py-3 rounded-lg bg-gradient-to-r from-red-700 to-red-600 hover:from-red-600 hover:to-red-500 text-white font-bold border border-red-400/30 shadow-lg shadow-red-950/40 transition duration-300">
                        {{ __('auth.save_changes') }}
                    </button>

                    <a href="{{ route('profile.show') }}"
                       class="flex-1 px-6 py-3 rounded-lg text-center border border-amber-400/40 text-amber-300 font-semibold hover:bg-amber-400 hover:text-black transition duration-300">
                        {{ __('auth.cancel') }}
                    </a>
                </div>

            </form>
        </div>

        {{-- Footer --}}
        <div class="mt-8 text-center">
            <p class="text-xs text-amber-100/40 tracking-[0.3em] uppercase">
                {{ __('auth.brand_footer') }}
            </p>
        </div>

    </div>
</div>

@endsection

