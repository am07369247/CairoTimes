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
            <a href="{{ route('admin.users.index') }}"
               class="relative bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden group hover:-translate-y-1 transition-all duration-200 fade-up">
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
                    <div class="mt-2 flex items-center justify-between gap-2">
                        <div class="text-xs text-gray-500 flex items-center gap-2">
                            <span class="inline-flex items-center gap-1 text-emerald-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                {{ number_format($stats['active_users']) }}
                            </span>
                            <span class="text-gray-300">·</span>
                            <span class="inline-flex items-center gap-1 text-red-500">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                {{ number_format($stats['suspended']) }}
                            </span>
                        </div>
                        <svg class="w-3.5 h-3.5 text-gray-300 group-hover:text-blue-600 group-hover:translate-x-0.5 rtl:group-hover:-translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
            </a>

            {{-- Articles --}}
            <a href="{{ route('admin.articles.index') }}"
               class="relative bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden group hover:-translate-y-1 transition-all duration-200 fade-up" style="animation-delay: 0.05s;">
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
                    <div class="mt-2 flex items-center justify-between gap-2">
                        <div class="text-xs text-gray-500 flex items-center gap-2">
                            <span class="inline-flex items-center gap-1 text-emerald-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                {{ number_format($stats['published']) }} {{ __('admin.stat_published') }}
                            </span>
                            <span class="text-gray-300">·</span>
                            <span class="inline-flex items-center gap-1 text-yellow-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span>
                                {{ number_format($stats['drafts']) }} {{ __('admin.stat_drafts') }}
                            </span>
                        </div>
                        <svg class="w-3.5 h-3.5 text-gray-300 group-hover:text-red-600 group-hover:translate-x-0.5 rtl:group-hover:-translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
            </a>

            {{-- Categories --}}
            <a href="{{ route('admin.categories.index') }}"
               class="relative bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden group hover:-translate-y-1 transition-all duration-200 fade-up" style="animation-delay: 0.1s;">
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
                    <div class="mt-2 flex items-center justify-between gap-2">
                        <div class="text-xs text-gray-500">{{ __('admin.content_sections') }}</div>
                        <svg class="w-3.5 h-3.5 text-gray-300 group-hover:text-amber-600 group-hover:translate-x-0.5 rtl:group-hover:-translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
            </a>

            {{-- Tags --}}
            <a href="{{ route('admin.tags.index') }}"
               class="relative bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden group hover:-translate-y-1 transition-all duration-200 fade-up" style="animation-delay: 0.15s;">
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
                    <div class="mt-2 flex items-center justify-between gap-2">
                        <div class="text-xs text-gray-500">{{ __('admin.topics_tracked') }}</div>
                        <svg class="w-3.5 h-3.5 text-gray-300 group-hover:text-emerald-600 group-hover:translate-x-0.5 rtl:group-hover:-translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
            </a>
        </div>

        {{-- ═══ SECONDARY STATS ═══ --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4 mb-6">

            {{-- Comments --}}
            <a href="{{ route('admin.comments.index') }}"
               class="bg-white/95 backdrop-blur rounded-2xl shadow-xl shadow-black/30 p-5 flex items-center gap-4 group hover:bg-white hover:-translate-y-0.5 transition-all duration-200 fade-up" style="animation-delay: 0.2s;">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500 to-purple-700 flex items-center justify-center text-white shadow-lg shadow-purple-500/30 flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="font-display text-3xl font-bold text-gray-900 leading-none">{{ number_format($stats['comments']) }}</div>
                    <div class="text-[10px] uppercase tracking-wider text-gray-500 mt-1.5">{{ __('admin.stat_comments') }}</div>
                </div>
                <svg class="w-4 h-4 text-gray-300 group-hover:text-purple-600 group-hover:translate-x-0.5 rtl:group-hover:-translate-x-0.5 transition flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            {{-- Reactions --}}
            <a href="{{ route('admin.reactions.index') }}"
               class="bg-white/95 backdrop-blur rounded-2xl shadow-xl shadow-black/30 p-5 flex items-center gap-4 group hover:bg-white hover:-translate-y-0.5 transition-all duration-200 fade-up" style="animation-delay: 0.25s;">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-pink-500 to-rose-700 flex items-center justify-center text-white shadow-lg shadow-pink-500/30 flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="font-display text-3xl font-bold text-gray-900 leading-none">{{ number_format($stats['reactions']) }}</div>
                    <div class="text-[10px] uppercase tracking-wider text-gray-500 mt-1.5">{{ __('admin.stat_reactions') }}</div>
                </div>
                <svg class="w-4 h-4 text-gray-300 group-hover:text-pink-600 group-hover:translate-x-0.5 rtl:group-hover:-translate-x-0.5 transition flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                </svg>
            </a>

            {{-- Bookmarks --}}
            <a href="{{ route('admin.bookmarks.index') }}"
               class="bg-white/95 backdrop-blur rounded-2xl shadow-xl shadow-black/30 p-5 flex items-center gap-4 group hover:bg-white hover:-translate-y-0.5 transition-all duration-200 fade-up" style="animation-delay: 0.3s;">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-500 to-orange-700 flex items-center justify-center text-white shadow-lg shadow-amber-500/30 flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="font-display text-3xl font-bold text-gray-900 leading-none">{{ number_format($stats['bookmarks']) }}</div>
                    <div class="text-[10px] uppercase tracking-wider text-gray-500 mt-1.5">{{ __('admin.stat_bookmarks') }}</div>
                </div>
                <div class="text-end flex-shrink-0">
                    <div class="text-[10px] text-gray-400">{{ number_format($stats['groups']) }}</div>
                    <div class="text-[10px] uppercase tracking-wider text-gray-400">{{ __('admin.bookmarks_groups') }}</div>
                </div>
            </a>

            {{-- Media --}}
            <a href="{{ route('admin.media.index') }}"
               class="bg-white/95 backdrop-blur rounded-2xl shadow-xl shadow-black/30 p-5 flex items-center gap-4 group hover:bg-white hover:-translate-y-0.5 transition-all duration-200 fade-up" style="animation-delay: 0.35s;">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-cyan-500 to-blue-700 flex items-center justify-center text-white shadow-lg shadow-cyan-500/30 flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="font-display text-3xl font-bold text-gray-900 leading-none">{{ number_format($stats['media']) }}</div>
                    <div class="text-[10px] uppercase tracking-wider text-gray-500 mt-1.5">{{ __('admin.stat_media') }}</div>
                </div>
                <div class="text-end flex-shrink-0">
                    <div class="text-[10px] text-gray-400">{{ $mediaSize }}</div>
                    <div class="text-[10px] uppercase tracking-wider text-gray-400">{{ __('admin.media_total_size') }}</div>
                </div>
            </a>
        </div>

        {{-- ═══ CHARTS — ROW 1 ═══ --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-4">

            {{-- Activity --}}
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden fade-up" style="animation-delay: 0.4s;">
                <div class="h-1 bg-gradient-to-r from-red-500 via-amber-500 to-emerald-500"></div>
                <div class="p-5">
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-lg bg-red-100 text-red-600 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 13h4l2 6 4-14 2 6h6"/>
                                </svg>
                            </div>
                            <h2 class="font-display text-lg font-bold text-gray-900">{{ __('admin.chart_activity') }}</h2>
                        </div>
                    </div>
                    <div class="h-72">
                        <canvas id="activityChart"></canvas>
                    </div>
                </div>
            </div>

            {{-- Articles by status --}}
            <div class="bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden fade-up" style="animation-delay: 0.45s;">
                <div class="h-1 bg-gradient-to-r from-emerald-400 via-amber-500 to-gray-400"></div>
                <div class="p-5">
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                                </svg>
                            </div>
                            <h2 class="font-display text-lg font-bold text-gray-900">{{ __('admin.chart_articles_status') }}</h2>
                        </div>
                        <a href="{{ route('admin.articles.index') }}" class="text-[11px] text-red-600 hover:text-red-700 font-semibold transition">{{ __('admin.manage') }}</a>
                    </div>
                    <div class="h-72 relative">
                        <canvas id="statusChart"></canvas>
                        @if ($stats['articles'] === 0)
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                <span class="text-xs text-gray-400">{{ __('admin.chart_no_data') }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══ CHARTS — ROW 2 ═══ --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">

            {{-- Reactions breakdown --}}
            <div class="bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden fade-up" style="animation-delay: 0.5s;">
                <div class="h-1 bg-gradient-to-r from-pink-400 via-rose-600 to-pink-400"></div>
                <div class="p-5">
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <h2 class="font-display text-base font-bold text-gray-900">{{ __('admin.chart_reactions') }}</h2>
                        <a href="{{ route('admin.reactions.index') }}" class="text-[11px] text-red-600 hover:text-red-700 font-semibold transition">{{ __('admin.manage') }}</a>
                    </div>
                    <div class="h-64 relative">
                        <canvas id="reactionsChart"></canvas>
                        @if ($stats['reactions'] === 0)
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                <span class="text-xs text-gray-400">{{ __('admin.chart_no_data') }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Top categories --}}
            <div class="bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden fade-up" style="animation-delay: 0.55s;">
                <div class="h-1 bg-gradient-to-r from-amber-400 via-amber-600 to-amber-400"></div>
                <div class="p-5">
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <h2 class="font-display text-base font-bold text-gray-900">{{ __('admin.chart_top_categories') }}</h2>
                        <a href="{{ route('admin.categories.index') }}" class="text-[11px] text-red-600 hover:text-red-700 font-semibold transition">{{ __('admin.manage') }}</a>
                    </div>
                    @if ($topCategories->isEmpty())
                        <div class="h-64 flex items-center justify-center text-sm text-gray-400">{{ __('admin.chart_no_data') }}</div>
                    @else
                        <div class="h-64">
                            <canvas id="categoriesChart"></canvas>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Top tags --}}
            <div class="bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden fade-up" style="animation-delay: 0.6s;">
                <div class="h-1 bg-gradient-to-r from-emerald-400 via-emerald-600 to-emerald-400"></div>
                <div class="p-5">
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <h2 class="font-display text-base font-bold text-gray-900">{{ __('admin.chart_top_tags') }}</h2>
                        <a href="{{ route('admin.tags.index') }}" class="text-[11px] text-red-600 hover:text-red-700 font-semibold transition">{{ __('admin.manage') }}</a>
                    </div>
                    @if ($topTags->isEmpty())
                        <div class="h-64 flex items-center justify-center text-sm text-gray-400">{{ __('admin.chart_no_data') }}</div>
                    @else
                        <div class="h-64">
                            <canvas id="tagsChart"></canvas>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Top authors --}}
            <div class="bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden fade-up" style="animation-delay: 0.65s;">
                <div class="h-1 bg-gradient-to-r from-blue-400 via-blue-600 to-blue-400"></div>
                <div class="p-5">
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <h2 class="font-display text-base font-bold text-gray-900">{{ __('admin.chart_top_authors') }}</h2>
                        <a href="{{ route('admin.users.index') }}" class="text-[11px] text-red-600 hover:text-red-700 font-semibold transition">{{ __('admin.manage') }}</a>
                    </div>
                    @if ($topAuthors->isEmpty())
                        <div class="h-64 flex items-center justify-center text-sm text-gray-400">{{ __('admin.chart_no_data') }}</div>
                    @else
                        <div class="h-64">
                            <canvas id="authorsChart"></canvas>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ═══ TWO-COLUMN LISTS ═══ --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

            {{-- Latest articles --}}
            <div class="bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden fade-up" style="animation-delay: 0.7s;">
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
                        <a href="{{ route('admin.articles.index') }}" class="text-xs text-red-600 hover:text-red-700 font-semibold transition flex items-center gap-1 group">
                            {{ __('admin.view_all') }}
                            <svg class="w-3 h-3 group-hover:translate-x-0.5 rtl:group-hover:-translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>

                    @forelse ($latestArticles as $article)
                        <a href="{{ route('articles.show', $article) }}" target="_blank" rel="noopener"
                           class="py-3 border-b border-gray-100 last:border-0 last:pb-0 flex items-start gap-3 group hover:bg-gray-50/50 -mx-2 px-2 rounded-lg transition">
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
                            ])>{{ __('admin.status_' . $article->status) }}</span>
                        </a>
                    @empty
                        <p class="text-sm text-gray-500 text-center py-8">{{ __('admin.no_articles_yet') }}</p>
                    @endforelse
                </div>
            </div>

            {{-- Latest users --}}
            <div class="bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden fade-up" style="animation-delay: 0.75s;">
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
                        <a href="{{ route('admin.users.index') }}" class="text-xs text-red-600 hover:text-red-700 font-semibold transition flex items-center gap-1 group">
                            {{ __('admin.view_all') }}
                            <svg class="w-3 h-3 group-hover:translate-x-0.5 rtl:group-hover:-translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>

                    @forelse ($latestUsers as $user)
                        <a href="{{ route('authors.show', $user) }}" target="_blank" rel="noopener"
                           class="py-3 border-b border-gray-100 last:border-0 last:pb-0 flex items-center gap-3 group hover:bg-gray-50/50 -mx-2 px-2 rounded-lg transition">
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
                        </a>
                    @empty
                        <p class="text-sm text-gray-500 text-center py-8">{{ __('admin.no_users_yet') }}</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- ═══ CHART.JS ═══ --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        (() => {
            'use strict';

            if (typeof Chart === 'undefined') {
                return;
            }

            Chart.defaults.font.family = "'Cairo', system-ui, sans-serif";
            Chart.defaults.font.size = 11;
            Chart.defaults.color = '#71717a';

            const colors = {
                red: '#f43f5e',
                amber: '#ec4899',
                emerald: '#34d399',
                blue: '#60a5fa',
                purple: '#8b5cf6',
                pink: '#ec4899',
                gray: '#71717a',
            };

            const tooltip = {
                backgroundColor: '#14141b',
                titleColor: '#f4f4f5',
                bodyColor: '#a1a1aa',
                padding: 10,
                cornerRadius: 8,
                boxPadding: 4,
                usePointStyle: true,
            };

            const legend = {
                position: 'bottom',
                labels: {
                    usePointStyle: true,
                    pointStyle: 'circle',
                    boxWidth: 6,
                    boxHeight: 6,
                    padding: 16,
                },
            };

            const percentage = (ctx, value) => {
                const total = ctx.dataset.data.reduce((sum, current) => sum + current, 0);
                const percent = total > 0 ? Math.round((value / total) * 100) : 0;

                return ` ${percent}%`;
            };

            const activity = @json($activity);
            const activityCanvas = document.getElementById('activityChart');

            if (activityCanvas) {
                const ctx = activityCanvas.getContext('2d');

                const area = (color) => {
                    const gradient = ctx.createLinearGradient(0, 0, 0, 320);
                    gradient.addColorStop(0, color + '33');
                    gradient.addColorStop(1, color + '00');

                    return gradient;
                };

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: activity.labels,
                        datasets: [
                            {
                                label: @json(__('admin.stat_articles')),
                                data: activity.articles,
                                borderColor: colors.red,
                                backgroundColor: area(colors.red),
                                fill: true,
                                tension: 0.4,
                                borderWidth: 2,
                                pointRadius: 0,
                                pointHoverRadius: 4,
                                pointHoverBackgroundColor: colors.red,
                            },
                            {
                                label: @json(__('admin.stat_comments')),
                                data: activity.comments,
                                borderColor: colors.purple,
                                backgroundColor: area(colors.purple),
                                fill: true,
                                tension: 0.4,
                                borderWidth: 2,
                                pointRadius: 0,
                                pointHoverRadius: 4,
                                pointHoverBackgroundColor: colors.purple,
                            },
                            {
                                label: @json(__('admin.stat_reactions')),
                                data: activity.reactions,
                                borderColor: colors.pink,
                                backgroundColor: area(colors.pink),
                                fill: true,
                                tension: 0.4,
                                borderWidth: 2,
                                pointRadius: 0,
                                pointHoverRadius: 4,
                                pointHoverBackgroundColor: colors.pink,
                            },
                            {
                                label: @json(__('admin.stat_bookmarks')),
                                data: activity.bookmarks,
                                borderColor: colors.amber,
                                backgroundColor: area(colors.amber),
                                fill: true,
                                tension: 0.4,
                                borderWidth: 2,
                                pointRadius: 0,
                                pointHoverRadius: 4,
                                pointHoverBackgroundColor: colors.amber,
                            },
                            {
                                label: @json(__('admin.chart_new_users')),
                                data: activity.users,
                                borderColor: colors.blue,
                                backgroundColor: area(colors.blue),
                                fill: true,
                                tension: 0.4,
                                borderWidth: 2,
                                pointRadius: 0,
                                pointHoverRadius: 4,
                                pointHoverBackgroundColor: colors.blue,
                            },
                        ],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend,
                            tooltip,
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { maxRotation: 0, autoSkip: true, maxTicksLimit: 7 },
                            },
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 },
                                grid: { color: 'rgba(255, 255, 255, 0.06)' },
                                border: { display: false },
                            },
                        },
                    },
                });
            }

            const doughnut = (id, labels, values, palette) => {
                const canvas = document.getElementById(id);

                if (!canvas) {
                    return;
                }

                const empty = values.every((value) => value === 0);

                new Chart(canvas, {
                    type: 'doughnut',
                    data: {
                        labels: empty ? [@json(__('admin.chart_no_data'))] : labels,
                        datasets: [{
                            data: empty ? [1] : values,
                            backgroundColor: empty ? ['#26262f'] : palette,
                            borderWidth: 0,
                            hoverOffset: empty ? 0 : 6,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '66%',
                        plugins: {
                            legend: { ...legend, display: !empty },
                            tooltip: {
                                ...tooltip,
                                enabled: !empty,
                                callbacks: {
                                    label: (ctx) => ` ${ctx.label}: ${ctx.parsed}${percentage(ctx, ctx.parsed)}`,
                                },
                            },
                        },
                    },
                });
            };

            const statusData = @json($articlesByStatus);
            const reactionsData = @json($reactionsByType);

            doughnut(
                'statusChart',
                [@json(__('admin.status_published')), @json(__('admin.status_draft')), @json(__('admin.status_archived'))],
                Object.values(statusData),
                [colors.emerald, colors.amber, colors.gray],
            );

            doughnut(
                'reactionsChart',
                [@json(__('reactions.like')), @json(__('reactions.love')), @json(__('reactions.laugh')), @json(__('reactions.wow')), @json(__('reactions.sad')), @json(__('reactions.angry'))],
                Object.values(reactionsData),
                [colors.blue, colors.pink, colors.amber, colors.purple, colors.gray, colors.red],
            );

            const barChart = (id, rows, color) => {
                const canvas = document.getElementById(id);

                if (!canvas) {
                    return;
                }

                new Chart(canvas, {
                    type: 'bar',
                    data: {
                        labels: rows.map((row) => row.name),
                        datasets: [{
                            data: rows.map((row) => row.total),
                            backgroundColor: color + 'cc',
                            hoverBackgroundColor: color,
                            borderRadius: 6,
                            borderSkipped: false,
                            maxBarThickness: 18,
                        }],
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip,
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: { precision: 0 },
                                grid: { color: 'rgba(255, 255, 255, 0.06)' },
                                border: { display: false },
                            },
                            y: {
                                grid: { display: false },
                                ticks: {
                                    callback(value) {
                                        const label = this.getLabelForValue(value);

                                        return label.length > 18 ? label.slice(0, 17) + '…' : label;
                                    },
                                },
                            },
                        },
                    },
                });
            };

            barChart('categoriesChart', @json($topCategories), colors.amber);
            barChart('tagsChart', @json($topTags), colors.emerald);
            barChart('authorsChart', @json($topAuthors), colors.blue);
        })();
    </script>
@endsection
