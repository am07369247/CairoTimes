@props([
    'paginator',
])

@if ($paginator->hasPages())
    @php
        $paginator = $paginator->withQueryString();
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $start = max(1, $current - 2);
        $end = min($last, $current + 2);
        $previousLabel = app()->getLocale() === 'ar' ? 'الصفحة السابقة' : 'Previous page';
        $nextLabel = app()->getLocale() === 'ar' ? 'الصفحة التالية' : 'Next page';
    @endphp

    <nav {{ $attributes->merge(['class' => 'flex items-center justify-center gap-1.5']) }} aria-label="{{ __('authors.pagination') }}">
        @if (! $paginator->onFirstPage())
            <a href="{{ $paginator->previousPageUrl() }}"
               rel="prev"
               aria-label="{{ $previousLabel }}"
               class="grid h-9 min-w-9 place-items-center rounded-lg border border-white/[0.07] px-3 text-xs text-zinc-500 transition hover:border-white/15 hover:text-white">
                <span class="inline-block rtl:rotate-180" aria-hidden="true">‹</span>
            </a>
        @endif

        @foreach ($paginator->getUrlRange($start, $end) as $page => $url)
            <a href="{{ $url }}"
               @if ($page == $current) aria-current="page" @endif
               @class([
                   'grid h-9 min-w-9 place-items-center rounded-lg border px-3 text-xs transition',
                   'border-pink-500/30 bg-pink-500/10 font-bold text-pink-200' => $page == $current,
                   'border-white/[0.07] text-zinc-500 hover:border-white/15 hover:text-white' => $page != $current,
               ])>{{ $page }}</a>
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
               rel="next"
               aria-label="{{ $nextLabel }}"
               class="grid h-9 min-w-9 place-items-center rounded-lg border border-white/[0.07] px-3 text-xs text-zinc-500 transition hover:border-white/15 hover:text-white">
                <span class="inline-block rtl:rotate-180" aria-hidden="true">›</span>
            </a>
        @endif
    </nav>
@endif
