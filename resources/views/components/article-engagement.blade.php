@props([
    'article',
    'reactions' => null,
    'bookmark' => false,
    'bookmarkGroups' => null,
    'variant' => 'card',
])

@php
    $currentUser = auth()->user();
    $canInteract = $currentUser && $currentUser->hasVerifiedEmail();
    $reactionTypes = \App\Enums\ReactionType::cases();
    $isArticle = $variant === 'article';

    if ($reactions !== null) {
        $typeCounts = collect($reactions['counts'] ?? [])->map(fn ($count) => (int) $count);
        $activeReaction = $reactions['userReaction'] ?? null;
        $totalReactions = $typeCounts->sum();
    } else {
        $typeCounts = collect();
        $activeReaction = null;

        if ($currentUser) {
            $foundReaction = $article->reactions()->where('user_id', $currentUser->id)->first();
            $activeReaction = $foundReaction?->type;
        }

        $totalReactions = (int) ($article->reactions_count ?? $article->reactions()->count());

        if ($isArticle) {
            $typeCounts = $article->reactions()
                ->selectRaw('type, COUNT(*) as count')
                ->groupBy('type')
                ->pluck('count', 'type')
                ->map(fn ($count) => (int) $count);
        }
    }

    $activeReaction = $activeReaction instanceof \App\Enums\ReactionType
        ? $activeReaction->value
        : $activeReaction;

    if ($bookmark === false) {
        $bookmark = $currentUser
            ? $article->bookmarks()->with('group')->where('user_id', $currentUser->id)->first()
            : null;
    }

    $bookmarkGroups ??= once(fn () => $currentUser?->bookmarkGroups()->orderBy('name')->get() ?? collect());

    $activeType = $activeReaction ? \App\Enums\ReactionType::tryFrom($activeReaction) : null;

    $reactionPalette = [
        'like'  => '#3b82f6',
        'love'  => '#ec4899',
        'laugh' => '#f59e0b',
        'wow'   => '#a855f7',
        'sad'   => '#38bdf8',
        'angry' => '#f43f5e',
    ];

    $sortedTypeCounts = $typeCounts->filter(fn ($count) => $count > 0)->sortDesc();

    $bookmarkPayload = $bookmark ? [
        'id'         => $bookmark->id,
        'group_id'   => $bookmark->bookmark_group_id,
        'group_name' => $bookmark->group?->name ?? __('bookmarks.uncategorized'),
    ] : null;

    $errorMessage = app()->getLocale() === 'ar'
        ? 'حدث خطأ. حاول مرة أخرى.'
        : 'Something went wrong. Please try again.';
@endphp

