
@extends('layouts.blog')

@section('title', $article->title . ' — CairoTimes')
@section('meta_description', Str::limit(strip_tags($article->content), 155))

@section('content')
    @php
        $plain = trim(strip_tags($article->content));
        $paragraphs = array_filter(preg_split('/\n\s*\n/', $plain), fn ($p) => trim($p) !== '');
        $firstSentence = preg_split('/(?<=[.!?؟])\s+/u', $plain)[0] ?? '';
        $initials = mb_substr($article->author->firstname, 0, 1) . mb_substr($article->author->lastname, 0, 1);
    @endphp

    {{-- Reading progress --}}
    <div id="reading-progress" class="fixed inset-x-0 top-16 z-30 h-0.5 origin-left bg-gradient-to-r from-amber-400 via-red-500 to-amber-400 transition-transform duration-150"></div>

    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6">

        {{-- Breadcrumbs --}}
        <nav class="mb-6 flex items-center gap-2 text-xs text-amber-100/45">
            <a href="{{ route('articles.index') }}" class="hover:text-amber-100">
                {{ __('articles.title') }}
            </a>

            @if ($article->category)
                <span>/</span>
                <a href="{{ route('articles.index', ['category' => $article->category->id]) }}" class="hover:text-amber-100">
                    {{ $article->category->name }}
                </a>
            @endif
        </nav>

        {{-- ═══ ARTICLE ═══ --}}
        <article class="fade-up overflow-hidden rounded-2xl border border-amber-400/20 bg-gradient-to-br from-red-950/45 via-black/30 to-black/40 shadow-2xl shadow-black/40 backdrop-blur">

            <div class="h-1 bg-gradient-to-r from-amber-400 via-red-600 to-amber-400"></div>

            <div class="p-6 sm:p-10">

                {{-- Article header --}}
                <header>
                    <div class="flex flex-wrap items-center gap-3">

                        @if ($article->status !== 'published')
                            <span @class([
                                'rounded-full border px-2.5 py-0.5 text-xs font-semibold',
                                'border-yellow-400/30 bg-yellow-900/40 text-yellow-200' => $article->status === 'draft',
                                'border-gray-500/30 bg-gray-800/50 text-gray-300' => $article->status === 'archived',
                            ])>
                                {{ __('articles.status_' . $article->status) }}
                            </span>
                        @endif

                        @if ($article->category)
                            <a href="{{ route('articles.index', ['category' => $article->category->id]) }}"
                               class="text-[10px] font-bold uppercase tracking-[0.25em] text-amber-400 hover:text-amber-300">
                                {{ $article->category->name }}
                            </a>
                        @endif
                    </div>

                    <h1 class="mt-3 font-display text-3xl font-bold leading-tight text-amber-100 sm:text-5xl">
                        {{ $article->title }}
                    </h1>

                    @if (mb_strlen($firstSentence) >= 40 && $firstSentence !== $plain)
                        <p class="mt-4 text-base leading-8 text-amber-100/60">
                            {{ Str::limit($firstSentence, 220) }}
                        </p>
                    @endif

                    {{-- Author and article actions --}}
                    <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-y border-amber-400/10 py-4">

                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 place-items-center rounded-full border border-amber-400/40 bg-red-900/70 text-xs font-bold text-amber-300">
                                {{ $initials }}
                            </span>

                            <div>
                                <p class="text-sm font-semibold text-amber-100">
                                    {{ $article->author->firstname }} {{ $article->author->lastname }}
                                </p>

                                <p class="text-xs text-amber-100/45">
                                    {{ __('articles.published_on', ['date' => $article->created_at->format('M d, Y')]) }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 text-xs font-semibold">
                            @can('update', $article)
                                <a href="{{ route('articles.edit', $article) }}"
                                   class="rounded-lg border border-amber-400/30 bg-black/25 px-3.5 py-2 text-amber-200 hover:bg-black/40">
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
                                            class="rounded-lg border border-red-400/30 bg-red-900/40 px-3.5 py-2 text-red-200 hover:bg-red-900/60">
                                        {{ __('articles.delete') }}
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </header>

                {{-- Article content --}}
                <div id="article-body" class="article-body mt-8">
                    @foreach ($paragraphs as $paragraph)
                        {{--
                            preventing XSS attacks!!!

                            - e() escapes & < > " '.
                            - nl2br() adds only <br> tags.
                            - {!! ... !!} — Prints the resulting string raw into the Blade template so the browser renders the <br> tags instead of showing literal <br> text.
                        --}}
                        <p>{!! nl2br(e(trim($paragraph))) !!}</p>
                    @endforeach
                </div>

                {{-- Article tags --}}
                @if ($article->tags->isNotEmpty())
                    <div class="mt-8 flex flex-wrap gap-2 border-t border-amber-400/10 pt-5">
                        @foreach ($article->tags as $tag)
                            <a href="{{ route('articles.index', ['tag' => $tag->slug]) }}"
                               class="rounded-full border border-amber-400/20 bg-black/25 px-3 py-1 text-xs text-amber-100/65 hover:border-amber-400/50 hover:text-amber-100">
                                #{{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                @endif

            </div>
        </article>

        {{-- ═══ REACTION BAR ═══ --}}
        @php
            $counts = $reactions['counts'];
            $userReaction = $reactions['userReaction'];
            $canReact = auth()->check() && auth()->user()->hasVerifiedEmail();
        @endphp

        <div class="mt-5 rounded-2xl border border-amber-400/15 bg-black/30 p-4 backdrop-blur">
            <div class="flex flex-wrap items-center gap-2">
                @foreach (\App\Enums\ReactionType::cases() as $type)
                    @php $count = $counts[$type->value] ?? 0; @endphp

                    @if ($canReact)
                        <form method="POST" action="{{ route('reactions.toggle', $article) }}">
                            @csrf
                            <input type="hidden" name="type" value="{{ $type->value }}">

                            <button type="submit"
                                    @class([
                                        'flex items-center gap-2 rounded-full border px-3 py-1.5 text-sm transition',
                                        'border-amber-400/50 bg-amber-400/15 text-amber-200' => $userReaction === $type,
                                        'border-amber-400/15 bg-black/25 text-amber-100/60 hover:border-amber-400/40 hover:text-amber-100' => $userReaction !== $type,
                                    ])
                                    title="{{ $type->label() }}">
                                <span class="text-base leading-none">{{ $type->emoji() }}</span>
                                <span>{{ $count }}</span>
                            </button>
                        </form>
                    @else
                        <span class="flex items-center gap-2 rounded-full border border-amber-400/15 bg-black/25 px-3 py-1.5 text-sm text-amber-100/60"
                              title="{{ $type->label() }}">
                            <span class="text-base leading-none">{{ $type->emoji() }}</span>
                            <span>{{ $count }}</span>
                        </span>
                    @endif
                @endforeach
            </div>

            @guest
                <p class="mt-3 text-xs text-amber-100/45">
                    <a href="{{ route('login') }}" class="font-semibold text-amber-300 hover:underline">{{ __('auth.submit_login') }}</a>
                    {{ __('reactions.login_to_react') }}
                </p>
            @endguest

            @auth
                @unless ($canReact)
                    <p class="mt-3 text-xs text-amber-300/70">{{ __('reactions.verify_to_react') }}</p>
                @endunless
            @endauth
        </div>

        {{-- ═══ BOOKMARK BAR ═══ --}}
        @auth
            @if (auth()->user()->hasVerifiedEmail())
                <div class="mt-4 overflow-hidden rounded-2xl border border-amber-400/15 bg-gradient-to-br from-red-950/40 via-black/30 to-black/40 shadow-lg shadow-black/30 backdrop-blur">
                    <div class="h-px bg-gradient-to-r from-transparent via-amber-400/40 to-transparent"></div>

                    <div class="flex flex-col gap-4 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-3">
                            <span @class([
                                'grid h-10 w-10 shrink-0 place-items-center rounded-xl border',
                                'border-amber-400/50 bg-amber-400/15 text-amber-300' => $bookmark,
                                'border-amber-400/15 bg-black/30 text-amber-100/35' => ! $bookmark,
                            ])>
                                <svg class="h-5 w-5" fill="{{ $bookmark ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                </svg>
                            </span>

                            <div>
                                <p class="text-sm font-semibold text-amber-100">
                                    {{ $bookmark ? __('bookmarks.saved') : __('bookmarks.save') }}
                                </p>
                                <p class="mt-0.5 text-xs text-amber-100/45">
                                    @if ($bookmark)
                                        {{ $bookmark->group?->name ?? __('bookmarks.uncategorized') }}
                                    @else
                                        {{ __('bookmarks.subtitle') }}
                                    @endif
                                </p>
                            </div>
                        </div>

                        @if ($bookmark)
                            <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                                <form method="POST" action="{{ route('bookmarks.move', $bookmark) }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                                    @csrf
                                    @method('PATCH')

                                    <select name="bookmark_group_id"
                                            aria-label="{{ __('bookmarks.group_name') }}"
                                            class="w-full rounded-lg border border-amber-400/20 bg-[#160706] px-3 py-2 text-sm text-amber-100 focus:border-amber-400/50 focus:outline-none focus:ring-2 focus:ring-amber-400/10 sm:w-44">
                                        <option value="">{{ __('bookmarks.uncategorized') }}</option>
                                        @foreach ($bookmarkGroups as $group)
                                            <option value="{{ $group->id }}" @selected($bookmark->bookmark_group_id == $group->id)>
                                                {{ $group->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <button type="submit"
                                            class="rounded-lg border border-amber-400/25 bg-amber-400/10 px-4 py-2 text-xs font-bold text-amber-200 transition hover:border-amber-400/50 hover:bg-amber-400/15">
                                        {{ __('bookmarks.move') }}
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('bookmarks.destroy', $bookmark) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-full rounded-lg border border-red-400/20 bg-red-950/30 px-4 py-2 text-xs font-bold text-red-200/75 transition hover:border-red-400/40 hover:bg-red-900/40 hover:text-red-100 sm:w-auto">
                                        {{ __('bookmarks.remove') }}
                                    </button>
                                </form>
                            </div>
                        @else
                            <form method="POST" action="{{ route('bookmarks.toggle', $article) }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                                @csrf

                                <select name="bookmark_group_id"
                                        aria-label="{{ __('bookmarks.group_name') }}"
                                        class="w-full rounded-lg border border-amber-400/20 bg-[#160706] px-3 py-2 text-sm text-amber-100 focus:border-amber-400/50 focus:outline-none focus:ring-2 focus:ring-amber-400/10 sm:w-48">
                                    <option value="">{{ __('bookmarks.uncategorized') }}</option>
                                    @foreach ($bookmarkGroups as $group)
                                        <option value="{{ $group->id }}">{{ $group->name }}</option>
                                    @endforeach
                                </select>

                                <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-amber-500 to-amber-400 px-4 py-2 text-sm font-bold text-red-950 shadow-md shadow-amber-950/30 transition hover:from-amber-400 hover:to-amber-300">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                    </svg>
                                    {{ __('bookmarks.save') }}
                                </button>
                            </form>
                        @endif
                    </div>

                    @unless ($bookmark)
                        <div class="border-t border-amber-400/10 px-4 py-2.5 text-xs text-amber-100/40">
                            <a href="{{ route('bookmark-groups.create') }}" class="font-semibold text-amber-300/80 transition hover:text-amber-200">
                                + {{ __('bookmarks.new_group') }}
                            </a>
                        </div>
                    @endunless
                </div>
            @endif
        @endauth

        {{-- ═══ ABOUT THE AUTHOR ═══ --}}
        <section class="mt-5 flex items-start gap-4 rounded-2xl border border-amber-400/15 bg-black/25 p-6 backdrop-blur">

            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-full border border-amber-400/40 bg-red-900/70 text-sm font-bold text-amber-300">
                {{ $initials }}
            </span>

            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-amber-300/75">
                    {{ __('articles.about_author') }}
                </p>

                <div class="flex items-center gap-3 flex-wrap">
                    <h2 class="mt-0.5 font-display text-xl font-bold text-amber-100">
                        {{ $article->author->firstname }} {{ $article->author->lastname }}
                    </h2>
                    <x-follow-button :user="$article->author" />
                </div>

                <p class="mt-1.5 text-sm leading-7 text-amber-100/55">
                    {{ $article->author->bio ?: __('articles.no_bio') }}
                </p>
            </div>
        </section>


        {{-- ═══ COMMENTS SECTION ═══ --}}
        <section id="comments"
            class="mt-8 overflow-hidden rounded-2xl border border-amber-400/20 bg-gradient-to-br from-red-950/45 via-black/30 to-black/40 shadow-2xl shadow-black/40 backdrop-blur">

            <div class="h-1 bg-gradient-to-r from-amber-400 via-red-600 to-amber-400"></div>

            <div class="p-6 sm:p-8">

                {{-- Header --}}
                <div class="mb-7 flex items-center gap-3">
                    <h2 class="font-display text-2xl font-bold text-amber-100">
                        {{ __('comments.title') }}
                    </h2>

                    <span class="grid h-7 min-w-7 place-items-center rounded-full border border-amber-400/20 bg-amber-400/10 px-2 text-xs font-bold text-amber-300">
                        {{ $article->comments()->count() }}
                    </span>
                </div>
                {{-- New comment --}}
                @auth
                    @if (auth()->user()->hasVerifiedEmail())
                        <form id="comment-form"
                            method="POST"
                            action="{{ route('comments.store', $article) }}"
                            class="mb-8 rounded-xl border border-amber-400/15 bg-black/25 p-5">
                            @csrf

                            <label for="comment-content"
                                class="mb-3 block font-display text-sm font-semibold text-amber-200">
                                {{ __('comments.share_thoughts') }}
                            </label>

                            <textarea
                                id="comment-content"
                                name="content"
                                rows="3"
                                required
                                maxlength="2000"
                                placeholder="{{ __('comments.placeholder') }}"
                                class="w-full resize-y rounded-xl border border-amber-400/15 bg-black/30 px-4 py-3 text-sm text-amber-100 placeholder:text-amber-100/30 focus:border-amber-400/50 focus:outline-none focus:ring-2 focus:ring-amber-400/10"
                            >{{ old('content') }}</textarea>

                            @error('content')
                                <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                            @enderror

                            @error('parent_id')
                                <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                            @enderror

                            <div class="mt-3 flex justify-end">
                                <button type="submit"
                                    class="rounded-lg bg-gradient-to-r from-red-700 to-red-600 px-5 py-2 text-sm font-semibold text-amber-50 shadow-md shadow-red-950/40 transition hover:from-red-600 hover:to-red-500">
                                    {{ __('comments.post') }}
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="mb-6 rounded-xl border border-amber-400/20 bg-amber-900/10 p-4 text-sm text-amber-200">
                            {{ __('comments.verify_to_comment') }}
                        </div>
                    @endif
                @else
                    <div class="mb-6 rounded-xl border border-amber-400/20 bg-black/25 p-4 text-sm text-amber-100/60">
                        <a href="{{ route('login') }}" class="font-semibold text-amber-300 hover:underline">
                            {{ __('auth.submit_login') }}
                        </a>
                        {{ __('comments.login_to_comment') }}
                    </div>
                @endauth

                {{-- Discussion --}}
                @if ($article->comments->isEmpty())
                    <div class="rounded-xl border border-dashed border-amber-400/20 py-10 text-center">
                        <p class="font-display text-sm text-amber-100/50">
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


        {{-- Back to articles --}}
        <div class="mt-6">
            <a href="{{ route('articles.index') }}"
               class="text-sm font-semibold text-amber-100/55 hover:text-amber-100">
                ← {{ __('articles.back_to_articles') }}
            </a>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        // Reading progress indicator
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

        // Toggle comment edit forms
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
