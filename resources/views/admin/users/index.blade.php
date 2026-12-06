@extends('layouts.admin')

@section('title', __('admin.users_title') . ' — CairoTimes')

@section('content')
    <div class="max-w-6xl mx-auto">

        {{-- Header --}}
        <div class="mb-6">
            <h1 class="font-display text-3xl font-bold text-amber-50">{{ __('admin.users_title') }}</h1>
            <p class="mt-1 text-sm text-amber-200/60">{{ __('admin.users_subtitle') }}</p>
        </div>

        {{-- Flash --}}
        @if (session('status'))
            <div class="mb-4 bg-green-50 border-l-4 border-green-600 text-green-800 p-3 rounded-lg text-sm">
                {{ session('status') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-4 bg-red-50 border-l-4 border-red-600 text-red-800 p-3 rounded-lg text-sm">
                {{ session('error') }}
            </div>
        @endif

        {{-- Filters --}}
        <form method="GET" class="bg-white/95 rounded-xl p-4 shadow-lg mb-6 flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="{{ __('admin.search_users') }}"
                   class="flex-1 min-w-[200px] px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900">

            <select name="role" class="px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900">
                <option value="">{{ __('admin.all_roles') }}</option>
                <option value="user" @selected(request('role') === 'user')>{{ __('admin.role_user') }}</option>
                <option value="admin" @selected(request('role') === 'admin')>{{ __('admin.role_admin') }}</option>
            </select>

            <select name="status" class="px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900">
                <option value="">{{ __('admin.all_status') }}</option>
                <option value="active" @selected(request('status') === 'active')>{{ __('admin.status_active') }}</option>
                <option value="suspended" @selected(request('status') === 'suspended')>{{ __('admin.status_suspended') }}</option>
            </select>

            <button type="submit"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg">
                {{ __('admin.filter') }}
            </button>

            @if (request()->hasAny(['search', 'role', 'status']))
                <a href="{{ route('admin.users.index') }}"
                   class="px-4 py-2 text-sm text-gray-600 hover:text-red-600 font-semibold">
                    {{ __('admin.clear_filters') }}
                </a>
            @endif
        </form>

        {{-- Users list --}}
        <div class="bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden">
            <div class="h-1 bg-gradient-to-r from-amber-400 via-red-600 to-amber-400"></div>

            @if ($users->isEmpty())
                <div class="p-12 text-center text-gray-500">
                    <p>{{ __('admin.no_users') }}</p>
                </div>
            @else
                <div class="divide-y divide-gray-100">
                    @foreach ($users as $user)
                        <div class="p-4 hover:bg-gray-50 transition">
                            <div class="flex items-start gap-3">

                                {{-- Avatar --}}
                                <div class="w-11 h-11 rounded-full bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                                    @if ($user->avatar)
                                        <img src="{{ Storage::url($user->avatar) }}" alt="" class="w-full h-full object-cover rounded-full">
                                    @else
                                        {{ mb_substr($user->firstname, 0, 1) }}{{ mb_substr($user->lastname, 0, 1) }}
                                    @endif
                                </div>

                                {{-- Info --}}
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap mb-1">
                                        <a href="{{ route('authors.show', $user) }}"
                                           target="_blank"
                                           class="font-semibold text-gray-900 text-sm hover:text-red-700 transition">
                                            {{ $user->firstname }} {{ $user->lastname }}
                                        </a>

                                        @if ($user->role === 'admin')
                                            <span class="text-[10px] px-2 py-0.5 rounded-full font-semibold bg-red-100 text-red-700">
                                                {{ __('admin.role_admin') }}
                                            </span>
                                        @endif

                                        <span @class([
                                            'text-[10px] px-2 py-0.5 rounded-full font-semibold',
                                            'bg-green-100 text-green-700' => $user->status === 'active',
                                            'bg-red-100 text-red-700' => $user->status === 'suspended',
                                        ])>
                                            {{ __('admin.status_' . $user->status) }}
                                        </span>
                                    </div>

                                    <div class="text-xs text-gray-500 flex items-center gap-2 flex-wrap">
                                        <span>{{ $user->email }}</span>
                                        <span>·</span>
                                        <span>{{ $user->articles_count }} {{ __('admin.articles_label') }}</span>
                                        <span>·</span>
                                        <span>{{ $user->comments_count }} {{ __('admin.comments_label') }}</span>
                                    </div>
                                </div>

                                {{-- Actions --}}
                                <div class="flex items-center gap-2 flex-shrink-0 flex-wrap justify-end">

                                    {{-- View links --}}
                                    <a href="{{ route('authors.show', $user) }}"
                                       target="_blank"
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-gray-600 border border-gray-200 rounded-md hover:bg-gray-50 hover:text-red-600 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        <span class="hidden sm:inline">{{ __('admin.view_profile') }}</span>
                                    </a>

                                    <a href="{{ route('authors.articles', $user) }}"
                                       target="_blank"
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-gray-600 border border-gray-200 rounded-md hover:bg-gray-50 hover:text-red-600 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <span class="hidden sm:inline">{{ __('admin.view_articles') }}</span>
                                    </a>

                                    {{-- Role and status dropdowns --}}
                                    @can('manageRole', $user)
                                        <form method="POST" action="{{ route('admin.users.role', $user) }}">
                                            @csrf
                                            @method('PATCH')
                                            <select name="role" onchange="this.form.submit()"
                                                    class="text-xs px-2 py-1.5 border border-gray-200 rounded-md text-gray-700">
                                                <option value="user" @selected($user->role === 'user')>{{ __('admin.role_user') }}</option>
                                                <option value="admin" @selected($user->role === 'admin')>{{ __('admin.role_admin') }}</option>
                                            </select>
                                        </form>
                                    @endcan

                                    @can('manageStatus', $user)
                                        <form method="POST" action="{{ route('admin.users.status', $user) }}">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" onchange="this.form.submit()"
                                                    class="text-xs px-2 py-1.5 border border-gray-200 rounded-md text-gray-700">
                                                <option value="active" @selected($user->status === 'active')>{{ __('admin.status_active') }}</option>
                                                <option value="suspended" @selected($user->status === 'suspended')>{{ __('admin.status_suspended') }}</option>
                                            </select>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="p-4 bg-gray-50 border-t border-gray-100">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
