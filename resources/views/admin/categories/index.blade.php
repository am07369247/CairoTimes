@extends('layouts.admin')

@section('title', __('admin.categories_title') . ' — CairoTimes')

@section('content')
    <div class="w-full max-w-3xl fade-up">

        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="font-display text-3xl font-bold text-amber-50">{{ __('admin.categories_title') }}</h1>
                <p class="mt-1 text-sm text-amber-200/60">{{ __('admin.categories_subtitle') }}</p>
            </div>
            <a href="{{ route('admin.categories.create') }}"
               class="bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-semibold px-4 py-2.5 rounded-lg shadow-lg shadow-red-500/30 transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                {{ __('admin.new_category') }}
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-2xl shadow-black/60 ring-1 ring-amber-200/20 overflow-hidden">
            <div class="h-1 bg-gradient-to-r from-amber-400 via-red-600 to-amber-400"></div>

            @if (session('status'))
                <div class="m-4 bg-green-50 border-l-4 border-green-600 text-green-800 p-3 rounded-lg text-sm">
                    {{ session('status') }}
                </div>
            @endif

            @if ($categories->isEmpty())
                <div class="p-12 text-center text-gray-500">
                    <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    <p>{{ __('admin.no_categories') }}</p>
                </div>
            @else
                <div class="divide-y divide-gray-100">
                    @foreach ($categories as $category)
                        <div class="flex items-center justify-between p-4 hover:bg-gray-50 transition">
                            <div class="flex items-center gap-3 min-w-0 flex-1">
                                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center text-white flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <div class="font-semibold text-gray-900 truncate">{{ $category->name }}</div>
                                    <div class="text-xs text-gray-500 mt-0.5 flex items-center gap-2">
                                        <span>{{ $category->articles_count }} {{ __('admin.articles') }}</span>
                                        <span class="text-gray-300">·</span>
                                        <span class="font-mono">/{{ $category->slug }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-1">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   class="p-2 text-gray-400 hover:text-red-600 transition" title="{{ __('admin.edit') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                      onsubmit="return confirm('{{ __('admin.confirm_delete_category') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-red-600 transition" title="{{ __('admin.delete') }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
