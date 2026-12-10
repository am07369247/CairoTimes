@props(['article'])

@php
    $author = $article->author;
    $initials = mb_substr($author->firstname ?? '', 0, 1)
        . mb_substr($author->lastname ?? '', 0, 1);

    $excerpt = Str::limit(trim(strip_tags(preg_replace('/\[\[media:\d+\]\]/', '', $article->content ?? ''))), 190);
@endphp

<article class="surface surface-hover group relative overflow-hidden rounded-2xl p-4 sm:p-5">
    <span class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-pink-500/0 to-transparent transition group-hover:via-pink-500/40"></span>

    <div class="flex gap-3">
        <a href="{{ route('articles.show', $article) }}" class="shrink-0">
            <span class="grid h-10 w-10 place-items-center overflow-hidden rounded-full border border-white/10 bg-gradient-to-br from-pink-500/25 to-violet-500/25 text-[11px] font-bold text-pink-200">
                @if ($author->avatar)
                    <img src="{{ Storage::url($author->avatar) }}" alt="{{ $author->firstname }}" class="h-full w-full object-cover">
                @else
                    {{ $initials }}
                @endif
            </span>
        </a>

        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs">
                <span class="font-semibold text-zinc-200">
                    {{ $author->firstname }} {{ $author->lastname }}
                </span>
                <span class="text-zinc-600">{{ '@'.$author->username }}</span>
                <span class="text-zinc-700">·</span>
                <span class="text-zinc-600">{{ $article->created_at->diffForHumans() }}</span>

                @if ($article->category)
                    <span class="ms-auto rounded-md border border-pink-500/20 bg-pink-500/10 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.12em] text-pink-300/90">
                        {{ $article->category->name }}
                    </span>
                @endif
            </div>

            <h3 class="mt-2 font-display text-lg font-bold leading-snug text-white transition group-hover:text-pink-100 sm:text-xl">
                <a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a>
            </h3>

            <p class="mt-2 line-clamp-2 text-sm leading-6 text-zinc-500">
                {{ $excerpt }}
            </p>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-white/[0.06] pt-3">
                <div class="flex flex-wrap items-center gap-3 text-xs text-zinc-600">
                    <a href="{{ route('articles.show', $article) }}#comments"
                       class="inline-flex items-center gap-1.5 transition hover:text-pink-300"
                       title="{{ __('feed.replies') }}">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        <span>{{ $article->comments_count ?? 0 }}</span>
                    </a>

                    <x-article-engagement :article="$article" />
                </div>

                <a href="{{ route('articles.show', $article) }}"
                   class="inline-flex items-center gap-1 text-xs font-bold text-pink-400/80 transition hover:text-pink-300">
                    {{ __('feed.read_story') }}
                    <svg class="h-3.5 w-3.5 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5-5 5M6 12h12"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</article>
