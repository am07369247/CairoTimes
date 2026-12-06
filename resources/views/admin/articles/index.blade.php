@extends('layouts.admin')

@section('title', __('admin.articles_title') . ' — CairoTimes')

@section('content')
    <div class="max-w-6xl mx-auto">

        {{-- Header --}}
        <div class="mb-6">
            <h1 class="font-display text-3xl font-bold text-amber-50">{{ __('admin.articles_title') }}</h1>
            <p class="mt-1 text-sm text-amber-200/60">{{ __('admin.articles_subtitle') }}</p>
        </div>

        {{-- Flash --}}
        @if (session('status'))
            <div class="mb-4 bg-green-50 border-l-4 border-green-600 text-green-800 p-3 rounded-lg text-sm">
                {{ session('status') }}
            </div>
        @endif

        {{-- Filters --}}
        <form method="GET" class="bg-white/95 rounded-xl p-4 shadow-lg mb-6 flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="{{ __('admin.search_articles') }}"
                   class="flex-1 min-w-[200px] px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900">

            <select name="status" class="px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900">
                <option value="">{{ __('admin.all_status') }}</option>
                <option value="published" @selected(request('status') === 'published')>{{ __('articles.status_published') }}</option>
                <option value="draft" @selected(request('status') === 'draft')>{{ __('articles.status_draft') }}</option>
                <option value="archived" @selected(request('status') === 'archived')>{{ __('articles.status_archived') }}</option>
            </select>

            <select name="category" class="px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900">
                <option value="">{{ __('admin.all_categories') }}</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>

            <select name="tag" class="px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900">
                <option value="">{{ __('admin.all_tags') }}</option>
                @foreach ($tags as $tag)
                    <option value="{{ $tag->id }}" @selected(request('tag') == $tag->id)>
                        #{{ $tag->name }}
                    </option>
                @endforeach
            </select>

            <select name="author" class="px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900">
                <option value="">{{ __('admin.all_authors') }}</option>
                @foreach ($authors as $author)
                    <option value="{{ $author->id }}" @selected(request('author') == $author->id)>
                        {{ $author->firstname }} {{ $author->lastname }}
                    </option>
                @endforeach
            </select>

            <button type="submit"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg">
                {{ __('admin.filter') }}
            </button>

            @if (request()->hasAny(['search', 'status', 'category', 'tag', 'author']))
                <a href="{{ route('admin.articles.index') }}"
                   class="px-4 py-2 text-sm text-gray-600 hover:text-red-600 font-semibold">
                    {{ __('admin.clear_filters') }}
                </a>
            @endif
        </form>

        {{-- Article list --}}
        <div class="bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden">
            <div class="h-1 bg-gradient-to-r from-amber-400 via-red-600 to-amber-400"></div>

            @if ($articles->isEmpty())
                <div class="p-12 text-center text-gray-500">
                    <p>{{ __('admin.no_articles') }}</p>
                </div>
            @else
                <div class="divide-y divide-gray-100">
                    @foreach ($articles as $article)
                        <div class="p-4 hover:bg-gray-50 transition flex items-center gap-4">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1 flex-wrap">
                                    <a href="{{ route('articles.show', $article) }}"
                                       target="_blank"
                                       class="text-sm font-semibold text-gray-900 hover:text-red-700 truncate">
                                        {{ $article->title }}
                                    </a>
                                    <span @class([
                                        'text-[10px] px-2 py-0.5 rounded-full font-semibold flex-shrink-0',
                                        'bg-green-100 text-green-700' => $article->status === 'published',
                                        'bg-yellow-100 text-yellow-700' => $article->status === 'draft',
                                        'bg-gray-100 text-gray-600' => $article->status === 'archived',
                                    ])>
                                        {{ __('articles.status_' . $article->status) }}
                                    </span>
                                </div>

                                <div class="text-xs text-gray-500 flex items-center gap-2 flex-wrap">
                                    <span>{{ $article->author->firstname }} {{ $article->author->lastname }}</span>
                                    @if ($article->category)
                                        <span>·</span>
                                        <span>{{ $article->category->name }}</span>
                                    @endif
                                    <span>·</span>
                                    <span>{{ $article->created_at->diffForHumans() }}</span>
                                </div>
                            </div>

                            <a href="{{ route('articles.edit', $article) }}"
                               class="text-xs text-gray-500 hover:text-red-600 font-semibold flex-shrink-0">
                                {{ __('admin.edit') }}
                            </a>

                            <form method="POST"
                                  action="{{ route('admin.articles.destroy', $article) }}"
                                  onsubmit="return confirm('{{ __('admin.confirm_delete_article') }}')"
                                  class="flex-shrink-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-500 hover:text-red-700">
                                    {{ __('admin.delete') }}
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>

                <div class="p-4 bg-gray-50 border-t border-gray-100">
                    {{ $articles->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
