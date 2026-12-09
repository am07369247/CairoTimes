@extends('layouts.admin')

@section('title', __('admin.bookmarks_title') . ' — CairoTimes')

@section('content')
    <div class="max-w-6xl mx-auto">

        <div class="mb-6">
            <h1 class="font-display text-3xl font-bold text-amber-50">{{ __('admin.bookmarks_title') }}</h1>
            <p class="mt-1 text-sm text-amber-200/60">{{ __('admin.bookmarks_subtitle') }}</p>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
            <div class="bg-white rounded-xl p-4 shadow-lg">
                <div class="text-[10px] uppercase tracking-wider text-gray-500">{{ __('admin.bookmarks_total') }}</div>
                <div class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_bookmarks']) }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 shadow-lg">
                <div class="text-[10px] uppercase tracking-wider text-gray-500">{{ __('admin.bookmarks_groups') }}</div>
                <div class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_groups']) }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 shadow-lg">
                <div class="text-[10px] uppercase tracking-wider text-gray-500">{{ __('admin.bookmarks_uncategorized') }}</div>
                <div class="text-2xl font-bold text-amber-600">{{ number_format($stats['uncategorized']) }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 shadow-lg">
                <div class="text-[10px] uppercase tracking-wider text-gray-500">{{ __('admin.bookmarks_users') }}</div>
                <div class="text-2xl font-bold text-gray-900">{{ number_format($stats['users_with_bookmarks']) }}</div>
            </div>
        </div>

        {{-- Two columns: Top articles + Top users --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

            {{-- Top saved articles --}}
            <div class="bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden">
                <div class="h-1 bg-gradient-to-r from-amber-400 via-red-600 to-amber-400"></div>
                <div class="p-5">
                    <h2 class="font-display text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                        </svg>
                        {{ __('admin.bookmarks_top_articles') }}
                    </h2>

                    @if ($topArticles->isEmpty())
                        <p class="text-sm text-gray-500">{{ __('admin.no_bookmarks') }}</p>
                    @else
                        <div class="space-y-2">
                            @foreach ($topArticles as $index => $article)
                                <a href="{{ route('articles.show', $article) }}" target="_blank"
                                   class="flex items-center gap-3 py-2 border-b border-gray-100 last:border-0 group hover:bg-gray-50/50 -mx-1 px-1 rounded">
                                    <div @class([
                                        'w-6 h-6 rounded-lg flex items-center justify-center text-xs font-bold flex-shrink-0',
                                        'bg-gradient-to-br from-amber-400 to-amber-600 text-white' => $index === 0,
                                        'bg-gradient-to-br from-gray-300 to-gray-400 text-white' => $index === 1,
                                        'bg-gradient-to-br from-orange-400 to-orange-600 text-white' => $index === 2,
                                        'bg-gray-100 text-gray-500' => $index > 2,
                                    ])>
                                        {{ $index + 1 }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-sm font-semibold text-gray-900 group-hover:text-red-700 transition truncate" title="{{ $article->title }}">
                                            {{ $article->title }}
                                        </div>
                                        <div class="text-[11px] text-gray-500">
                                            {{ $article->author->firstname ?? '—' }} · {{ $article->bookmarks_count }} {{ __('admin.bookmarks_label') }}
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Top users by bookmarks --}}
            <div class="bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden">
                <div class="h-1 bg-gradient-to-r from-amber-400 via-red-600 to-amber-400"></div>
                <div class="p-5">
                    <h2 class="font-display text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        {{ __('admin.bookmarks_top_users') }}
                    </h2>

                    @if ($topUsers->isEmpty())
                        <p class="text-sm text-gray-500">{{ __('admin.no_bookmarks') }}</p>
                    @else
                        <div class="space-y-2">
                            @foreach ($topUsers as $user)
                                <a href="{{ route('authors.show', $user) }}" target="_blank"
                                   class="flex items-center gap-3 py-2 border-b border-gray-100 last:border-0 group hover:bg-gray-50/50 -mx-1 px-1 rounded">
                                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center text-white font-bold text-xs flex-shrink-0">
                                        {{ mb_substr($user->firstname, 0, 1) }}{{ mb_substr($user->lastname, 0, 1) }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-sm font-semibold text-gray-900 group-hover:text-red-700 transition truncate" title="{{ $user->firstname }} {{ $user->lastname }}">
                                            {{ $user->firstname }} {{ $user->lastname }}
                                        </div>
                                        <div class="text-[11px] text-gray-500">
                                            {{ $user->bookmarks_count }} {{ __('admin.bookmarks_label') }}
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
