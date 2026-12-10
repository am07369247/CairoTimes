@extends('layouts.blog')

@php
    $plainContent = preg_replace('/\[\[media:\d+\]\]/', '', $article->content ?? '');
@endphp

@section('title', $article->title . ' — CairoTimes')
@section('meta_description', Str::limit(strip_tags($plainContent), 155))

@section('content')
    @php
        $plain = trim(strip_tags($plainContent));
        $firstSentence = preg_split('/(?<=[.!?؟])\s+/u', $plain)[0] ?? '';
        $initials = mb_substr($article->author->firstname, 0, 1) . mb_substr($article->author->lastname, 0, 1);
    @endphp

    {{-- Reading progress --}}
    <div id="reading-progress" class="fixed inset-x-0 top-[72px] z-30 h-0.5 origin-left bg-gradient-to-r from-pink-500 via-fuchsia-500 to-violet-500 transition-transform duration-150"></div>

    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6">

        {{-- Breadcrumbs --}}
        <nav class="mb-6 flex items-center gap-2 text-xs text-zinc-600">
            <a href="{{ route('articles.index') }}" class="transition hover:text-pink-300">
                {{ __('articles.title') }}
            </a>

            @if ($article->category)
                <span class="text-zinc-700">/</span>
                <a href="{{ route('articles.index', ['category' => $article->category->id]) }}" class="transition hover:text-pink-300">
                    {{ $article->category->name }}
                </a>
            @endif
        </nav>

        {{-- Article --}}
        <article class="fade-up overflow-hidden rounded-3xl border border-white/[0.08] bg-[#0f0f15] shadow-2xl shadow-black/40">

            <div class="h-1 bg-gradient-to-r from-pink-500 via-fuchsia-500 to-violet-500"></div>

            <div class="p-6 sm:p-10">

                {{-- Header --}}
                <header>
                    <div class="flex flex-wrap items-center gap-3">
                        @if ($article->status !== 'published')
                            <span @class([
                                'rounded-md border px-2.5 py-0.5 text-xs font-semibold',
                                'border-amber-400/30 bg-amber-400/10 text-amber-200' => $article->status === 'draft',
                                'border-white/10 bg-white/[0.04] text-zinc-400' => $article->status === 'archived',
                            ])>
                                {{ __('articles.status_' . $article->status) }}
                            </span>
                        @endif

                        @if ($article->category)
                            <a href="{{ route('articles.index', ['category' => $article->category->id]) }}"
                               class="text-[10px] font-bold uppercase tracking-[0.25em] text-pink-400 transition hover:text-pink-300">
                                {{ $article->category->name }}
                            </a>
                        @endif
                    </div>

                    <h1 class="mt-4 font-display text-3xl font-bold leading-tight text-white sm:text-5xl">
                        {{ $article->title }}
                    </h1>

                    @if (mb_strlen($firstSentence) >= 40 && $firstSentence !== $plain)
                        <p class="mt-4 text-base leading-8 text-zinc-500">
                            {{ Str::limit($firstSentence, 220) }}
                        </p>
                    @endif

                    {{-- Author / actions --}}
                    <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-y border-white/[0.06] py-4">
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 place-items-center rounded-full border border-white/10 bg-gradient-to-br from-pink-500/25 to-violet-500/25 text-xs font-bold text-pink-200">
                                {{ $initials }}
                            </span>

                            <div>
                                <p class="text-sm font-semibold text-zinc-200">
                                    {{ $article->author->firstname }} {{ $article->author->lastname }}
                                </p>

                                <p class="text-xs text-zinc-600">
                                    {{ __('articles.published_on', ['date' => $article->created_at->format('M d, Y')]) }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 text-xs font-semibold">
                            @can('update', $article)
                                <a href="{{ route('articles.edit', $article) }}" class="btn-ghost px-3.5 py-2 text-xs">
                                    {{ __('articles.edit') }}
                                </a>
                            @endcan

                            @can('delete', $article)
                                <form method="POST"
                                      action="{{ route('articles.destroy', $article) }}"
                                      onsubmit="return confirm(@js(__('articles.confirm_delete')))">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="rounded-lg border border-rose-400/25 bg-rose-500/10 px-3.5 py-2 text-xs font-semibold text-rose-300 transition hover:bg-rose-500/15 hover:text-rose-200">
                                        {{ __('articles.delete') }}
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </header>

                {{-- Content --}}
                <div id="article-body" class="article-body mt-8 space-y-4">
                    {!! $renderedContent !!}
                </div>

                {{-- Tags --}}
                @if ($article->tags->isNotEmpty())
                    <div class="mt-8 flex flex-wrap gap-2 border-t border-white/[0.06] pt-5">
                        @foreach ($article->tags as $tag)
                            <a href="{{ route('articles.index', ['tag' => $tag->slug]) }}" class="pill">
                                #{{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                @endif

                <x-article-engagement :article="$article"
                                      :reactions="$reactions"
                                      :bookmark="$bookmark"
                                      :bookmark-groups="$bookmarkGroups"
                                      variant="article" />

            </div>
        </article>

        {{-- About the author --}}
        <section class="surface mt-5 flex items-start gap-4 rounded-2xl p-6">
            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-full border border-white/10 bg-gradient-to-br from-pink-500/25 to-violet-500/25 text-sm font-bold text-pink-200">
                {{ $initials }}
            </span>

            <div>
                <p class="section-label">{{ __('articles.about_author') }}</p>

                <div class="flex flex-wrap items-center gap-3">
                    <h2 class="mt-1 font-display text-xl font-bold text-white">
                        {{ $article->author->firstname }} {{ $article->author->lastname }}
                    </h2>
                    <x-follow-button :user="$article->author" />
                </div>

                <p class="mt-1.5 text-sm leading-7 text-zinc-500">
                    {{ $article->author->bio ?: __('articles.no_bio') }}
                </p>
            </div>
        </section>

        {{-- Comments --}}
        <section id="comments" class="surface mt-8 overflow-hidden rounded-3xl">
            <div class="h-1 bg-gradient-to-r from-pink-500 via-fuchsia-500 to-violet-500"></div>

            <div class="p-6 sm:p-8">

                <div class="mb-7 flex items-center gap-3">
                    <h2 class="font-display text-2xl font-bold text-white">
                        {{ __('comments.title') }}
                    </h2>

                    <span class="grid h-7 min-w-7 place-items-center rounded-full border border-pink-500/20 bg-pink-500/10 px-2 text-xs font-bold text-pink-300">
                        {{ $article->comments()->count() }}
                    </span>
                </div>

                {{-- New comment --}}
                @auth
                    @if (auth()->user()->hasVerifiedEmail())
                        <form id="comment-form"
                              method="POST"
                              action="{{ route('comments.store', $article) }}"
                              class="mb-8 rounded-2xl border border-white/[0.07] bg-white/[0.02] p-5">
                            @csrf

                            <label for="comment-content" class="mb-3 block font-display text-sm font-semibold text-zinc-200">
                                {{ __('comments.share_thoughts') }}
                            </label>

                            <textarea id="comment-content"
                                      name="content"
                                      rows="3"
                                      required
                                      maxlength="2000"
                                      placeholder="{{ __('comments.placeholder') }}"
                                      class="w-full resize-y rounded-xl border border-white/10 bg-[#0d0d12] px-4 py-3 text-sm text-zinc-100 placeholder:text-zinc-600 focus:border-pink-500/50 focus:outline-none focus:ring-2 focus:ring-pink-500/10">{{ old('content') }}</textarea>

                            @error('content')
                                <p class="mt-2 text-xs text-rose-400">{{ $message }}</p>
                            @enderror

                            @error('parent_id')
                                <p class="mt-2 text-xs text-rose-400">{{ $message }}</p>
                            @enderror

                            <div class="mt-3 flex justify-end">
                                <button type="submit" class="btn-primary px-5 py-2 text-sm">
                                    {{ __('comments.post') }}
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="mb-6 rounded-xl border border-pink-500/20 bg-pink-500/[0.06] p-4 text-sm text-pink-200">
                            {{ __('comments.verify_to_comment') }}
                        </div>
                    @endif
                @else
                    <div class="mb-6 rounded-xl border border-white/10 bg-white/[0.02] p-4 text-sm text-zinc-500">
                        <a href="{{ route('login') }}" class="font-semibold text-pink-400 hover:underline">
                            {{ __('auth.submit_login') }}
                        </a>
                        {{ __('comments.login_to_comment') }}
                    </div>
                @endauth

                {{-- Discussion --}}
                @if ($article->comments->isEmpty())
                    <div class="rounded-xl border border-dashed border-white/10 py-10 text-center">
                        <p class="font-display text-sm text-zinc-600">
                            {{ __('comments.empty') }}
                        </p>
                    </div>
                @else
                    <div class="space-y-5">
                        @foreach ($article->comments as $comment)
                            @include('articles._comment', ['comment' => $comment, 'article' => $article])
                        @endforeach
                    </div>
                @endif

            </div>
        </section>


    </div>
@endsection

@push('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const bar = document.getElementById('reading-progress');
            const body = document.getElementById('article-body');

            if (!bar || !body) return;

            const update = () => {
                const { top, height } = body.getBoundingClientRect();

                const progress = height > 0
                    ? Math.min(1, Math.max(0, (window.innerHeight - top) / height))
                    : 0;

                bar.style.transform = `scaleX(${progress})`;
            };

            update();

            window.addEventListener('scroll', update, { passive: true });
            window.addEventListener('resize', update);
        });

        document.addEventListener('click', (event) => {
            const button = event.target.closest('[data-toggle]');

            if (!button) return;

            const target = document.getElementById(button.dataset.toggle);

            if (!target) return;

            target.classList.toggle('hidden');

            if (!target.classList.contains('hidden')) {
                target.querySelector('textarea')?.focus();
            }
        });
    </script>
@endpush
