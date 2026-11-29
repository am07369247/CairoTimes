@extends('layouts.admin')

@section('title', __('admin.tags_title') . ' — CairoTimes')

@section('content')
    <div class="w-full max-w-3xl fade-up">

        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="font-display text-3xl font-bold text-amber-50">{{ __('admin.tags_title') }}</h1>
                <p class="mt-1 text-sm text-amber-200/60">{{ __('admin.tags_subtitle') }}</p>
            </div>
            <a href="{{ route('admin.tags.create') }}"
               class="bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-semibold px-4 py-2.5 rounded-lg shadow-lg shadow-red-500/30 transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                {{ __('admin.new_tag') }}
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-2xl shadow-black/60 ring-1 ring-amber-200/20 overflow-hidden">
            <div class="h-1 bg-gradient-to-r from-amber-400 via-red-600 to-amber-400"></div>

            @if (session('status'))
                <div class="m-4 bg-green-50 border-l-4 border-green-600 text-green-800 p-3 rounded-lg text-sm">
                    {{ session('status') }}
                </div>
            @endif

            @if ($tags->isEmpty())
                <div class="p-12 text-center text-gray-500">
                    <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    <p>{{ __('admin.no_tags') }}</p>
                </div>
            @else
                <div class="p-4 flex flex-wrap gap-2">
                    @foreach ($tags as $tag)
                        <div class="inline-flex items-center gap-1.5 pl-3 pr-1 py-1.5 bg-red-50 border border-red-100 rounded-full hover:bg-red-100 transition">
                            <span class="text-sm text-red-700 font-medium">#{{ $tag->name }}</span>
                            <span class="text-[10px] text-red-400">({{ $tag->articles_count }})</span>
                            <a href="{{ route('admin.tags.edit', $tag) }}"
                               class="p-1 text-red-400 hover:text-red-600 transition" title="{{ __('admin.edit') }}">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>
                            <form method="POST" action="{{ route('admin.tags.destroy', $tag) }}"
                                  onsubmit="return confirm('{{ __('admin.confirm_delete_tag') }}')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1 text-red-400 hover:text-red-600 transition" title="{{ __('admin.delete') }}">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
