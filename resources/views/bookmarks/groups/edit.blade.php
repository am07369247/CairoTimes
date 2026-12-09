@extends('layouts.guest')

@section('title', __('bookmarks.edit_group') . ' — CairoTimes')

@section('content')
    <div class="w-full max-w-lg fade-up">

        <div class="mb-6">
            <h1 class="font-display text-3xl font-bold text-white">{{ __('bookmarks.edit_group') }}</h1>
        </div>

        <div class="relative overflow-hidden rounded-2xl border border-white/[0.08] bg-[#101015] shadow-2xl shadow-black/60">
            <div class="h-1 bg-gradient-to-r from-pink-500 via-fuchsia-500 to-violet-500"></div>

            <form method="POST" action="{{ route('bookmark-groups.update', $group) }}" class="space-y-4 p-7">
                @csrf
                @method('PATCH')

                @if ($errors->any())
                    <div class="rounded-lg border border-rose-400/20 bg-rose-500/10 p-3 text-sm text-rose-200">
                        <ul class="list-inside list-disc space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <label for="name" class="mb-1 block text-sm font-semibold text-zinc-300">{{ __('bookmarks.group_name') }}</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $group->name) }}" required maxlength="150" autofocus
                           class="w-full rounded-lg border border-white/10 bg-white/[0.03] px-3 py-2.5 text-sm text-zinc-100 transition placeholder-zinc-600 focus:border-pink-500/60 focus:outline-none focus:ring-2 focus:ring-pink-500/15">
                </div>

                <div>
                    <label for="description" class="mb-1 block text-sm font-semibold text-zinc-300">{{ __('bookmarks.group_description') }}</label>
                    <textarea name="description" id="description" rows="3" maxlength="500"
                              class="w-full resize-none rounded-lg border border-white/10 bg-white/[0.03] px-3 py-2.5 text-sm text-zinc-100 transition placeholder-zinc-600 focus:border-pink-500/60 focus:outline-none focus:ring-2 focus:ring-pink-500/15">{{ old('description', $group->description) }}</textarea>
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <a href="{{ route('bookmark-groups.index') }}"
                       class="px-5 py-3 text-sm font-semibold text-zinc-500 transition hover:text-white">
                        {{ __('bookmarks.cancel') }}
                    </a>
                    <button type="submit" class="btn-primary flex-1 py-3">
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
                    class="rounded-lg border border-rose-500/30 px-4 py-2 text-sm font-semibold text-rose-300 transition hover:border-rose-400/60 hover:text-rose-200">
                {{ __('bookmarks.delete') }}
            </button>
        </form>
    </div>
@endsection