<div @class([
         'text-sm',
         'mt-8 border-t border-white/[0.06] pt-5' => $isArticle,
     ])
     data-engagement
     data-article-id="{{ $article->id }}"
     data-reaction-url="{{ route('reactions.toggle', $article) }}"
     data-bookmark-url="{{ route('bookmarks.toggle', $article) }}"
     data-bookmark-move-url="{{ route('bookmarks.move', ['bookmark' => '__ID__']) }}"
     data-bookmark-remove-url="{{ route('bookmarks.destroy', ['bookmark' => '__ID__']) }}"
     data-active="{{ $activeReaction }}"
     data-total="{{ $totalReactions }}"
     data-counts="{{ json_encode($typeCounts) }}"
     data-bookmark="{{ json_encode($bookmarkPayload) }}">

    @if ($isArticle)
        <div data-reaction-summary
             aria-live="polite"
             @class([
                 'relative mb-3 overflow-hidden rounded-2xl border border-white/[0.07] bg-gradient-to-br from-white/[0.05] via-white/[0.02] to-transparent',
                 'hidden' => $totalReactions === 0,
             ])>
            <span class="pointer-events-none absolute -end-10 -top-12 h-28 w-28 rounded-full bg-pink-500/10 blur-3xl"></span>
            <span class="pointer-events-none absolute -bottom-12 -start-10 h-28 w-28 rounded-full bg-violet-500/10 blur-3xl"></span>

            <div class="relative px-4 py-4">
                <div class="flex flex-wrap items-center gap-x-5 gap-y-3">
                    <div class="flex items-center gap-3.5">
                        <div class="flex -space-x-2 rtl:space-x-reverse" data-reaction-stack>
                            @foreach ($sortedTypeCounts as $type => $count)
                                @php
                                    $bubbleType = \App\Enums\ReactionType::tryFrom((string) $type);
                                    $bubbleColor = $reactionPalette[$type] ?? '#ec4899';
                                @endphp

                                @if ($bubbleType)
                                    <span role="img"
                                          aria-label="{{ $bubbleType->label() }}: {{ $count }}"
                                          class="grid h-9 w-9 place-items-center rounded-full border-2 border-[#0b0b10] bg-gradient-to-br from-[#232330] to-[#101017] text-lg"
                                          style="box-shadow: 0 0 0 1px {{ $bubbleColor }}40, 0 12px 26px -14px {{ $bubbleColor }}aa;"
                                          title="{{ $bubbleType->label() }}: {{ $count }}">
                                        <span aria-hidden="true">{{ $bubbleType->emoji() }}</span>
                                    </span>
                                @endif
                            @endforeach
                        </div>

                        <div>
                            <p class="font-display text-2xl font-bold leading-none text-white" data-reaction-total>{{ $totalReactions }}</p>
                            <p class="mt-1 text-[9px] font-bold uppercase tracking-[0.2em] text-zinc-500">{{ __('feed.reactions') }}</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-1 sm:ms-auto" data-reaction-breakdown>
                        @foreach ($sortedTypeCounts as $type => $count)
                            @php
                                $chipType = \App\Enums\ReactionType::tryFrom((string) $type);
                                $chipColor = $reactionPalette[$type] ?? '#ec4899';
                            @endphp

                            @if ($chipType)
                                <span data-reaction-chip="{{ $chipType->value }}"
                                      aria-label="{{ $chipType->label() }}: {{ $count }}"
                                      title="{{ $chipType->label() }}: {{ $count }}"
                                      class="inline-flex items-center gap-1 rounded-full border border-white/[0.06] bg-white/[0.02] px-2 py-1 transition"
                                      @if ($activeReaction === $chipType->value)
                                          style="border-color: {{ $chipColor }}66; background-color: {{ $chipColor }}1f; box-shadow: 0 0 20px -10px {{ $chipColor }}cc;"
                                      @endif>
                                    <span class="text-sm leading-none" aria-hidden="true">{{ $chipType->emoji() }}</span>
                                    <span class="text-[11px] font-bold tabular-nums" style="color: {{ $chipColor }}" data-reaction-chip-count>{{ $count }}</span>
                                    <span class="hidden text-[9px] font-semibold text-zinc-500 sm:inline">{{ $chipType->label() }}</span>
                                </span>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="mt-3 flex h-1.5 gap-0.5 overflow-hidden rounded-full bg-white/[0.05]" data-reaction-meter aria-hidden="true">
                    @php
                        $meterTypes = collect($reactionTypes)
                            ->sortByDesc(fn ($reactionType) => (int) ($typeCounts[$reactionType->value] ?? 0));
                    @endphp

                    @foreach ($meterTypes as $segmentType)
                        @php
                            $segmentCount = (int) ($typeCounts[$segmentType->value] ?? 0);
                            $segmentColor = $reactionPalette[$segmentType->value] ?? '#ec4899';
                            $segmentWidth = $totalReactions > 0 ? round($segmentCount / $totalReactions * 100, 2) : 0;
                        @endphp

                        <span data-reaction-segment="{{ $segmentType->value }}"
                              @class([
                                  'h-full rounded-full transition-[width] duration-500 ease-out',
                                  'hidden' => $segmentCount === 0,
                              ])
                              style="width: {{ $segmentWidth }}%; background: linear-gradient(90deg, {{ $segmentColor }}, {{ $segmentColor }}b3); box-shadow: 0 0 12px {{ $segmentColor }}55;"
                              title="{{ $segmentType->label() }}: {{ $segmentCount }}"></span>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <div class="flex flex-wrap items-center gap-x-2.5 gap-y-2" data-js-only>
        @if ($canInteract)
            <button type="button"
                    data-react-button
                    data-active="{{ $activeReaction ? 'true' : 'false' }}"
                    aria-haspopup="menu"
                    aria-expanded="false"
                    aria-pressed="{{ $activeReaction ? 'true' : 'false' }}"
                    aria-label="{{ __('feed.reactions') }}"
                    @class([
                        'inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/[0.03] font-semibold text-zinc-400 transition duration-200 hover:border-pink-500/30 hover:bg-pink-500/10 hover:text-pink-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pink-500/40',
                        'px-3 py-1.5 text-xs' => ! $isArticle,
                        'px-4 py-2 text-sm' => $isArticle,
                    ])>
                <span data-react-emoji class="text-base leading-none">{{ $activeType?->emoji() ?? '👍' }}</span>
                <span data-react-label>{{ $activeType?->label() ?? __('reactions.like') }}</span>
                @unless ($isArticle)
                    <span data-react-count @class(['min-w-3 text-[11px] font-bold tabular-nums text-zinc-500', 'hidden' => $totalReactions === 0])>{{ $totalReactions }}</span>
                @endunless
            </button>
        @else
            <a href="{{ $currentUser ? route('verification.notice') : route('login') }}"
               class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/[0.03] font-semibold text-zinc-400 transition duration-200 hover:border-pink-500/30 hover:bg-pink-500/10 hover:text-pink-200 {{ $isArticle ? 'px-4 py-2 text-sm' : 'px-3 py-1.5 text-xs' }}"
               title="{{ $currentUser ? __('reactions.verify_to_react') : __('reactions.login_to_react') }}">
                <span class="text-base leading-none">👍</span>
                <span>{{ __('reactions.like') }}</span>
                @unless ($isArticle)
                    <span @class(['min-w-3 text-[11px] font-bold tabular-nums text-zinc-500', 'hidden' => $totalReactions === 0])>{{ $totalReactions }}</span>
                @endunless
            </a>
        @endif

        @if ($canInteract)
            <div class="ms-auto flex items-stretch overflow-hidden rounded-full border border-white/10 bg-white/[0.03] transition">
                <button type="button"
                        data-bookmark-button
                        data-saved="{{ $bookmark ? 'true' : 'false' }}"
                        aria-pressed="{{ $bookmark ? 'true' : 'false' }}"
                        class="group inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-zinc-400 transition hover:bg-white/[0.06] hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pink-500/40">
                    <svg data-bookmark-icon class="h-4 w-4 transition duration-300 group-hover:scale-110"
                         fill="{{ $bookmark ? 'currentColor' : 'none' }}"
                         stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                    <span data-bookmark-label>{{ $bookmark ? __('bookmarks.saved') : __('bookmarks.save') }}</span>
                </button>

                <button type="button"
                        data-bookmark-menu-button
                        aria-haspopup="menu"
                        aria-expanded="false"
                        aria-label="{{ __('bookmarks.bookmark_groups') }}"
                        class="grid w-8 place-items-center border-s border-white/10 text-zinc-500 transition hover:bg-white/[0.06] hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pink-500/40">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
            </div>
        @else
            <a href="{{ $currentUser ? route('verification.notice') : route('login') }}"
               class="ms-auto inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/[0.03] px-3 py-1.5 text-xs font-semibold text-zinc-400 transition hover:border-pink-500/30 hover:bg-pink-500/10 hover:text-pink-200">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                </svg>
                {{ __('bookmarks.save') }}
            </a>
        @endif
    </div>

    @if ($isArticle)
        @guest
            <p class="mt-3 text-xs text-zinc-600">
                <a href="{{ route('login') }}" class="font-semibold text-pink-400 hover:underline">
                    {{ __('auth.submit_login') }}
                </a>
                {{ __('reactions.login_to_react') }}
            </p>
        @endguest

        @auth
            @unless ($canInteract)
                <p class="mt-3 text-xs text-pink-300/70">{{ __('reactions.verify_to_react') }}</p>
            @endunless
        @endauth

        <noscript>
            <style>[data-js-only] { display: none !important; }</style>

            <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-white/[0.06] pt-4">
                <form method="POST" action="{{ route('reactions.toggle', $article) }}" class="flex flex-wrap items-center gap-2">
                    @csrf

                    @foreach ($reactionTypes as $type)
                        <button type="submit" name="type" value="{{ $type->value }}"
                                class="rounded-full border border-white/10 bg-white/[0.03] px-3 py-1.5 text-sm text-zinc-300 transition hover:border-pink-500/40">
                            {{ $type->emoji() }} {{ $type->label() }}
                        </button>
                    @endforeach
                </form>

                @if ($bookmark)
                    <form method="POST" action="{{ route('bookmarks.destroy', $bookmark) }}">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="rounded-full border border-rose-400/20 bg-rose-500/5 px-3 py-1.5 text-sm font-semibold text-rose-300/80 transition hover:border-rose-400/40 hover:text-rose-200">
                            {{ __('bookmarks.remove') }}
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('bookmarks.toggle', $article) }}">
                        @csrf

                        <button type="submit" class="rounded-full border border-white/10 bg-white/[0.03] px-3 py-1.5 text-sm font-semibold text-zinc-300 transition hover:border-pink-500/40">
                            {{ __('bookmarks.save') }}
                        </button>
                    </form>
                @endif
            </div>
        </noscript>
    @endif
