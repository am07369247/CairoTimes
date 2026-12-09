<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#08080c">
    <title>@yield('title', config('app.name'))</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('brand-favicon.svg') }}?v=2">
    <link rel="icon" type="image/x-icon" href="{{ asset('brand-favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('brand-touch-icon.png') }}?v=2">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        amber: {
                            50: '#fafafa', 100: '#f4f4f5', 200: '#e4e4e7', 300: '#f9a8d4',
                            400: '#f472b6', 500: '#ec4899', 600: '#db2777', 700: '#be185d',
                            800: '#9d174d', 900: '#831843', 950: '#2a0a1a',
                        },
                        red: {
                            50: '#fff1f2', 100: '#ffe4e6', 200: '#fecdd3', 300: '#fda4af',
                            400: '#fb7185', 500: '#f43f5e', 600: '#e11d48', 700: '#be123c',
                            800: '#9f1239', 900: '#881337', 950: '#4c0519',
                        },
                        orange: {
                            50: '#f5f3ff', 100: '#ede9fe', 200: '#ddd6fe', 300: '#c4b5fd',
                            400: '#a78bfa', 500: '#8b5cf6', 600: '#7c3aed', 700: '#6d28d9',
                            800: '#5b21b6', 900: '#4c1d95', 950: '#2e1065',
                        },
                        yellow: {
                            50: '#faf5ff', 100: '#f3e8ff', 200: '#e9d5ff', 300: '#d8b4fe',
                            400: '#c084fc', 500: '#a855f7', 600: '#9333ea', 700: '#7e22ce',
                            800: '#6b21a8', 900: '#581c87', 950: '#3b0764',
                        },
                    },
                    fontFamily: {
                        sans: ['Inter', 'Cairo', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        display: ['Space Grotesk', 'Cairo', 'ui-sans-serif', 'sans-serif'],
                    },
                },
            },
        };
    </script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|space-grotesk:500,600,700|cairo:400,600,700,900" rel="stylesheet">

    <style>
        :root {
            --bg: #08080c;
            --surface: #101015;
            --surface-2: #14141b;
            --line: rgba(255, 255, 255, .07);
            --muted: #a1a1aa;
            --pink: #ec4899;
            --violet: #8b5cf6;
        }

        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', 'Cairo', system-ui, sans-serif;
            background-color: var(--bg);
            color: #f4f4f5;
        }
        html[dir="rtl"] body { font-family: 'Cairo', 'Inter', sans-serif; }

        .font-display { font-family: 'Space Grotesk', 'Cairo', sans-serif; letter-spacing: -0.02em; }
        html[dir="rtl"] .font-display { font-family: 'Cairo', sans-serif; letter-spacing: 0; }

        ::selection { background: rgba(236, 72, 153, .35); color: #fff; }
        ::-webkit-scrollbar { width: 10px; height: 10px; }
        ::-webkit-scrollbar-track { background: #08080c; }
        ::-webkit-scrollbar-thumb { background: #26262f; border-radius: 999px; border: 2px solid #08080c; }
        ::-webkit-scrollbar-thumb:hover { background: #3f3f46; }

        .bg-grid {
            background-image:
                linear-gradient(rgba(255, 255, 255, .035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, .035) 1px, transparent 1px);
            background-size: 56px 56px;
            -webkit-mask-image: radial-gradient(ellipse 85% 60% at 50% 0%, #000 35%, transparent 100%);
            mask-image: radial-gradient(ellipse 85% 60% at 50% 0%, #000 35%, transparent 100%);
        }
        .glow-pink { background: radial-gradient(circle, rgba(236, 72, 153, .16) 0%, transparent 65%); }
        .glow-violet { background: radial-gradient(circle, rgba(139, 92, 246, .14) 0%, transparent 65%); }

        @keyframes pulse-dot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: .45; transform: scale(.85); }
        }
        .pulse-dot { animation: pulse-dot 2s ease-in-out infinite; }

        @keyframes fade-up {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-up { animation: fade-up .5s cubic-bezier(.16, 1, .3, 1) both; }

        .surface {
            background: rgba(16, 16, 21, .82);
            border: 1px solid var(--line);
            backdrop-filter: blur(18px);
        }

        .btn-primary {
            display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
            border-radius: .65rem; padding: .65rem 1rem;
            background: linear-gradient(135deg, #ec4899, #8b5cf6);
            color: #fff; font-size: .875rem; font-weight: 700;
            box-shadow: 0 10px 30px -12px rgba(236, 72, 153, .65);
            transition: transform .2s ease, box-shadow .2s ease, filter .2s ease;
        }
        .btn-primary:hover { transform: translateY(-1px); filter: brightness(1.08); box-shadow: 0 14px 34px -12px rgba(236, 72, 153, .8); }

        .btn-ghost {
            display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
            border-radius: .65rem; padding: .65rem 1rem;
            border: 1px solid var(--line); background: rgba(255, 255, 255, .03);
            color: #d4d4d8; font-size: .875rem; font-weight: 600;
            transition: border-color .2s ease, background .2s ease, color .2s ease;
        }
        .btn-ghost:hover { border-color: rgba(255, 255, 255, .16); background: rgba(255, 255, 255, .06); color: #fff; }

        .section-label {
            display: flex; align-items: center; gap: .5rem;
            font-size: .68rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .18em; color: #a1a1aa;
        }
        .section-label::before {
            content: ''; width: 8px; height: 8px; border-radius: 2px;
            background: linear-gradient(135deg, #ec4899, #8b5cf6);
            box-shadow: 0 0 14px rgba(236, 72, 153, .55);
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .fade-up, .pulse-dot { animation: none !important; }
        }

        /* ── Dark-mode compatibility for the existing admin content ── */
        .admin-content .bg-white { background-color: #101015 !important; }
        .admin-content .bg-white\/95 { background-color: rgba(16, 16, 21, .92) !important; }
        .admin-content .hover\:bg-white:hover { background-color: #16161d !important; }
        .admin-content .bg-gray-50 { background-color: #0b0b10 !important; }
        .admin-content .bg-gray-100 { background-color: #16161d !important; }
        .admin-content .bg-gray-200 { background-color: #26262f !important; }
        .admin-content .hover\:bg-gray-50:hover { background-color: #16161d !important; }
        .admin-content .hover\:bg-gray-100:hover { background-color: #1a1a22 !important; }

        .admin-content .text-gray-900 { color: #f4f4f5 !important; }
        .admin-content .text-gray-800 { color: #e4e4e7 !important; }
        .admin-content .text-gray-700 { color: #d4d4d8 !important; }
        .admin-content .text-gray-600 { color: #c4c4cc !important; }
        .admin-content .text-gray-500 { color: #a1a1aa !important; }
        .admin-content .text-gray-400 { color: #8b8b96 !important; }
        .admin-content .text-gray-300 { color: #52525b !important; }

        .admin-content .border-gray-100 { border-color: rgba(255, 255, 255, .06) !important; }
        .admin-content .border-gray-200 { border-color: rgba(255, 255, 255, .08) !important; }
        .admin-content .border-gray-300 { border-color: rgba(255, 255, 255, .12) !important; }
        .admin-content .divide-gray-100 > :not([hidden]) ~ :not([hidden]) { border-color: rgba(255, 255, 255, .06) !important; }
        .admin-content .ring-gray-200 { --tw-ring-color: rgba(255, 255, 255, .08) !important; }

        .admin-content .bg-red-50 { background-color: rgba(244, 63, 94, .10) !important; }
        .admin-content .bg-red-100 { background-color: rgba(244, 63, 94, .14) !important; }
        .admin-content .text-red-800 { color: #fda4af !important; }
        .admin-content .bg-green-50 { background-color: rgba(16, 185, 129, .10) !important; }
        .admin-content .bg-green-100 { background-color: rgba(16, 185, 129, .14) !important; }
        .admin-content .text-green-800 { color: #6ee7b7 !important; }
        .admin-content .bg-amber-50 { background-color: rgba(236, 72, 153, .10) !important; }
        .admin-content .text-amber-800 { color: #f9a8d4 !important; }
        .admin-content .bg-yellow-100 { background-color: rgba(234, 179, 8, .12) !important; }
        .admin-content .text-yellow-700 { color: #fde68a !important; }
        .admin-content .bg-blue-50 { background-color: rgba(59, 130, 246, .10) !important; }
        .admin-content .bg-blue-100 { background-color: rgba(59, 130, 246, .14) !important; }
        .admin-content .text-blue-700 { color: #93c5fd !important; }
        .admin-content .bg-emerald-50 { background-color: rgba(16, 185, 129, .10) !important; }
        .admin-content .text-emerald-700 { color: #6ee7b7 !important; }

        .admin-content input:not([type="checkbox"]):not([type="radio"]),
        .admin-content textarea,
        .admin-content select {
            background-color: #14141b !important;
            border-color: rgba(255, 255, 255, .10) !important;
            color: #f4f4f5 !important;
        }
        .admin-content select option { background-color: #14141b; color: #f4f4f5; }
        .admin-content input::placeholder, .admin-content textarea::placeholder { color: #71717a; }
        .admin-content input[type="checkbox"], .admin-content input[type="radio"] {
            background-color: #14141b;
            border-color: rgba(255, 255, 255, .18);
            accent-color: #ec4899;
        }

        .admin-content .shadow-2xl,
        .admin-content .shadow-xl,
        .admin-content .shadow-lg { box-shadow: 0 24px 60px -28px rgba(0, 0, 0, .9) !important; }
    </style>
</head>
<body class="admin-shell min-h-screen bg-[#08080c] text-zinc-100 antialiased">

    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute inset-0 bg-grid"></div>
        <div class="absolute -top-48 left-1/2 h-[620px] w-[980px] -translate-x-1/2 glow-pink"></div>
        <div class="absolute -bottom-48 -right-40 h-[520px] w-[520px] glow-violet"></div>
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-pink-500/30 to-transparent"></div>
    </div>

    <div class="relative z-10 flex min-h-screen">

        {{-- Desktop sidebar --}}
        <aside class="hidden w-64 flex-shrink-0 flex-col border-e border-white/[0.06] bg-[#0b0b10]/80 backdrop-blur-2xl md:sticky md:top-0 md:flex md:h-screen">

            <div class="border-b border-white/[0.06] p-5">
                <a href="{{ route('admin.dashboard') }}" class="group flex items-center gap-3">
                    <img src="{{ asset('logo.png') }}" alt="CairoTimes"
                         class="h-10 w-10 rounded-full shadow-lg shadow-red-950/40 ring-1 ring-white/10 transition group-hover:brightness-110">
                    <div class="min-w-0">
                        <div class="font-display text-sm font-bold tracking-[0.18em] text-white">CAIRO<span class="text-pink-400">TIMES</span></div>
                        <div class="mt-0.5 flex items-center gap-1.5 text-[9px] uppercase tracking-[0.22em] text-zinc-500">
                            <span class="h-1 w-1 rounded-full bg-emerald-400 pulse-dot"></span>
                            {{ __('admin.panel') }}
                        </div>
                    </div>
                </a>
            </div>

            <nav class="scrollbar-thin flex-1 space-y-1 overflow-y-auto p-3">
                <div class="px-3 py-2 text-[10px] font-semibold uppercase tracking-[0.2em] text-zinc-600">{{ __('admin.nav_section_main') }}</div>

                @php
                    $navItems = [
                        ['route' => 'admin.dashboard',        'label' => __('admin.nav_dashboard'),  'prefix' => 'admin.dashboard',  'icon' => 'grid'],
                        ['route' => 'admin.categories.index', 'label' => __('admin.nav_categories'), 'prefix' => 'admin.categories', 'icon' => 'folder'],
                        ['route' => 'admin.articles.index',   'label' => __('admin.nav_articles'),   'prefix' => 'admin.articles',   'icon' => 'article'],
                        ['route' => 'admin.tags.index',       'label' => __('admin.nav_tags'),       'prefix' => 'admin.tags',       'icon' => 'tag'],
                        ['route' => 'admin.comments.index',   'label' => __('admin.nav_comments'),   'prefix' => 'admin.comments',   'icon' => 'comment'],
                        ['route' => 'admin.users.index',      'label' => __('admin.nav_users'),      'prefix' => 'admin.users',      'icon' => 'users'],
                        ['route' => 'admin.media.index',      'label' => __('admin.nav_media'),      'prefix' => 'admin.media',      'icon' => 'image'],
                        ['route' => 'admin.reactions.index',  'label' => __('admin.nav_reactions'),  'prefix' => 'admin.reactions',  'icon' => 'heart'],
                        ['route' => 'admin.bookmarks.index',  'label' => __('admin.nav_bookmarks'),  'prefix' => 'admin.bookmarks',  'icon' => 'bookmark'],
                    ];
                @endphp

                @foreach ($navItems as $item)
                    @php $isActive = request()->routeIs($item['prefix'] . '*'); @endphp
                    <a href="{{ route($item['route']) }}"
                       @class([
                           'group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition-all duration-150',
                           'bg-white/[0.06] font-semibold text-white ring-1 ring-inset ring-white/10 shadow-lg shadow-black/20' => $isActive,
                           'text-zinc-500 hover:bg-white/[0.04] hover:text-zinc-100' => ! $isActive,
                       ])>
                        <div @class([
                            'flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-lg transition',
                            'bg-gradient-to-br from-pink-500/25 to-violet-500/25 text-pink-300' => $isActive,
                            'bg-white/[0.04] text-zinc-500 group-hover:bg-white/[0.07] group-hover:text-zinc-300' => ! $isActive,
                        ])>
                            @if ($item['icon'] === 'grid')
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                                </svg>
                            @elseif ($item['icon'] === 'folder')
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                </svg>
                            @elseif ($item['icon'] === 'tag')
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                            @elseif ($item['icon'] === 'article')
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            @elseif ($item['icon'] === 'comment')
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                            @elseif ($item['icon'] === 'users')
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            @elseif ($item['icon'] === 'image')
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            @elseif ($item['icon'] === 'heart')
                                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                            @elseif ($item['icon'] === 'bookmark')
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                </svg>
                            @endif
                        </div>
                        <span class="flex-1">{{ $item['label'] }}</span>
                        @if ($isActive)
                            <span class="h-1.5 w-1.5 rounded-full bg-pink-400 shadow-[0_0_10px_rgba(236,72,153,.8)]"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="space-y-2 border-t border-white/[0.06] p-3">
                <div class="flex items-center gap-1 rounded-xl border border-white/[0.06] bg-white/[0.02] p-1" aria-label="{{ __('articles.language') }}">
                    @foreach (config('app.available_locales') as $code => $name)
                        <a href="{{ request()->fullUrlWithQuery(['lang' => $code]) }}"
                           title="{{ $name }}"
                           @class([
                               'flex-1 rounded-lg px-2 py-1.5 text-center text-[10px] font-bold uppercase tracking-[0.14em] transition',
                               'bg-gradient-to-r from-pink-500 to-violet-500 text-white shadow-lg shadow-pink-500/20' => app()->getLocale() === $code,
                               'text-zinc-500 hover:bg-white/[0.04] hover:text-zinc-200' => app()->getLocale() !== $code,
                           ])>
                            {{ $code }}
                        </a>
                    @endforeach
                </div>

                <div class="flex items-center gap-2.5 rounded-xl bg-white/[0.03] p-2">
                    <div class="grid h-9 w-9 flex-shrink-0 place-items-center rounded-full bg-gradient-to-br from-pink-500 to-violet-600 text-sm font-bold text-white shadow-lg shadow-pink-500/20">
                        {{ mb_substr(auth()->user()->firstname, 0, 1) }}{{ mb_substr(auth()->user()->lastname, 0, 1) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="truncate text-sm font-semibold text-zinc-100">{{ auth()->user()->firstname }}</div>
                        <div class="flex items-center gap-1 truncate text-[10px] text-zinc-500">
                            <span class="h-1 w-1 rounded-full bg-emerald-400"></span>
                            {{ __('admin.role_admin') }}
                        </div>
                    </div>
                </div>

                <a href="{{ route('home') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm text-zinc-500 transition hover:bg-white/[0.04] hover:text-zinc-100">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    {{ __('admin.nav_back_home') }}
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm text-rose-400/70 transition hover:bg-rose-500/10 hover:text-rose-300">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        {{ __('auth.logout') }}
                    </button>
                </form>
            </div>
        </aside>

        {{-- Mobile top bar --}}
        <div class="fixed inset-x-0 top-0 z-30 flex items-center justify-between border-b border-white/[0.06] bg-[#08080c]/85 p-3 backdrop-blur-2xl md:hidden">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                <img src="{{ asset('logo.png') }}" alt="CairoTimes" class="h-8 w-8 rounded-full shadow-lg shadow-red-950/40 ring-1 ring-white/10">
                <span class="font-display text-sm font-bold text-white">CAIRO<span class="text-pink-400">TIMES</span></span>
            </a>
            <button onclick="document.getElementById('mobile-menu').classList.toggle('hidden')"
                    class="rounded-lg p-2 text-zinc-400 transition hover:bg-white/5 hover:text-white">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        {{-- Mobile menu --}}
        <div id="mobile-menu" class="fixed inset-x-0 top-14 z-20 hidden space-y-1 border-b border-white/[0.06] bg-[#08080c]/95 p-3 backdrop-blur-2xl md:hidden">
            <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2.5 text-sm text-zinc-300 hover:bg-white/5">{{ __('admin.nav_dashboard') }}</a>
            <a href="{{ route('admin.categories.index') }}" class="block rounded-lg px-3 py-2.5 text-sm text-zinc-300 hover:bg-white/5">{{ __('admin.nav_categories') }}</a>
            <a href="{{ route('admin.tags.index') }}" class="block rounded-lg px-3 py-2.5 text-sm text-zinc-300 hover:bg-white/5">{{ __('admin.nav_tags') }}</a>
            <a href="{{ route('admin.articles.index') }}" class="block rounded-lg px-3 py-2.5 text-sm text-zinc-300 hover:bg-white/5">{{ __('admin.nav_articles') }}</a>
            <a href="{{ route('admin.comments.index') }}" class="block rounded-lg px-3 py-2.5 text-sm text-zinc-300 hover:bg-white/5">{{ __('admin.nav_comments') }}</a>
            <a href="{{ route('admin.users.index') }}" class="block rounded-lg px-3 py-2.5 text-sm text-zinc-300 hover:bg-white/5">{{ __('admin.nav_users') }}</a>
            <a href="{{ route('admin.media.index') }}" class="block rounded-lg px-3 py-2.5 text-sm text-zinc-300 hover:bg-white/5">{{ __('admin.nav_media') }}</a>
            <div class="flex items-center gap-1 rounded-xl border border-white/[0.06] bg-white/[0.02] p-1" aria-label="{{ __('articles.language') }}">
                @foreach (config('app.available_locales') as $code => $name)
                    <a href="{{ request()->fullUrlWithQuery(['lang' => $code]) }}"
                       title="{{ $name }}"
                       @class([
                           'flex-1 rounded-lg px-2 py-2 text-center text-[10px] font-bold uppercase tracking-[0.14em] transition',
                           'bg-gradient-to-r from-pink-500 to-violet-500 text-white shadow-lg shadow-pink-500/20' => app()->getLocale() === $code,
                           'text-zinc-500 hover:bg-white/[0.04] hover:text-zinc-200' => app()->getLocale() !== $code,
                       ])>
                        {{ $code }}
                    </a>
                @endforeach
            </div>
            <div class="my-2 h-px bg-white/[0.06]"></div>
            <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2.5 text-sm text-zinc-300 hover:bg-white/5">{{ __('admin.nav_back_home') }}</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full rounded-lg px-3 py-2.5 text-start text-sm text-rose-300 hover:bg-rose-500/10">{{ __('auth.logout') }}</button>
            </form>
        </div>

        {{-- Main content --}}
        <main class="min-w-0 flex-1 pt-14 md:pt-0">
            <div class="admin-content p-4 md:p-8">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('submit', (event) => {
            const form = event.target.closest('form[data-confirm]');

            if (form && ! confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    </script>
</body>
</html>
