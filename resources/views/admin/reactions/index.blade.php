@extends('layouts.admin')

@section('title', __('admin.reactions_title') . ' — CairoTimes')

@section('content')
    <div class="max-w-6xl mx-auto">

        <div class="mb-6">
            <h1 class="font-display text-3xl font-bold text-amber-50">{{ __('admin.reactions_title') }}</h1>
            <p class="mt-1 text-sm text-amber-200/60">{{ __('admin.reactions_subtitle') }}</p>
        </div>

        {{-- Stats: total + 6 types --}}
        <div class="grid grid-cols-2 md:grid-cols-7 gap-3 mb-6">
            <div class="bg-white rounded-xl p-4 shadow-lg">
                <div class="text-[10px] uppercase tracking-wider text-gray-500">{{ __('admin.reactions_total') }}</div>
                <div class="text-2xl font-bold text-gray-900">{{ number_format($stats['total']) }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 shadow-lg">
                <div class="text-[10px] uppercase tracking-wider text-gray-500">👍 {{ __('reactions.like') }}</div>
                <div class="text-2xl font-bold text-blue-600">{{ number_format($stats['like']) }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 shadow-lg">
                <div class="text-[10px] uppercase tracking-wider text-gray-500">❤️ {{ __('reactions.love') }}</div>
                <div class="text-2xl font-bold text-red-600">{{ number_format($stats['love']) }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 shadow-lg">
                <div class="text-[10px] uppercase tracking-wider text-gray-500">😂 {{ __('reactions.laugh') }}</div>
                <div class="text-2xl font-bold text-yellow-600">{{ number_format($stats['laugh']) }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 shadow-lg">
                <div class="text-[10px] uppercase tracking-wider text-gray-500">😮 {{ __('reactions.wow') }}</div>
                <div class="text-2xl font-bold text-amber-600">{{ number_format($stats['wow']) }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 shadow-lg">
                <div class="text-[10px] uppercase tracking-wider text-gray-500">😢 {{ __('reactions.sad') }}</div>
                <div class="text-2xl font-bold text-indigo-600">{{ number_format($stats['sad']) }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 shadow-lg">
                <div class="text-[10px] uppercase tracking-wider text-gray-500">😠 {{ __('reactions.angry') }}</div>
                <div class="text-2xl font-bold text-red-700">{{ number_format($stats['angry']) }}</div>
            </div>
        </div>

        {{-- Filters --}}
        <form method="GET" class="bg-white/95 rounded-xl p-4 shadow-lg mb-6 flex flex-wrap gap-3">
            <select name="type" class="px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900">
                <option value="">{{ __('admin.reactions_all_types') }}</option>
                <option value="like" @selected(request('type') === 'like')>👍 {{ __('reactions.like') }}</option>
                <option value="love" @selected(request('type') === 'love')>❤️ {{ __('reactions.love') }}</option>
                <option value="laugh" @selected(request('type') === 'laugh')>😂 {{ __('reactions.laugh') }}</option>
                <option value="wow" @selected(request('type') === 'wow')>😮 {{ __('reactions.wow') }}</option>
                <option value="sad" @selected(request('type') === 'sad')>😢 {{ __('reactions.sad') }}</option>
                <option value="angry" @selected(request('type') === 'angry')>😠 {{ __('reactions.angry') }}</option>
            </select>

            <select name="article" class="px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900 max-w-[250px]">
                <option value="">{{ __('admin.all_articles') }}</option>
                @foreach ($articles as $article)
                    <option value="{{ $article->id }}" @selected(request('article') == $article->id)>
                        {{ Str::limit($article->title, 40) }}
                    </option>
                @endforeach
            </select>

            <select name="user" class="px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900">
                <option value="">{{ __('admin.all_users') }}</option>
                @foreach ($users as $reacter)
                    <option value="{{ $reacter->id }}" @selected(request('user') == $reacter->id)>
                        {{ $reacter->firstname }} {{ $reacter->lastname }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg">
                {{ __('admin.filter') }}
            </button>

            @if (request()->hasAny(['type', 'article', 'user']))
                <a href="{{ route('admin.reactions.index') }}"
                   class="px-4 py-2 text-sm text-gray-600 hover:text-red-600 font-semibold">
                    {{ __('admin.clear_filters') }}
                </a>
            @endif
        </form>

        {{-- Reactions list --}}
        <div class="bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden">
            <div class="h-1 bg-gradient-to-r from-amber-400 via-red-600 to-amber-400"></div>

            @if ($reactions->isEmpty())
                <div class="p-12 text-center text-gray-500">
                    <p>{{ __('admin.no_reactions') }}</p>
                </div>
            @else
                <div class="divide-y divide-gray-100">
                    @foreach ($reactions as $reaction)
                        <div class="p-4 hover:bg-gray-50 transition flex items-center gap-3">
                            {{-- Avatar --}}
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center text-white font-bold text-xs flex-shrink-0">
                                {{ mb_substr($reaction->user->firstname, 0, 1) }}{{ mb_substr($reaction->user->lastname, 0, 1) }}
                            </div>

                            {{-- Info --}}
                            <div class="flex-1 min-w-0">
                                <div class="text-xs text-gray-500 flex items-center gap-2 flex-wrap">
                                    <a href="{{ route('authors.show', $reaction->user) }}" target="_blank"
                                       class="font-semibold text-gray-900 hover:text-red-700 transition">
                                        {{ $reaction->user->firstname }} {{ $reaction->user->lastname }}
                                    </a>
                                    <span>·</span>
                                    <span class="text-base">{{ $reaction->type->emoji() }}</span>
                                    <span class="font-semibold text-gray-700">{{ $reaction->type->label() }}</span>
                                    <span>·</span>
                                    <span>{{ __('admin.on') }}</span>
                                    <a href="{{ route('articles.show', $reaction->article) }}" target="_blank"
                                       title="{{ $reaction->article->title }}"
                                       class="text-red-600 hover:underline truncate max-w-[250px]">
                                        {{ Str::limit($reaction->article->title, 40) }}
                                    </a>
                                    <span>·</span>
                                    <span>{{ $reaction->created_at->diffForHumans() }}</span>
                                </div>
                            </div>

                            {{-- View links --}}
                            <div class="flex items-center gap-2 flex-shrink-0">
                                <a href="{{ route('articles.show', $reaction->article) }}" target="_blank"
                                   class="text-xs text-gray-500 hover:text-red-600 font-semibold">
                                    {{ __('admin.view') }}
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="p-4 bg-gray-50 border-t border-gray-100">
                    {{ $reactions->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
