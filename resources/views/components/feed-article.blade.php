@props(['article'])

@php
    $author = $article->author;
    $initials = mb_substr($author->firstname ?? '', 0, 1)
        . mb_substr($author->lastname ?? '', 0, 1);

    $excerpt = Str::limit(trim(strip_tags($article->content)), 190);
@endphp

<article class="group relative overflow-hidden rounded-2xl border border-amber-400/10 bg-black/25 p-4 backdrop-blur transition hover:border-amber-400/25 hover:bg-black/35 sm:p-5">
    <span class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-amber-400/0 to-transparent transition group-hover:via-amber-400/50"></span>

    <div class="flex gap-3">
        <a href="{{ route('articles.show', $article) }}" class="shrink-0">
            <span class="grid h-10 w-10 place-items-center overflow-hidden rounded-full border border-amber-400/30 bg-gradient-to-br from-red-800 to-red-950 text-[11px] font-bold text-amber-300">
                @if ($author->avatar)
                    <img src="{{ Storage::url($author->avatar) }}" alt="{{ $author->firstname }}" class="h-full w-full object-cover">
                @else
                    {{ $initials }}
                @endif
            </span>
        </a>

        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs">
                <span class="font-semibold text-amber-100">
                    {{ $author->firstname }} {{ $author->lastname }}
                </span>
                <span class="text-amber-100/30">{{ '@'.$author->username }}</span>
                <span class="text-amber-400/25">·</span>
                <span class="text-amber-100/40">{{ $article->created_at->diffForHumans() }}</span>

                @if ($article->category)
                    <span class="ms-auto rounded-full border border-amber-400/20 bg-amber-400/10 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.12em] text-amber-300/80">
                        {{ $article->category->name }}
                    </span>
                @endif
            </div>

            <h3 class="mt-2 font-display text-lg font-bold leading-snug text-amber-50 transition group-hover:text-amber-200 sm:text-xl">
                <a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a>
            </h3>

            <p class="mt-2 line-clamp-2 text-sm leading-6 text-amber-100/55">
                {{ $excerpt }}
            </p>

            <div class="mt-4 flex items-center justify-between border-t border-amber-400/10 pt-3">
                <div class="flex items-center gap-4 text-xs text-amber-100/40">
                    <a href="{{ route('articles.show', $article) }}#comments"
                       class="inline-flex items-center gap-1.5 transition hover:text-amber-200"
                       title="{{ __('feed.replies') }}">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        <span>{{ $article->comments_count ?? 0 }}</span>
                    </a>

                    <a href="{{ route('articles.show', $article) }}"
                       class="inline-flex items-center gap-1.5 transition hover:text-amber-200"
                       title="{{ __('feed.reactions') }}">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                        <span>{{ $article->reactions_count ?? 0 }}</span>
                    </a>

                    <a href="{{ route('articles.show', $article) }}"
                       class="inline-flex items-center gap-1.5 transition hover:text-amber-200"
                       title="{{ __('feed.saves') }}">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                        </svg>
                        <span>{{ $article->bookmarks_count ?? 0 }}</span>
                    </a>
                </div>

                <a href="{{ route('articles.show', $article) }}"
                   class="inline-flex items-center gap-1 text-xs font-bold text-amber-300/80 transition hover:text-amber-200">
                    {{ __('feed.read_story') }}
                    <svg class="h-3.5 w-3.5 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5-5 5M6 12h12"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</article>
