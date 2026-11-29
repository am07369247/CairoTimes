@extends('layouts.admin')

@section('title', __('admin.edit_category') . ' — CairoTimes')

@section('content')
    <div class="w-full max-w-lg fade-up">

        <div class="mb-6">
            <a href="{{ route('admin.categories.index') }}" class="text-sm text-amber-200/60 hover:text-amber-100">
                {{ __('admin.back_to_list') }}
            </a>
            <h1 class="font-display text-3xl font-bold text-amber-50 mt-2">{{ __('admin.edit_category') }}</h1>
        </div>

        <div class="relative rounded-2xl bg-white shadow-2xl shadow-black/60 ring-1 ring-amber-200/20 overflow-hidden">
            <div class="h-1 bg-gradient-to-r from-amber-400 via-red-600 to-amber-400"></div>

            <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="p-7 space-y-4">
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
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">
                        {{ __('admin.category_name') }}
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" required maxlength="150" autofocus
                           class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm text-gray-900 focus:border-red-500 focus:ring-2 focus:ring-red-200 focus:outline-none transition">
                    <p class="mt-1 text-xs text-gray-500">
                        {{ __('admin.current_slug') }}: <span class="font-mono">/{{ $category->slug }}</span>
                    </p>
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-1">
                        {{ __('admin.category_description') }}
                    </label>
                    <textarea name="description" id="description" rows="4" maxlength="1000"
                              class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm text-gray-900 focus:border-red-500 focus:ring-2 focus:ring-red-200 focus:outline-none transition resize-none">{{ old('description', $category->description) }}</textarea>
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <a href="{{ route('admin.categories.index') }}"
                       class="px-5 py-3 text-sm text-gray-500 hover:text-red-600 transition">
                        {{ __('admin.cancel') }}
                    </a>
                    <button type="submit"
                            class="flex-1 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-bold py-3 rounded-lg shadow-lg shadow-red-500/30 transition transform hover:-translate-y-0.5">
                        {{ __('admin.save') }}
                    </button>
                </div>
            </form>

            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                  onsubmit="return confirm('{{ __('admin.confirm_delete_category') }}')"
                  class="px-7 pb-6 -mt-2">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-xs text-red-500 hover:text-red-700 transition">
                    {{ __('admin.delete') }}
                </button>
            </form>
        </div>
    </div>
@endsection
