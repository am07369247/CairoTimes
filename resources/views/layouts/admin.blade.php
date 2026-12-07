<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cairo:400,600,700,900|cinzel:600,700,900" rel="stylesheet">

    <style>
        body { font-family: 'Cairo', system-ui, sans-serif; }
        .font-display { font-family: 'Cinzel', serif; letter-spacing: 0.02em; }

        @keyframes pulse-dot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.85); }
        }
        .pulse-dot { animation: pulse-dot 2s ease-in-out infinite; }

        @keyframes fade-up {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-up { animation: fade-up 0.5s cubic-bezier(.16,1,.3,1) both; }

        @keyframes shimmer {
            0%   { transform: translateX(-120%); }
            100% { transform: translateX(220%); }
        }
        .shimmer::before {
            content: ''; position: absolute; top: 0; left: 0;
            width: 60%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.35), transparent);
            transform: translateX(-120%);
        }
        .shimmer:hover::before { animation: shimmer 1.1s ease-out; }

        .scrollbar-thin::-webkit-scrollbar { width: 4px; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: rgba(251,191,36,0.2); border-radius: 2px; }

        @media (prefers-reduced-motion: reduce) {
            .fade-up, .pulse-dot, .shimmer::before { animation: none !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-[#0a0503] text-gray-900 antialiased">

    {{-- ═══ BACKGROUND LAYERS ═══ --}}
    <div class="fixed inset-0 overflow-hidden pointer-events-none">

        {{-- Deep gradient --}}
        <div class="absolute inset-0 bg-gradient-to-b from-[#1a0705] via-[#2a0b08] to-[#3b0f0a]"></div>

        {{-- Sun glow --}}
        <div class="absolute top-1/3 left-1/2 -translate-x-1/2 w-[1100px] h-[1100px] rounded-full"
             style="background: radial-gradient(circle, rgba(249,115,22,0.10) 0%, rgba(185,28,28,0.05) 35%, transparent 70%);"></div>

        {{-- Hieroglyph pattern --}}
        <svg class="absolute inset-0 w-full h-full opacity-[0.04]" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="admin-hiero" width="180" height="180" patternUnits="userSpaceOnUse">
                    <g fill="none" stroke="#fbbf24" stroke-width="1" stroke-linecap="round">
                        <ellipse cx="30" cy="20" rx="7" ry="9"/>
                        <line x1="30" y1="29" x2="30" y2="48"/>
                        <line x1="18" y1="38" x2="42" y2="38"/>
                        <path d="M90 40 Q90 28 100 24 Q110 28 110 40"/>
                        <path d="M90 40 Q100 36 110 40"/>
                        <path d="M140 25 Q152 18 164 25 Q152 31 140 25 Z"/>
                        <circle cx="152" cy="24" r="1.5" fill="#fbbf24"/>
                        <circle cx="70" cy="120" r="9"/>
                        <circle cx="70" cy="120" r="2.5" fill="#fbbf24"/>
                        <path d="M130 105 L140 85 L150 105 Z"/>
                        <path d="M20 140 Q25 135 30 140 T40 140 T50 140"/>
                    </g>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#admin-hiero)"/>
        </svg>

        {{-- Corner glows --}}
        <div class="absolute -top-40 -end-40 w-[500px] h-[500px] bg-red-500 rounded-full blur-[120px] opacity-10"></div>
        <div class="absolute -bottom-40 -start-40 w-[500px] h-[500px] bg-orange-500 rounded-full blur-[120px] opacity-10"></div>
    </div>

    {{-- ═══ LAYOUT ═══ --}}
    <div class="relative z-10 flex min-h-screen">

        {{-- ═══════════════════════════════════════════════
             SIDEBAR (desktop)
        ═══════════════════════════════════════════════ --}}
        <aside class="hidden md:flex flex-col w-64 flex-shrink-0 border-e border-amber-500/10 bg-black/30 backdrop-blur-2xl">

            {{-- Brand --}}
            <div class="p-5 border-b border-amber-500/10">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                    <div class="relative flex-shrink-0">
                        <div class="absolute inset-0 bg-amber-500 rounded-xl blur-md opacity-50 group-hover:opacity-70 transition"></div>
                        <div class="relative w-10 h-10 bg-gradient-to-br from-red-600 to-red-800 rounded-xl flex items-center justify-center shadow-lg shadow-red-900/50">
                            <svg viewBox="0 0 100 150" class="w-4 h-6 text-amber-200" fill="none" stroke="currentColor" stroke-width="7" stroke-linecap="round">
                                <ellipse cx="50" cy="30" rx="18" ry="22"/>
                                <line x1="50" y1="52" x2="50" y2="145"/>
                                <line x1="22" y1="85" x2="78" y2="85"/>
                            </svg>
                        </div>
                    </div>
                    <div class="min-w-0">
                        <div class="font-display text-base font-bold tracking-wider text-amber-50">CAIRO<span class="text-amber-400">TIMES</span></div>
                        <div class="text-[9px] uppercase tracking-[0.25em] text-amber-200/50 flex items-center gap-1.5">
                            <span class="w-1 h-1 rounded-full bg-emerald-400 pulse-dot"></span>
                            {{ __('admin.panel') }}
                        </div>
                    </div>
                </a>
            </div>

            {{-- Main navigation --}}
            <nav class="flex-1 p-3 space-y-1 overflow-y-auto scrollbar-thin">

                <div class="px-3 py-2 text-[10px] uppercase tracking-[0.2em] text-amber-200/40 font-semibold">{{ __('admin.nav_section_main') }}</div>

                @php
                    $navItems = [
                        ['route' => 'admin.dashboard',        'label' => __('admin.nav_dashboard'),  'prefix' => 'admin.dashboard',        'icon' => 'grid'],
                        ['route' => 'admin.categories.index', 'label' => __('admin.nav_categories'), 'prefix' => 'admin.categories',       'icon' => 'folder'],
                        ['route' => 'admin.articles.index',   'label' => __('admin.nav_articles'),   'prefix' => 'admin.articles',   'icon' => 'article'],
                        ['route' => 'admin.tags.index',       'label' => __('admin.nav_tags'),       'prefix' => 'admin.tags',             'icon' => 'tag'],
                        ['route' => 'admin.comments.index',   'label' => __('admin.nav_comments'),   'prefix' => 'admin.comments',   'icon' => 'comment'],
                        ['route' => 'admin.users.index',      'label' => __('admin.nav_users'),      'prefix' => 'admin.users',      'icon' => 'users'],
                        ['route' => 'admin.media.index',      'label' => __('admin.nav_media'),      'prefix' => 'admin.media',      'icon' => 'image'],
                        ['route' => 'admin.reactions.index', 'label' => __('admin.nav_reactions'), 'prefix' => 'admin.reactions', 'icon' => 'heart'],
                        ['route' => 'admin.bookmarks.index', 'label' => __('admin.nav_bookmarks'), 'prefix' => 'admin.bookmarks', 'icon' => 'bookmark'],

                    ];
                @endphp

                @foreach ($navItems as $item)
                    @php $isActive = request()->routeIs($item['prefix'] . '*'); @endphp
                    <a href="{{ route($item['route']) }}"
                       @class([
                           'group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-all duration-150',
                           'bg-gradient-to-r from-red-600 to-red-700 text-white font-semibold shadow-lg shadow-red-900/40' => $isActive,
                           'text-amber-100/70 hover:text-amber-50 hover:bg-white/5' => ! $isActive,
                       ])>
                        <div @class([
                            'w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0 transition',
                            'bg-white/20' => $isActive,
                            'bg-white/5 group-hover:bg-white/10' => ! $isActive,
                        ])>
                            @if ($item['icon'] === 'grid')
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                                </svg>
                            @elseif ($item['icon'] === 'folder')
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                </svg>
                            @elseif ($item['icon'] === 'tag')
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                            @elseif ($item['icon'] === 'article')
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            @elseif ($item['icon'] === 'comment')
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                            @elseif ($item['icon'] === 'users')
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            @elseif ($item['icon'] === 'image')
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            @elseif ($item['icon'] === 'heart')
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                            @elseif ($item['icon'] === 'bookmark')
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                            </svg>
                            @endif

                        </div>
                        <span class="flex-1">{{ $item['label'] }}</span>
                        @if ($isActive)
                            <span class="w-1.5 h-1.5 rounded-full bg-white/80"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            {{-- User card --}}
            <div class="p-3 border-t border-amber-500/10 space-y-2">
                <div class="flex items-center gap-2.5 p-2 bg-white/5 rounded-xl">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center text-white font-bold text-sm flex-shrink-0 shadow-lg shadow-amber-900/40">
                        {{ mb_substr(auth()->user()->firstname, 0, 1) }}{{ mb_substr(auth()->user()->lastname, 0, 1) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="text-sm font-semibold text-amber-50 truncate">{{ auth()->user()->firstname }}</div>
                        <div class="text-[10px] text-amber-200/50 truncate flex items-center gap-1">
                            <span class="w-1 h-1 rounded-full bg-emerald-400"></span>
                            {{ __('admin.role_admin') }}
                        </div>
                    </div>
                </div>

                <a href="{{ route('home') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-amber-100/70 hover:text-amber-50 hover:bg-white/5 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    {{ __('admin.nav_back_home') }}
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-red-300/70 hover:text-red-200 hover:bg-red-900/20 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        {{ __('auth.logout') }}
                    </button>
                </form>
            </div>
        </aside>

        {{-- ═══════════════════════════════════════════════
             MOBILE TOP BAR
        ═══════════════════════════════════════════════ --}}
        <div class="md:hidden fixed top-0 inset-x-0 z-30 bg-black/70 backdrop-blur-2xl border-b border-amber-500/10 p-3 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                <div class="w-8 h-8 bg-gradient-to-br from-red-600 to-red-800 rounded-lg flex items-center justify-center">
                    <svg viewBox="0 0 100 150" class="w-3 h-5 text-amber-200" fill="none" stroke="currentColor" stroke-width="7" stroke-linecap="round">
                        <ellipse cx="50" cy="30" rx="18" ry="22"/>
                        <line x1="50" y1="52" x2="50" y2="145"/>
                        <line x1="22" y1="85" x2="78" y2="85"/>
                    </svg>
                </div>
                <span class="font-display text-sm font-bold text-amber-50">CAIRO<span class="text-amber-400">TIMES</span></span>
            </a>
            <button onclick="document.getElementById('mobile-menu').classList.toggle('hidden')"
                    class="p-2 text-amber-100 hover:bg-white/5 rounded-lg transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        {{-- Mobile menu --}}
        <div id="mobile-menu" class="md:hidden hidden fixed top-14 inset-x-0 z-20 bg-black/90 backdrop-blur-xl border-b border-amber-500/10 p-3 space-y-1">
            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2.5 rounded-lg text-sm text-amber-100 hover:bg-white/5">{{ __('admin.nav_dashboard') }}</a>
            <a href="{{ route('admin.categories.index') }}" class="block px-3 py-2.5 rounded-lg text-sm text-amber-100 hover:bg-white/5">{{ __('admin.nav_categories') }}</a>
            <a href="{{ route('admin.tags.index') }}" class="block px-3 py-2.5 rounded-lg text-sm text-amber-100 hover:bg-white/5">{{ __('admin.nav_tags') }}</a>
            <div class="h-px bg-amber-500/10 my-2"></div>
            <a href="{{ route('home') }}" class="block px-3 py-2.5 rounded-lg text-sm text-amber-100 hover:bg-white/5">{{ __('admin.nav_back_home') }}</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-start px-3 py-2.5 rounded-lg text-sm text-red-300 hover:bg-red-900/20">{{ __('auth.logout') }}</button>
            </form>
        </div>

        {{-- ═══════════════════════════════════════════════
             MAIN CONTENT
        ═══════════════════════════════════════════════ --}}
        <main class="flex-1 min-w-0 pt-14 md:pt-0">
            <div class="p-4 md:p-8">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
