@extends('layouts.guest')

@section('title', __('bookmarks.edit_group') . ' — CairoTimes')

@section('content')
    <div class="w-full max-w-lg">

        <div class="mb-6">
            <a href="{{ route('bookmark-groups.index') }}" class="text-sm text-amber-200/60 hover:text-amber-100">
                {{ __('bookmarks.back_to_groups') }}
            </a>
            <h1 class="font-display text-3xl font-bold text-amber-50 mt-2">{{ __('bookmarks.edit_group') }}</h1>
        </div>

        <div class="relative rounded-2xl bg-white shadow-2xl shadow-black/60 overflow-hidden">
            <div class="h-1 bg-gradient-to-r from-amber-400 via-red-600 to-amber-400"></div>

            <form method="POST" action="{{ route('bookmark-groups.update', $group) }}" class="p-7 space-y-4">
                @csrf
                @method('PATCH')

                @if ($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-600 text-red-800 p-3 rounded-lg text-sm">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">{{ __('bookmarks.group_name') }}</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $group->name) }}" required maxlength="150" autofocus
                           class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm text-gray-900 focus:border-red-500 focus:ring-2 focus:ring-red-200 focus:outline-none transition">
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-1">{{ __('bookmarks.group_description') }}</label>
                    <textarea name="description" id="description" rows="3" maxlength="500"
                              class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm text-gray-900 focus:border-red-500 focus:ring-2 focus:ring-red-200 focus:outline-none transition resize-none">{{ old('description', $group->description) }}</textarea>
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <a href="{{ route('bookmark-groups.index') }}"
                       class="px-5 py-3 text-sm text-gray-500 hover:text-red-600 transition">
                        {{ __('bookmarks.cancel') }}
                    </a>
                    <button type="submit"
                            class="flex-1 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-bold py-3 rounded-lg shadow-lg shadow-red-500/30 transition transform hover:-translate-y-0.5">
                        {{ __('bookmarks.save') }}
                    </button>
                </div>
            </form>
        </div>

        <form method="POST" action="{{ route('bookmark-groups.destroy', $group) }}"
              onsubmit="return confirm('{{ __('bookmarks.confirm_delete_group') }}');"
              class="mt-4 flex justify-end">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="px-4 py-2 text-sm font-semibold text-red-300 hover:text-red-100 border border-red-500/40 hover:border-red-400/70 rounded-lg transition">
                {{ __('bookmarks.delete') }}
            </button>
        </form>
    </div>
@endsection
