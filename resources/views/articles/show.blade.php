@extends('layouts.blog')

@section('title', $article->title . ' — CairoTimes')
@section('meta_description', Str::limit(strip_tags($article->content), 155))

@section('content')
    @php
        $plain = trim(strip_tags($article->content));
        $paragraphs = array_filter(preg_split('/\n\s*\n/', $plain), fn ($p) => trim($p) !== '');
        $firstSentence = preg_split('/(?<=[.!?؟])\s+/u', $plain)[0] ?? '';
        $initials = substr($article->author->firstname, 0, 1) . substr($article->author->lastname, 0, 1);
    @endphp

    <div id="reading-progress" class="fixed inset-x-0 top-16 z-30 h-0.5 bg-gradient-to-r from-amber-400 via-red-500 to-amber-400 transition-transform duration-150"></div>

    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
        <nav class="mb-6 flex items-center gap-2 text-xs text-amber-100/45">
            <a href="{{ route('articles.index') }}" class="hover:text-amber-100">{{ __('articles.title') }}</a>
            @if ($article->category)
                <span>/</span>
                <a href="{{ route('articles.index', ['category' => $article->category->id]) }}" class="hover:text-amber-100">{{ $article->category->name }}</a>
            @endif
        </nav>

        <article class="fade-up overflow-hidden rounded-2xl border border-amber-400/20 bg-gradient-to-br from-red-950/45 via-black/30 to-black/40 shadow-2xl shadow-black/40 backdrop-blur">
            <div class="h-1 bg-gradient-to-r from-amber-400 via-red-600 to-amber-400"></div>

            <div class="p-6 sm:p-10">
                <header>
                    <div class="flex flex-wrap items-center gap-3">
                        @if ($article->status !== 'published')
                            <span @class(['rounded-full border px-2.5 py-0.5 text-xs font-semibold', 'border-yellow-400/30 bg-yellow-900/40 text-yellow-200' => $article->status === 'draft', 'border-gray-500/30 bg-gray-800/50 text-gray-300' => $article->status === 'archived'])>
                                {{ __('articles.status_' . $article->status) }}
                            </span>
                        @endif
                        @if ($article->category)
                            <a href="{{ route('articles.index', ['category' => $article->category->id]) }}" class="text-[10px] font-bold uppercase tracking-[0.25em] text-amber-400 hover:text-amber-300">{{ $article->category->name }}</a>
                        @endif
                    </div>

                    <h1 class="mt-3 font-display text-3xl font-bold leading-tight text-amber-100 sm:text-5xl">{{ $article->title }}</h1>

                    @if (mb_strlen($firstSentence) >= 40 && $firstSentence !== $plain)
                        <p class="mt-4 text-base leading-8 text-amber-100/60">{{ Str::limit($firstSentence, 220) }}</p>
                    @endif

                    <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-y border-amber-400/10 py-4">
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 place-items-center rounded-full border border-amber-400/40 bg-red-900/70 text-xs font-bold text-amber-300">{{ $initials }}</span>
                            <div>
                                <p class="text-sm font-semibold text-amber-100">{{ $article->author->firstname }} {{ $article->author->lastname }}</p>
                                <p class="text-xs text-amber-100/45">{{ __('articles.published_on', ['date' => $article->created_at->format('M d, Y')]) }}</p>
                            </div>
                        </div>

                        @can('update', $article)
                            <div class="flex items-center gap-2 text-xs font-semibold">
                                <a href="{{ route('articles.edit', $article) }}" class="rounded-lg border border-amber-400/30 bg-black/25 px-3.5 py-2 text-amber-200 hover:bg-black/40">{{ __('articles.edit') }}</a>
                                <form method="POST" action="{{ route('articles.destroy', $article) }}" onsubmit='return confirm(@js(__("articles.confirm_delete")))'>
                                    @csrf @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-red-400/30 bg-red-900/40 px-3.5 py-2 text-red-200 hover:bg-red-900/60">{{ __('articles.delete') }}</button>
                                </form>
                            </div>
                        @endcan
                    </div>
                </header>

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

                @if ($article->tags->isNotEmpty())
                    <div class="mt-8 flex flex-wrap gap-2 border-t border-amber-400/10 pt-5">
                        @foreach ($article->tags as $tag)
                            <a href="{{ route('articles.index', ['tag' => $tag->slug]) }}" class="rounded-full border border-amber-400/20 bg-black/25 px-3 py-1 text-xs text-amber-100/65 hover:border-amber-400/50 hover:text-amber-100">#{{ $tag->name }}</a>
                        @endforeach
                    </div>
                @endif
            </div>
        </article>

        <section class="mt-5 flex items-start gap-4 rounded-2xl border border-amber-400/15 bg-black/25 p-6 backdrop-blur">
            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-full border border-amber-400/40 bg-red-900/70 text-sm font-bold text-amber-300">{{ $initials }}</span>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-amber-300/75">{{ __('articles.about_author') }}</p>
                <h2 class="mt-0.5 font-display text-xl font-bold text-amber-100">{{ $article->author->firstname }} {{ $article->author->lastname }}</h2>
                <p class="mt-1.5 text-sm leading-7 text-amber-100/55">{{ $article->author->bio ?: __('articles.no_bio') }}</p>
            </div>
        </section>

        <div class="mt-6">
            <a href="{{ route('articles.index') }}" class="text-sm font-semibold text-amber-100/55 hover:text-amber-100">← {{ __('articles.back_to_articles') }}</a>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const bar = document.getElementById('reading-progress'), body = document.getElementById('article-body');
            if (!bar || !body) return;
            const update = () => {
                const { top, height } = body.getBoundingClientRect();
                const p = height > 0 ? Math.min(1, Math.max(0, (window.innerHeight - top) / height)) : 0;
                bar.style.transform = `scaleX(${p})`;
            };
            update();
            window.addEventListener('scroll', update, { passive: true });
            window.addEventListener('resize', update);
        });
    </script>
@endpush