</div>

@once
    <style>
        [data-react-button][data-active="true"] {
            border-color: rgba(236, 72, 153, .45);
            background: linear-gradient(135deg, rgba(236, 72, 153, .18), rgba(139, 92, 246, .14));
            color: #fbcfe8;
            box-shadow: 0 10px 30px -18px rgba(236, 72, 153, .7);
        }

        [data-react-button][data-active="true"]:hover {
            border-color: rgba(236, 72, 153, .65);
            background: linear-gradient(135deg, rgba(236, 72, 153, .26), rgba(139, 92, 246, .18));
        }

        [data-bookmark-button][data-saved="true"] {
            color: #fbcfe8;
        }

        [data-bookmark-button][data-saved="true"] [data-bookmark-icon] {
            filter: drop-shadow(0 0 8px rgba(236, 72, 153, .45));
        }

        [data-engagement][aria-busy="true"] {
            opacity: .7;
        }

        [data-picker-type][data-current="true"] {
            background: rgba(236, 72, 153, .12);
        }
    </style>

    <script>
        window.cairoEngagement = window.cairoEngagement || {
            csrf: @json(csrf_token()),
            newGroupUrl: @json(route('bookmark-groups.create')),
            groups: @json($bookmarkGroups->map(fn ($group) => ['id' => $group->id, 'name' => $group->name])->values()),
            reactions: @json(collect($reactionTypes)->map(fn ($type) => ['type' => $type->value, 'emoji' => $type->emoji(), 'label' => $type->label()])->values()),
            strings: {
                react: @json(__('reactions.like')),
                reactions: @json(__('feed.reactions')),
                save: @json(__('bookmarks.save')),
                saved: @json(__('bookmarks.saved')),
                bookmarkGroups: @json(__('bookmarks.bookmark_groups')),
                uncategorized: @json(__('bookmarks.uncategorized')),
                moved: @json(__('bookmarks.moved')),
                removed: @json(__('bookmarks.removed')),
                newGroup: @json(__('bookmarks.new_group')),
                remove: @json(__('bookmarks.remove')),
                failed: @json($errorMessage),
            },
        };
    </script>

    <script>
        (() => {
            'use strict';

            const boot = () => {
                const config = window.cairoEngagement;
                const roots = Array.from(document.querySelectorAll('[data-engagement]'));

                if (!config || roots.length === 0) return;

                const reactionMeta = new Map(config.reactions.map((reaction) => [reaction.type, reaction]));
                const reactionColors = {
                    like: '#3b82f6',
                    love: '#ec4899',
                    laugh: '#f59e0b',
                    wow: '#a855f7',
                    sad: '#38bdf8',
                    angry: '#f43f5e',
                };
                const state = new WeakMap();
                const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                const formatCount = (value) => Number(value).toLocaleString('en-US');

                const toastHost = document.createElement('div');
                toastHost.className = 'pointer-events-none fixed inset-x-0 bottom-6 z-[140] flex flex-col items-center gap-2 px-4';
                toastHost.setAttribute('aria-live', 'polite');
                document.body.appendChild(toastHost);

                const notify = (message, tone) => {
                    if (!message) return;

                    const toast = document.createElement('div');
                    toast.className = 'pointer-events-auto rounded-full border px-4 py-2 text-xs font-semibold shadow-2xl shadow-black/50 backdrop-blur-xl transition duration-300 ' +
                        (tone === 'error'
                            ? 'border-rose-400/25 bg-rose-500/15 text-rose-200'
                            : 'border-white/10 bg-[#101016]/95 text-zinc-100');
                    toast.textContent = message;
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateY(8px)';
                    toastHost.appendChild(toast);

                    requestAnimationFrame(() => {
                        toast.style.opacity = '1';
                        toast.style.transform = 'translateY(0)';
                    });

                    window.setTimeout(() => {
                        toast.style.opacity = '0';
                        toast.style.transform = 'translateY(8px)';
                        window.setTimeout(() => toast.remove(), 300);
                    }, 2800);
                };

                const readState = (node) => {
                    let counts = {};
                    let bookmark = null;

                    try {
                        counts = JSON.parse(node.dataset.counts || '{}');
                    } catch (error) {
                        counts = {};
                    }

                    if (Array.isArray(counts)) counts = {};

                    Object.keys(counts).forEach((key) => {
                        counts[key] = Number(counts[key]) || 0;
                    });

                    try {
                        bookmark = JSON.parse(node.dataset.bookmark || 'null');
                    } catch (error) {
                        bookmark = null;
                    }

                    return {
                        active: node.dataset.active || null,
                        total: Number(node.dataset.total) || 0,
                        counts,
                        bookmark,
                    };
                };

                const submit = async (root, url, data, method) => {
                    const body = new FormData();
                    body.append('_token', config.csrf);

                    if (method) body.append('_method', method);

                    Object.entries(data || {}).forEach(([key, value]) => {
                        if (value !== undefined && value !== null) {
                            body.append(key, String(value));
                        }
                    });

                    const response = await fetch(url, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body,
                    });

                    if (!response.ok) {
                        throw new Error('Request failed');
                    }

                    const html = await response.text();
                    const documentFragment = new DOMParser().parseFromString(html, 'text/html');
                    const fresh = documentFragment.querySelector(
                        '[data-engagement][data-article-id="' + root.dataset.articleId + '"]'
                    );

                    if (!fresh) {
                        throw new Error('State not found');
                    }

                    return readState(fresh);
                };

                roots.forEach((root) => {
                    state.set(root, {
                        ...readState(root),
                        busy: false,
                    });
                });

                const render = (root) => {
                    const current = state.get(root);
                    if (!current) return;

                    root.dataset.active = current.active || '';
                    root.dataset.total = String(current.total);
                    root.dataset.counts = JSON.stringify(current.counts);
                    root.dataset.bookmark = JSON.stringify(current.bookmark);

                    const active = current.active ? reactionMeta.get(current.active) : null;
                    const reactButton = root.querySelector('[data-react-button]');
                    const emoji = root.querySelector('[data-react-emoji]');
                    const label = root.querySelector('[data-react-label]');
                    const count = root.querySelector('[data-react-count]');
                    const totalLabel = root.querySelector('[data-reaction-total]');
                    const summary = root.querySelector('[data-reaction-summary]');
                    const breakdown = root.querySelector('[data-reaction-breakdown]');
                    const meter = root.querySelector('[data-reaction-meter]');
                    const stack = root.querySelector('[data-reaction-stack]');
                    const sortedCounts = Object.entries(current.counts)
                        .filter(([, value]) => Number(value) > 0)
                        .sort((a, b) => Number(b[1]) - Number(a[1]));

                    if (reactButton) {
                        reactButton.dataset.active = active ? 'true' : 'false';
                        reactButton.setAttribute('aria-pressed', active ? 'true' : 'false');
                        reactButton.setAttribute('aria-label', active ? active.label : config.strings.react);
                    }

                    if (emoji) emoji.textContent = active ? active.emoji : '👍';
                    if (label) label.textContent = active ? active.label : config.strings.react;

                    if (count) {
                        count.textContent = current.total;
                        count.classList.toggle('hidden', current.total === 0);
                    }

                    if (totalLabel) totalLabel.textContent = formatCount(current.total);
                    if (summary) summary.classList.toggle('hidden', current.total === 0);

                    if (stack) {
                        stack.innerHTML = '';

                        sortedCounts.slice(0, 4).forEach(([type, value]) => {
                            const meta = reactionMeta.get(type);
                            if (!meta) return;

                            const color = reactionColors[type] || '#ec4899';
                            const bubble = document.createElement('span');
                            bubble.className = 'grid h-9 w-9 place-items-center rounded-full border-2 border-[#0b0b10] bg-gradient-to-br from-[#232330] to-[#101017] text-lg';
                            bubble.style.boxShadow = '0 0 0 1px ' + color + '40, 0 12px 26px -14px ' + color + 'aa';
                            bubble.title = meta.label + ': ' + value;
                            bubble.setAttribute('role', 'img');
                            bubble.setAttribute('aria-label', meta.label + ': ' + value);

                            const glyph = document.createElement('span');
                            glyph.setAttribute('aria-hidden', 'true');
                            glyph.textContent = meta.emoji;

                            bubble.appendChild(glyph);
                            stack.appendChild(bubble);
                        });

                        stack.classList.toggle('hidden', current.total === 0);
                    }

                    if (breakdown) {
                        breakdown.innerHTML = '';

                        sortedCounts.forEach(([type, value]) => {
                            const meta = reactionMeta.get(type);
                            if (!meta) return;

                            const color = reactionColors[type] || '#ec4899';
                            const isActive = current.active === type;
                            const chip = document.createElement('span');
                            chip.dataset.reactionChip = type;
                            chip.title = meta.label + ': ' + value;
                            chip.setAttribute('aria-label', meta.label + ': ' + value);
                            chip.className = 'inline-flex items-center gap-1 rounded-full border border-white/[0.06] bg-white/[0.02] px-2 py-1 transition';

                            if (isActive) {
                                chip.style.borderColor = color + '66';
                                chip.style.backgroundColor = color + '1f';
                                chip.style.boxShadow = '0 0 20px -10px ' + color + 'cc';
                            }

                            const glyph = document.createElement('span');
                            glyph.className = 'text-sm leading-none';
                            glyph.setAttribute('aria-hidden', 'true');
                            glyph.textContent = meta.emoji;

                            const amount = document.createElement('span');
                            amount.className = 'text-[11px] font-bold tabular-nums';
                            amount.style.color = color;
                            amount.textContent = formatCount(value);

                            const action = document.createElement('span');
                            action.className = 'hidden text-[9px] font-semibold text-zinc-500 sm:inline';
                            action.textContent = meta.label;

                            chip.append(glyph, amount, action);
                            breakdown.appendChild(chip);
                        });

                        breakdown.classList.toggle('hidden', current.total === 0);
                    }

                    if (meter) {
                        const segments = Array.from(meter.querySelectorAll('[data-reaction-segment]'));

                        segments
                            .sort((a, b) => Number(current.counts[b.dataset.reactionSegment] || 0) - Number(current.counts[a.dataset.reactionSegment] || 0))
                            .forEach((segment) => {
                                const type = segment.dataset.reactionSegment;
                                const value = Number(current.counts[type] || 0);
                                const meta = reactionMeta.get(type);

                                segment.classList.toggle('hidden', value === 0);
                                segment.style.width = current.total > 0 ? ((value / current.total) * 100).toFixed(2) + '%' : '0%';
                                segment.title = (meta ? meta.label : type) + ': ' + value;
                                meter.appendChild(segment);
                            });

                        meter.classList.toggle('hidden', current.total === 0);
                    }

                    const bookmarkButton = root.querySelector('[data-bookmark-button]');
                    const bookmarkLabel = root.querySelector('[data-bookmark-label]');
                    const bookmarkIcon = root.querySelector('[data-bookmark-icon]');
                    const saved = !!current.bookmark;

                    if (bookmarkButton) {
                        bookmarkButton.dataset.saved = saved ? 'true' : 'false';
                        bookmarkButton.setAttribute('aria-pressed', saved ? 'true' : 'false');

                        if (saved && current.bookmark.group_name) {
                            bookmarkButton.title = current.bookmark.group_name;
                        } else {
                            bookmarkButton.removeAttribute('title');
                        }
                    }

                    if (bookmarkLabel) bookmarkLabel.textContent = saved ? config.strings.saved : config.strings.save;
                    if (bookmarkIcon) bookmarkIcon.setAttribute('fill', saved ? 'currentColor' : 'none');
                };

                const burst = (root, type) => {
                    if (reduceMotion) return;

                    const button = root.querySelector('[data-react-button]');
                    const meta = reactionMeta.get(type);
                    if (!button || !meta) return;

                    const rect = button.getBoundingClientRect();

                    for (let index = 0; index < 3; index += 1) {
                        const particle = document.createElement('span');
                        particle.className = 'pointer-events-none fixed z-[150] select-none text-lg';
                        particle.textContent = meta.emoji;
                        particle.style.left = (rect.left + rect.width / 2) + 'px';
                        particle.style.top = (rect.top + rect.height / 2) + 'px';
                        document.body.appendChild(particle);

                        const angle = (Math.PI * 2 * index) / 3 + Math.random();
                        const distance = 26 + Math.random() * 24;

                        particle.animate([
                            { transform: 'translate(-50%, -50%) scale(.5)', opacity: 0 },
                            { transform: 'translate(-50%, -50%) scale(1.1)', opacity: 1, offset: .3 },
                            {
                                transform: 'translate(calc(-50% + ' + (Math.cos(angle) * distance) + 'px), calc(-50% + ' + (Math.sin(angle) * distance - 14) + 'px)) scale(.6)',
                                opacity: 0,
                            },
                        ], { duration: 620, easing: 'cubic-bezier(.2,.8,.2,1)' }).onfinish = () => particle.remove();
                    }

                    button.animate([
                        { transform: 'scale(1)' },
                        { transform: 'scale(1.08)' },
                        { transform: 'scale(1)' },
                    ], { duration: 280, easing: 'ease-out' });
                };

                const react = async (root, type) => {
                    const current = state.get(root);
                    if (!current || current.busy) return;

                    const previous = { active: current.active, total: current.total, counts: { ...current.counts } };
                    const next = current.active === type ? null : type;

                    if (current.active) {
                        if (Object.prototype.hasOwnProperty.call(current.counts, current.active)) {
                            current.counts[current.active] = Math.max(0, Number(current.counts[current.active] || 0) - 1);
                        }
                        current.total = Math.max(0, current.total - 1);
                    }

                    if (next) {
                        current.counts[next] = Number(current.counts[next] || 0) + 1;
                        current.total += 1;
                    }

                    current.active = next;
                    render(root);

                    if (next) burst(root, next);

                    current.busy = true;
                    root.setAttribute('aria-busy', 'true');

                    try {
                        Object.assign(current, await submit(root, root.dataset.reactionUrl, { type }));
                        render(root);
                    } catch (error) {
                        current.active = previous.active;
                        current.total = previous.total;
                        current.counts = previous.counts;
                        render(root);
                        notify(config.strings.failed, 'error');
                    } finally {
                        current.busy = false;
                        root.removeAttribute('aria-busy');
                    }
                };

                const picker = document.createElement('div');
                picker.className = 'fixed z-[130] items-end gap-1 rounded-2xl border border-white/10 bg-[#14141b]/95 p-2 shadow-2xl shadow-black/70 backdrop-blur-xl';
                picker.setAttribute('role', 'menu');
                picker.setAttribute('aria-label', config.strings.reactions);
                picker.style.display = 'none';

                config.reactions.forEach((reaction) => {
                    const option = document.createElement('button');
                    option.type = 'button';
                    option.dataset.pickerType = reaction.type;
                    option.setAttribute('role', 'menuitemradio');
                    option.setAttribute('aria-checked', 'false');
                    option.setAttribute('aria-label', reaction.label);
                    option.title = reaction.label;
                    option.className = 'group flex flex-col items-center gap-0.5 rounded-xl px-1.5 py-1 text-zinc-400 transition duration-150 hover:-translate-y-1 hover:bg-white/[0.06] hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pink-500/40';

                    const optionEmoji = document.createElement('span');
                    optionEmoji.className = 'text-2xl leading-none';
                    optionEmoji.textContent = reaction.emoji;

                    const optionLabel = document.createElement('span');
                    optionLabel.className = 'text-[9px] font-semibold opacity-0 transition group-hover:opacity-100';
                    optionLabel.textContent = reaction.label;

                    option.append(optionEmoji, optionLabel);
                    picker.appendChild(option);
                });

                document.body.appendChild(picker);

                const menu = document.createElement('div');
                menu.className = 'fixed z-[130] w-64 rounded-2xl border border-white/10 bg-[#101016]/95 p-1.5 shadow-2xl shadow-black/60 backdrop-blur-xl';
                menu.setAttribute('role', 'menu');
                menu.setAttribute('aria-label', config.strings.bookmarkGroups);
                menu.style.display = 'none';
                document.body.appendChild(menu);

                let pickerRoot = null;
                let menuRoot = null;
                let closeTimer = null;
                let hoverTimer = null;

                const place = (anchor, panel, align) => {
                    panel.style.visibility = 'hidden';
                    panel.style.display = align === 'center' ? 'flex' : 'block';

                    const rect = anchor.getBoundingClientRect();
                    const panelRect = panel.getBoundingClientRect();

                    let top = rect.top - panelRect.height - 10;

                    if (top < 8) {
                        top = rect.bottom + 10;
                    }

                    if (top + panelRect.height > window.innerHeight - 8) {
                        top = Math.max(8, window.innerHeight - panelRect.height - 8);
                    }

                    let left = align === 'end'
                        ? rect.right - panelRect.width
                        : rect.left + (rect.width - panelRect.width) / 2;

                    left = Math.max(8, Math.min(left, window.innerWidth - panelRect.width - 8));

                    panel.style.top = top + 'px';
                    panel.style.left = left + 'px';
                    panel.style.visibility = '';
                };

                const closePicker = () => {
                    picker.style.display = 'none';
                    pickerRoot = null;
                    roots.forEach((root) => root.querySelector('[data-react-button]')?.setAttribute('aria-expanded', 'false'));
                };

                const openPicker = (root, anchor) => {
                    window.clearTimeout(closeTimer);
                    closeMenu();
                    pickerRoot = root;

                    const current = state.get(root);
                    picker.querySelectorAll('[data-picker-type]').forEach((option) => {
                        const isCurrent = current && current.active === option.dataset.pickerType;
                        option.dataset.current = isCurrent ? 'true' : 'false';
                        option.setAttribute('aria-checked', isCurrent ? 'true' : 'false');
                    });

                    anchor.setAttribute('aria-expanded', 'true');
                    place(anchor, picker, 'center');

                    if (!reduceMotion) {
                        picker.animate([
                            { opacity: 0, transform: 'translateY(6px) scale(.96)' },
                            { opacity: 1, transform: 'translateY(0) scale(1)' },
                        ], { duration: 160, easing: 'ease-out' });
                    }
                };

                const closeMenu = (focusButton) => {
                    const root = menuRoot;
                    menu.style.display = 'none';
                    menuRoot = null;
                    roots.forEach((item) => item.querySelector('[data-bookmark-menu-button]')?.setAttribute('aria-expanded', 'false'));

                    if (focusButton && root) {
                        root.querySelector('[data-bookmark-menu-button]')?.focus({ preventScroll: true });
                    }
                };

                const applyState = (root, data) => {
                    const current = state.get(root);
                    if (!current) return;

                    current.active = data.active;
                    current.total = data.total;
                    current.counts = data.counts;
                    current.bookmark = data.bookmark;
                    render(root);
                };

                const toggleBookmark = async (root) => {
                    const current = state.get(root);
                    if (!current || current.busy) return;

                    const previous = current.bookmark ? { ...current.bookmark } : null;
                    const wasSaved = !!current.bookmark;

                    current.busy = true;
                    root.setAttribute('aria-busy', 'true');

                    if (wasSaved && previous?.id) {
                        current.bookmark = null;
                        render(root);

                        try {
                            const data = await submit(root, root.dataset.bookmarkRemoveUrl.replace('__ID__', previous.id), {}, 'DELETE');
                            applyState(root, data);
                            notify(config.strings.removed);
                        } catch (error) {
                            current.bookmark = previous;
                            render(root);
                            notify(config.strings.failed, 'error');
                        }
                    } else {
                        current.bookmark = { id: null, group_id: null, group_name: config.strings.uncategorized };
                        render(root);

                        try {
                            const data = await submit(root, root.dataset.bookmarkUrl, {});
                            applyState(root, data);
                            notify(config.strings.saved);
                        } catch (error) {
                            current.bookmark = previous;
                            render(root);
                            notify(config.strings.failed, 'error');
                        }
                    }

                    current.busy = false;
                    root.removeAttribute('aria-busy');
                };

                const chooseGroup = async (root, id, name) => {
                    const current = state.get(root);
                    if (!current || current.busy) return;

                    const previous = current.bookmark ? { ...current.bookmark } : null;

                    current.bookmark = {
                        id: previous?.id || null,
                        group_id: id === '' ? null : Number(id),
                        group_name: name || config.strings.uncategorized,
                    };
                    closeMenu();
                    render(root);

                    current.busy = true;
                    root.setAttribute('aria-busy', 'true');

                    try {
                        const data = previous?.id
                            ? await submit(root, root.dataset.bookmarkMoveUrl.replace('__ID__', previous.id), { bookmark_group_id: id }, 'PATCH')
                            : await submit(root, root.dataset.bookmarkUrl, id === '' ? {} : { bookmark_group_id: id });

                        applyState(root, data);
                        notify(previous?.id ? config.strings.moved : config.strings.saved);
                    } catch (error) {
                        current.bookmark = previous;
                        render(root);
                        notify(config.strings.failed, 'error');
                    } finally {
                        current.busy = false;
                        root.removeAttribute('aria-busy');
                    }
                };

                const removeBookmark = async (root) => {
                    const current = state.get(root);
                    if (!current || current.busy || !current.bookmark?.id) return;

                    const previous = { ...current.bookmark };
                    current.bookmark = null;
                    closeMenu();
                    render(root);

                    current.busy = true;
                    root.setAttribute('aria-busy', 'true');

                    try {
                        const data = await submit(root, root.dataset.bookmarkRemoveUrl.replace('__ID__', previous.id), {}, 'DELETE');
                        applyState(root, data);
                        notify(config.strings.removed);
                    } catch (error) {
                        current.bookmark = previous;
                        render(root);
                        notify(config.strings.failed, 'error');
                    } finally {
                        current.busy = false;
                        root.removeAttribute('aria-busy');
                    }
                };

                const openMenu = (root, anchor) => {
                    closePicker();
                    menuRoot = root;

                    const current = state.get(root);
                    menu.innerHTML = '';

                    const heading = document.createElement('p');
                    heading.className = 'px-3 pb-1 pt-2 text-[10px] font-bold uppercase tracking-[0.18em] text-zinc-600';
                    heading.textContent = config.strings.bookmarkGroups;
                    menu.appendChild(heading);

                    const list = document.createElement('div');
                    list.className = 'max-h-56 overflow-y-auto';
                    menu.appendChild(list);

                    const makeItem = (id, name) => {
                        const option = document.createElement('button');
                        const checked = current.bookmark && String(current.bookmark.group_id || '') === String(id);

                        option.type = 'button';
                        option.dataset.folderId = id;
                        option.dataset.folderName = name;
                        option.setAttribute('role', 'menuitemradio');
                        option.setAttribute('aria-checked', checked ? 'true' : 'false');
                        option.className = 'flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-start text-xs font-semibold transition hover:bg-white/[0.06] hover:text-white focus-visible:bg-white/[0.06] focus-visible:outline-none ' +
                            (checked ? 'bg-pink-500/10 text-pink-200' : 'text-zinc-400');

                        const icon = document.createElement('span');
                        icon.className = 'grid h-7 w-7 shrink-0 place-items-center rounded-lg border border-white/10 bg-white/[0.03] text-zinc-500';
                        icon.innerHTML = '<svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/></svg>';

                        const label = document.createElement('span');
                        label.className = 'min-w-0 flex-1 truncate';
                        label.textContent = name;

                        const check = document.createElement('span');
                        check.className = 'text-pink-300 ' + (checked ? '' : 'opacity-0');
                        check.textContent = '✓';

                        option.append(icon, label, check);
                        option.addEventListener('click', (event) => {
                            event.preventDefault();
                            event.stopPropagation();
                            chooseGroup(root, id, name);
                        });

                        return option;
                    };

                    list.appendChild(makeItem('', config.strings.uncategorized));
                    config.groups.forEach((group) => list.appendChild(makeItem(String(group.id), group.name)));

                    const footer = document.createElement('div');
                    footer.className = 'mt-1 border-t border-white/[0.06] p-1 pt-1.5';

                    const newGroup = document.createElement('a');
                    newGroup.href = config.newGroupUrl;
                    newGroup.className = 'flex items-center gap-2 rounded-xl px-3 py-2 text-xs font-semibold text-zinc-500 transition hover:bg-white/[0.05] hover:text-pink-200';
                    newGroup.textContent = '+ ' + config.strings.newGroup;
                    footer.appendChild(newGroup);

                    if (current.bookmark?.id) {
                        const remove = document.createElement('button');
                        remove.type = 'button';
                        remove.className = 'flex w-full items-center gap-2 rounded-xl px-3 py-2 text-xs font-semibold text-rose-300/80 transition hover:bg-rose-500/10 hover:text-rose-200';
                        remove.textContent = config.strings.remove;
                        remove.addEventListener('click', (event) => {
                            event.preventDefault();
                            event.stopPropagation();
                            removeBookmark(root);
                        });
                        footer.appendChild(remove);
                    }

                    menu.appendChild(footer);
                    anchor.setAttribute('aria-expanded', 'true');
                    place(anchor, menu, 'end');
                    menu.querySelector('[data-folder-id]')?.focus({ preventScroll: true });

                    if (!reduceMotion) {
                        menu.animate([
                            { opacity: 0, transform: 'translateY(6px) scale(.97)' },
                            { opacity: 1, transform: 'translateY(0) scale(1)' },
                        ], { duration: 160, easing: 'ease-out' });
                    }
                };

                roots.forEach((root) => {
                    const reactButton = root.querySelector('[data-react-button]');
                    const bookmarkButton = root.querySelector('[data-bookmark-button]');
                    const menuButton = root.querySelector('[data-bookmark-menu-button]');

                    if (reactButton) {
                        reactButton.addEventListener('click', (event) => {
                            event.preventDefault();
                            event.stopPropagation();

                            if (pickerRoot !== root || picker.style.display === 'none') {
                                openPicker(root, reactButton);
                            }
                        });

                        reactButton.addEventListener('pointerenter', (event) => {
                            if (event.pointerType !== 'mouse') return;

                            window.clearTimeout(hoverTimer);
                            hoverTimer = window.setTimeout(() => openPicker(root, reactButton), 120);
                        });

                        reactButton.addEventListener('pointerleave', (event) => {
                            if (event.pointerType !== 'mouse') return;

                            window.clearTimeout(hoverTimer);
                            closeTimer = window.setTimeout(closePicker, 240);
                        });
                    }

                    if (bookmarkButton) {
                        bookmarkButton.addEventListener('click', (event) => {
                            event.preventDefault();
                            event.stopPropagation();
                            toggleBookmark(root);
                        });
                    }

                    if (menuButton) {
                        menuButton.addEventListener('click', (event) => {
                            event.preventDefault();
                            event.stopPropagation();

                            if (menuRoot === root && menu.style.display !== 'none') {
                                closeMenu();
                            } else {
                                openMenu(root, menuButton);
                            }
                        });
                    }

                    render(root);
                });

                picker.addEventListener('click', (event) => {
                    const option = event.target.closest('[data-picker-type]');
                    if (!option || !pickerRoot) return;

                    event.preventDefault();
                    event.stopPropagation();
                    const root = pickerRoot;
                    const type = option.dataset.pickerType;
                    closePicker();
                    react(root, type);
                });

                picker.addEventListener('pointerenter', () => window.clearTimeout(closeTimer));
                picker.addEventListener('pointerleave', () => {
                    closeTimer = window.setTimeout(closePicker, 240);
                });

                document.addEventListener('click', (event) => {
                    if (pickerRoot && !event.target.closest('[data-react-button]')) {
                        closePicker();
                    }

                    if (menuRoot && !menu.contains(event.target) && !event.target.closest('[data-bookmark-menu-button]')) {
                        closeMenu();
                    }
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key !== 'Escape') return;

                    if (pickerRoot) closePicker();
                    if (menuRoot) closeMenu(true);
                });

                window.addEventListener('scroll', () => {
                    closePicker();
                    closeMenu();
                }, { passive: true });

                window.addEventListener('resize', () => {
                    closePicker();
                    closeMenu();
                });
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', boot);
            } else {
                boot();
            }
        })();
    </script>
@endonce
