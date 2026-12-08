@extends('layouts.admin')

@section('title', __('admin.media_title') . ' — CairoTimes')

@section('content')
    <div class="max-w-6xl mx-auto">

        <div class="mb-6">
            <h1 class="font-display text-3xl font-bold text-amber-50">{{ __('admin.media_title') }}</h1>
            <p class="mt-1 text-sm text-amber-200/60">{{ __('admin.media_subtitle') }}</p>
        </div>

        @if (session('status'))
            <div class="mb-4 bg-green-50 border-l-4 border-green-600 text-green-800 p-3 rounded-lg text-sm">
                {{ session('status') }}
            </div>
        @endif

        {{-- Stats --}}
        <div class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-6">
            <div class="bg-white rounded-xl p-4 shadow-lg">
                <div class="text-[10px] uppercase tracking-wider text-gray-500">{{ __('admin.media_total') }}</div>
                <div class="text-2xl font-bold text-gray-900">{{ number_format($stats['total']) }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 shadow-lg">
                <div class="text-[10px] uppercase tracking-wider text-gray-500">{{ __('admin.media_images') }}</div>
                <div class="text-2xl font-bold text-blue-600">{{ number_format($stats['images']) }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 shadow-lg">
                <div class="text-[10px] uppercase tracking-wider text-gray-500">{{ __('admin.media_videos') }}</div>
                <div class="text-2xl font-bold text-red-600">{{ number_format($stats['videos']) }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 shadow-lg">
                <div class="text-[10px] uppercase tracking-wider text-gray-500">{{ __('admin.media_audio') }}</div>
                <div class="text-2xl font-bold text-amber-600">{{ number_format($stats['audio']) }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 shadow-lg">
                <div class="text-[10px] uppercase tracking-wider text-gray-500">{{ __('admin.media_total_size') }}</div>
                <div class="text-2xl font-bold text-gray-900">
                    {{ number_format($stats['total_size'] / 1048576, 1) }} MB
                </div>
            </div>
        </div>

        {{-- Filters --}}
        <form method="GET" class="bg-white/95 rounded-xl p-4 shadow-lg mb-6 flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="{{ __('admin.media_search_placeholder') }}"
                   class="flex-1 min-w-[200px] px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900">

            <select name="type" class="px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900">
                <option value="">{{ __('admin.media_all_types') }}</option>
                <option value="image" @selected(request('type') === 'image')>{{ __('admin.media_images') }}</option>
                <option value="video" @selected(request('type') === 'video')>{{ __('admin.media_videos') }}</option>
                <option value="audio" @selected(request('type') === 'audio')>{{ __('admin.media_audio') }}</option>
            </select>

            <select name="user" class="px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900">
                <option value="">{{ __('admin.media_all_uploaders') }}</option>
                @foreach ($users as $uploader)
                    <option value="{{ $uploader->id }}" @selected(request('user') == $uploader->id)>
                        {{ $uploader->firstname }} {{ $uploader->lastname }}
                    </option>
                @endforeach
            </select>

            <select name="article" class="px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900 max-w-[250px]">
                <option value="">{{ __('admin.media_all_articles') }}</option>
                @foreach ($articles as $article)
                    <option value="{{ $article->id }}" @selected(request('article') == $article->id)>
                        {{ Str::limit($article->title, 40) }}
                    </option>
                @endforeach
            </select>

            <button type="submit"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg">
                {{ __('admin.filter') }}
            </button>

            <a href="{{ route('admin.media.export', request()->query()) }}"
            class="inline-flex items-center gap-1.5 px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                {{ __('admin.export_csv') }}
            </a>

            @if (request()->hasAny(['search', 'type', 'user', 'article']))
                <a href="{{ route('admin.media.index') }}"
                   class="px-4 py-2 text-sm text-gray-600 hover:text-red-600 font-semibold">
                    {{ __('admin.clear_filters') }}
                </a>
            @endif
        </form>

        @if ($media->isEmpty())
            <div class="text-center py-16 bg-white/5 rounded-2xl backdrop-blur">
                <svg class="w-16 h-16 mx-auto text-amber-200/30 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <p class="text-amber-100/60">{{ __('admin.media_empty') }}</p>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach ($media as $item)
                    <div class="bg-white rounded-xl overflow-hidden shadow-lg group relative">
                        <div class="aspect-square bg-gray-100 relative">
                            @if ($item->type === 'image')
                                <img src="{{ Storage::disk($item->disk)->url($item->path) }}"
                                     alt="{{ $item->original_name }}"
                                     class="w-full h-full object-cover">
                            @elseif ($item->type === 'video')
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-red-500 to-red-700 text-white">
                                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </div>
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-amber-500 to-orange-600 text-white">
                                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2z"/></svg>
                                </div>
                            @endif

                            {{-- Overlay stays inside the image area so it never blocks the author/article links --}}
                            <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition flex items-center justify-center gap-2 pointer-events-none group-hover:pointer-events-auto">
                                <a href="{{ Storage::disk($item->disk)->url($item->path) }}"
                                   target="_blank"
                                   class="px-3 py-1.5 bg-white/20 hover:bg-white/30 text-white text-xs rounded-lg backdrop-blur">
                                    {{ __('admin.media_view') }}
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.media.destroy', $item) }}"
                                      onsubmit="return confirm('{{ __('admin.media_confirm_delete') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1.5 bg-red-600/80 hover:bg-red-600 text-white text-xs rounded-lg">
                                        {{ __('admin.media_delete') }}
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="p-2">
                            <p class="text-[11px] font-semibold text-gray-900 truncate" title="{{ $item->original_name }}">
                                {{ $item->original_name }}
                            </p>
                            <p class="text-[10px] text-gray-500">
                                {{ number_format($item->size / 1024, 0) }} KB
                            </p>

                            @if ($item->article)
                                <dl class="mt-2 pt-2 border-t border-gray-100 space-y-1.5">
                                    <div class="flex items-baseline gap-1 text-[11px] leading-tight">
                                        <dt class="shrink-0 font-semibold text-gray-500">
                                            {{ __('admin.media_author') }}:
                                        </dt>
                                        <dd class="min-w-0 flex-1">
                                            @if ($item->article->author)
                                                <a href="{{ route('authors.show', $item->article->author) }}"
                                                   class="block truncate font-bold text-gray-900 hover:text-red-600 hover:underline"
                                                   title="{{ $item->article->author->firstname }} {{ $item->article->author->lastname }}">
                                                    {{ $item->article->author->firstname }} {{ $item->article->author->lastname }}
                                                </a>
                                            @else
                                                <span class="block truncate font-bold text-gray-500">
                                                    {{ __('admin.media_unknown_author') }}
                                                </span>
                                            @endif
                                        </dd>
                                    </div>

                                    <div class="flex items-baseline gap-1 text-[11px] leading-tight">
                                        <dt class="shrink-0 font-semibold text-gray-500">
                                            {{ __('admin.media_article') }}:
                                        </dt>
                                        <dd class="min-w-0 flex-1">
                                            <a href="{{ route('articles.show', $item->article) }}"
                                               class="block truncate font-bold text-gray-900 hover:text-red-600 hover:underline"
                                               title="{{ $item->article->title }}">
                                                {{ $item->article->title }}
                                            </a>
                                        </dd>
                                    </div>
                                </dl>
                            @else
                                <p class="mt-2 pt-2 border-t border-gray-100 text-[10px] text-yellow-600">
                                    {{ __('admin.media_unattached') }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $media->links() }}
            </div>
        @endif
    </div>
@endsection
