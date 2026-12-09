@props([
    'active' => 'foryou',
    'topUsers' => [],
    'topArticles' => [],
])

<div class="mx-auto w-full max-w-2xl self-start">

    {{-- Sticky tabs --}}
    <nav class="sticky top-[72px] z-30 mb-4 grid grid-cols-2 overflow-hidden rounded-2xl border border-white/[0.07] bg-[#0d0d12]/90 p-1 backdrop-blur-xl">
        <a href="{{ route('feed.foryou') }}"
           @class([
               'relative flex items-center justify-center rounded-xl px-4 py-3 text-sm font-bold transition',
               'bg-white/[0.06] text-white' => $active === 'foryou',
               'text-zinc-500 hover:bg-white/[0.04] hover:text-zinc-100' => $active !== 'foryou',
           ])>
            {{ __('feed.for_you') }}
            @if ($active === 'foryou')
                <span class="absolute inset-x-6 bottom-0 h-0.5 rounded-full bg-gradient-to-r from-transparent via-pink-500 to-transparent"></span>
            @endif
        </a>

        <a href="{{ route('feed.following') }}"
           @class([
               'relative flex items-center justify-center rounded-xl px-4 py-3 text-sm font-bold transition',
               'bg-white/[0.06] text-white' => $active === 'following',
               'text-zinc-500 hover:bg-white/[0.04] hover:text-zinc-100' => $active !== 'following',
           ])>
            {{ __('feed.following') }}
            @if ($active === 'following')
                <span class="absolute inset-x-6 bottom-0 h-0.5 rounded-full bg-gradient-to-r from-transparent via-pink-500 to-transparent"></span>
            @endif
        </a>
    </nav>

    {{ $slot }}
</div>
