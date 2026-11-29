@extends('layouts.admin')

@section('title', __('admin.dashboard_title') . ' — CairoTimes')

@section('content')
    <div class="max-w-7xl mx-auto">

        {{-- ═══ HEADER ═══ --}}
        <div class="mb-8 flex items-start md:items-end justify-between gap-4 flex-wrap">
            <div>
                <div class="text-[10px] uppercase tracking-[0.3em] text-amber-400/60 font-semibold mb-1">{{ __('admin.overview') }}</div>
                <h1 class="font-display text-3xl md:text-4xl font-bold text-amber-50">{{ __('admin.dashboard_title') }}</h1>
                <p class="mt-1.5 text-sm text-amber-200/50">{{ __('admin.dashboard_subtitle') }}</p>
            </div>
            <div class="flex items-center gap-2 text-xs text-amber-200/60">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 pulse-dot"></span>
                {{ __('admin.live_status') }}
                <span class="text-amber-200/30">·</span>
                <span>{{ now()->format('M d, Y · H:i') }}</span>
            </div>
        </div>

        {{-- ═══ PRIMARY STATS ═══ --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4 mb-6">

            {{-- Users --}}
            <div class="relative bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden group hover:-translate-y-1 transition-all duration-200 fade-up">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-400 via-blue-600 to-blue-400"></div>
                <div class="absolute -end-8 -top-8 w-32 h-32 bg-blue-500 rounded-full blur-3xl opacity-10 group-hover:opacity-20 transition"></div>
                <div class="relative p-5">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center text-white shadow-lg shadow-blue-500/30">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-blue-600 bg-blue-50 px-2 py-1 rounded">{{ __('admin.stat_users') }}</span>
                    </div>
                    <div class="font-display text-4xl font-bold text-gray-900 leading-none">{{ number_format($stats['users']) }}</div>
                    <div class="text-xs text-gray-500 mt-2">{{ __('admin.total_registered') }}</div>
                </div>
            </div>

            {{-- Articles --}}
            <div class="relative bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden group hover:-translate-y-1 transition-all duration-200 fade-up" style="animation-delay: 0.05s;">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-red-400 via-red-600 to-red-400"></div>
                <div class="absolute -end-8 -top-8 w-32 h-32 bg-red-500 rounded-full blur-3xl opacity-10 group-hover:opacity-20 transition"></div>
                <div class="relative p-5">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center text-white shadow-lg shadow-red-500/30">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-red-600 bg-red-50 px-2 py-1 rounded">{{ __('admin.stat_articles') }}</span>
                    </div>
                    <div class="font-display text-4xl font-bold text-gray-900 leading-none">{{ number_format($stats['articles']) }}</div>
                    <div class="text-xs text-gray-500 mt-2 flex items-center gap-2">
                        <span class="inline-flex items-center gap-1 text-emerald-600">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            {{ $stats['published'] }} {{ __('admin.stat_published') }}
                        </span>
                        <span class="text-gray-300">·</span>
                        <span class="inline-flex items-center gap-1 text-yellow-600">
                            <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span>
                            {{ $stats['drafts'] }} {{ __('admin.stat_drafts') }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Categories --}}
            <div class="relative bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden group hover:-translate-y-1 transition-all duration-200 fade-up" style="animation-delay: 0.1s;">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-amber-400 via-amber-600 to-amber-400"></div>
                <div class="absolute -end-8 -top-8 w-32 h-32 bg-amber-500 rounded-full blur-3xl opacity-10 group-hover:opacity-20 transition"></div>
                <div class="relative p-5">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-amber-500 to-amber-700 flex items-center justify-center text-white shadow-lg shadow-amber-500/30">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                            </svg>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-amber-600 bg-amber-50 px-2 py-1 rounded">{{ __('admin.stat_categories') }}</span>
                    </div>
                    <div class="font-display text-4xl font-bold text-gray-900 leading-none">{{ number_format($stats['categories']) }}</div>
                    <div class="text-xs text-gray-500 mt-2">{{ __('admin.content_sections') }}</div>
                </div>
            </div>

            {{-- Tags --}}
            <div class="relative bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden group hover:-translate-y-1 transition-all duration-200 fade-up" style="animation-delay: 0.15s;">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-emerald-400 via-emerald-600 to-emerald-400"></div>
                <div class="absolute -end-8 -top-8 w-32 h-32 bg-emerald-500 rounded-full blur-3xl opacity-10 group-hover:opacity-20 transition"></div>
                <div class="relative p-5">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-700 flex items-center justify-center text-white shadow-lg shadow-emerald-500/30">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600 bg-emerald-50 px-2 py-1 rounded">{{ __('admin.stat_tags') }}</span>
                    </div>
                    <div class="font-display text-4xl font-bold text-gray-900 leading-none">{{ number_format($stats['tags']) }}</div>
                    <div class="text-xs text-gray-500 mt-2">{{ __('admin.topics_tracked') }}</div>
                </div>
            </div>
        </div>

        {{-- ═══ SECONDARY STATS ═══ --}}
        <div class="grid grid-cols-2 gap-3 md:gap-4 mb-6">

            {{-- Comments --}}
            <div class="bg-white/95 backdrop-blur rounded-2xl shadow-xl shadow-black/30 p-5 flex items-center gap-4 fade-up" style="animation-delay: 0.2s;">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500 to-purple-700 flex items-center justify-center text-white shadow-lg shadow-purple-500/30 flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="font-display text-3xl font-bold text-gray-900 leading-none">{{ number_format($stats['comments']) }}</div>
                    <div class="text-[10px] uppercase tracking-wider text-gray-500 mt-1.5">{{ __('admin.stat_comments') }}</div>
                </div>
            </div>

            {{-- Reactions --}}
            <div class="bg-white/95 backdrop-blur rounded-2xl shadow-xl shadow-black/30 p-5 flex items-center gap-4 fade-up" style="animation-delay: 0.25s;">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-pink-500 to-rose-700 flex items-center justify-center text-white shadow-lg shadow-pink-500/30 flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="font-display text-3xl font-bold text-gray-900 leading-none">{{ number_format($stats['reactions']) }}</div>
                    <div class="text-[10px] uppercase tracking-wider text-gray-500 mt-1.5">{{ __('admin.stat_reactions') }}</div>
                </div>
            </div>
        </div>

        {{-- ═══ TWO-COLUMN LISTS ═══ --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

            {{-- Latest articles --}}
            <div class="bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden fade-up" style="animation-delay: 0.3s;">
                <div class="h-1 bg-gradient-to-r from-amber-400 via-red-600 to-amber-400"></div>
                <div class="p-5">
                    <div class="flex items-center justify-between mb-5">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-lg bg-red-100 text-red-600 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <h2 class="font-display text-lg font-bold text-gray-900">{{ __('admin.latest_articles') }}</h2>
                        </div>
                        <a href="#" class="text-xs text-red-600 hover:text-red-700 font-semibold transition flex items-center gap-1 group">
                            {{ __('admin.view_all') }}
                            <svg class="w-3 h-3 group-hover:translate-x-0.5 rtl:group-hover:-translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>

                    @forelse ($latestArticles as $article)
                        <div class="py-3 border-b border-gray-100 last:border-0 last:pb-0 flex items-start gap-3 group hover:bg-gray-50/50 -mx-2 px-2 rounded-lg transition">
                            <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-red-500 to-red-700 text-white flex items-center justify-center flex-shrink-0 shadow-md shadow-red-300/40">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-sm font-semibold text-gray-900 truncate">{{ $article->title }}</div>
                                <div class="text-[11px] text-gray-500 mt-0.5 flex items-center gap-1.5">
                                    <span>{{ $article->author->firstname }} {{ $article->author->lastname }}</span>
                                    <span>·</span>
                                    <span>{{ $article->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            <span @class([
                                'text-[10px] px-2 py-0.5 rounded-full font-semibold flex-shrink-0',
                                'bg-green-100 text-green-700' => $article->status === 'published',
                                'bg-yellow-100 text-yellow-700' => $article->status === 'draft',
                                'bg-gray-100 text-gray-600' => $article->status === 'archived',
                            ])>{{ $article->status }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 text-center py-8">{{ __('admin.no_articles_yet') }}</p>
                    @endforelse
                </div>
            </div>

            {{-- Latest users --}}
            <div class="bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden fade-up" style="animation-delay: 0.35s;">
                <div class="h-1 bg-gradient-to-r from-amber-400 via-red-600 to-amber-400"></div>
                <div class="p-5">
                    <div class="flex items-center justify-between mb-5">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <h2 class="font-display text-lg font-bold text-gray-900">{{ __('admin.latest_users') }}</h2>
                        </div>
                        <a href="#" class="text-xs text-red-600 hover:text-red-700 font-semibold transition flex items-center gap-1 group">
                            {{ __('admin.view_all') }}
                            <svg class="w-3 h-3 group-hover:translate-x-0.5 rtl:group-hover:-translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>

                    @forelse ($latestUsers as $user)
                        <div class="py-3 border-b border-gray-100 last:border-0 last:pb-0 flex items-center gap-3 group hover:bg-gray-50/50 -mx-2 px-2 rounded-lg transition">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center text-white font-bold text-sm flex-shrink-0 shadow-md shadow-red-300/40">
                                @if ($user->avatar)
                                    <img src="{{ Storage::url($user->avatar) }}" alt="{{ $user->firstname }}" class="w-full h-full object-cover rounded-full">
                                @else
                                    {{ mb_substr($user->firstname, 0, 1) }}{{ mb_substr($user->lastname, 0, 1) }}
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-sm font-semibold text-gray-900 truncate">{{ $user->firstname }} {{ $user->lastname }}</div>
                                <div class="text-[11px] text-gray-500 truncate">{{ $user->email }}</div>
                            </div>
                            @if ($user->role === 'admin')
                                <span class="text-[10px] px-2 py-0.5 rounded-full font-semibold bg-red-100 text-red-700 flex-shrink-0">{{ __('admin.role_admin') }}</span>
                            @else
                                <span class="text-[10px] px-2 py-0.5 rounded-full font-semibold bg-gray-100 text-gray-600 flex-shrink-0">{{ __('admin.role_user') }}</span>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 text-center py-8">{{ __('admin.no_users_yet') }}</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
