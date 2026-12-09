@extends('layouts.admin')

@section('title', __('admin.tags_title') . ' — CairoTimes')

@section('content')
    @php
        $totalTagged = $tags->sum('articles_count');
    @endphp

    <div class="w-full max-w-5xl fade-up">

        {{-- Header --}}
        <div class="mb-7 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="section-label">{{ __('admin.panel') }}</p>
                <h1 class="mt-3 font-display text-3xl font-bold text-white md:text-4xl">{{ __('admin.tags_title') }}</h1>
                <p class="mt-1.5 text-sm text-zinc-500">{{ __('admin.tags_subtitle') }}</p>
            </div>

            <a href="{{ route('admin.tags.create') }}" class="btn-primary self-start sm:self-auto">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                {{ __('admin.new_tag') }}
            </a>
        </div>

        {{-- Stats --}}
        <div class="mb-5 grid max-w-xl grid-cols-2 gap-3">
            <div class="surface rounded-2xl px-5 py-4">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-zinc-600">{{ __('admin.tags_title') }}</p>
                <p class="mt-1.5 font-display text-3xl font-bold text-white">{{ $tags->count() }}</p>
            </div>

            <div class="surface rounded-2xl px-5 py-4">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-zinc-600">{{ __('admin.articles_label') }}</p>
                <p class="mt-1.5 font-display text-3xl font-bold text-white">{{ $totalTagged }}</p>
            </div>
        </div>

        @if (session('status'))
            <div class="mb-4 rounded-xl border border-emerald-400/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
                {{ session('status') }}
            </div>
        @endif

        {{-- Tags --}}
        <div class="surface overflow-hidden rounded-2xl">
            <div class="h-px bg-gradient-to-r from-transparent via-violet-400/50 to-transparent"></div>

            @if ($tags->isEmpty())
                <div class="px-6 py-16 text-center">
                    <span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl border border-white/10 bg-gradient-to-br from-violet-500/15 to-pink-500/10 text-violet-300">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </span>
                    <p class="mt-4 font-display text-lg font-bold text-white">{{ __('admin.no_tags') }}</p>
                    <a href="{{ route('admin.tags.create') }}" class="btn-primary mt-5">
                        + {{ __('admin.new_tag') }}
                    </a>
                </div>
            @else
                <div class="divide-y divide-white/[0.05]">
                    @foreach ($tags as $tag)
                        <div class="group flex flex-wrap items-center gap-4 p-4 transition hover:bg-white/[0.025] sm:px-5">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl border border-violet-400/20 bg-gradient-to-br from-violet-500/20 to-pink-500/10 font-display text-lg font-bold text-violet-200">
                                #
                            </span>

                            <div class="min-w-0 flex-1">
                                <p class="truncate font-display text-base font-semibold text-white" title="{{ $tag->name }}">
                                    {{ $tag->name }}
                                </p>
                                <p class="mt-0.5 truncate font-mono text-xs text-zinc-600" title="/{{ $tag->slug }}">
                                    /{{ $tag->slug }}
                                </p>
                            </div>

                            <span class="shrink-0 rounded-lg border border-white/[0.07] bg-white/[0.02] px-3 py-1.5 text-[11px] font-semibold text-zinc-500">
                                {{ $tag->articles_count }} {{ __('admin.articles_label') }}
                            </span>

                            <div class="flex shrink-0 items-center gap-2">
                                <a href="{{ route('admin.tags.edit', $tag) }}"
                                   class="grid h-9 w-9 place-items-center rounded-lg border border-white/[0.08] text-zinc-500 transition hover:border-violet-400/30 hover:bg-violet-500/10 hover:text-violet-200"
                                   title="{{ __('admin.edit') }}">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>

                                <form method="POST" action="{{ route('admin.tags.destroy', $tag) }}"
                                      data-confirm="{{ __('admin.confirm_delete_tag') }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="grid h-9 w-9 place-items-center rounded-lg border border-rose-400/15 text-rose-300/70 transition hover:border-rose-400/40 hover:bg-rose-500/10 hover:text-rose-200"
                                            title="{{ __('admin.delete') }}">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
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
