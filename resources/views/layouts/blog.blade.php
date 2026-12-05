<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <meta name="description" content="@yield('meta_description', __('articles.tagline'))">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cairo:400,600,700,900|cinzel:600,700,900" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', system-ui, sans-serif; }
        .font-display { font-family: 'Cinzel', serif; letter-spacing: 0.02em; }
        @keyframes twinkle { 0%, 100% { opacity: 0.15; } 50% { opacity: 0.6; } }
        .star { animation: twinkle var(--dur, 4s) ease-in-out infinite; animation-delay: var(--delay, 0s); }
        @keyframes drift { from { transform: translate3d(0,0,0); } to { transform: translate3d(-200px,-200px,0); } }
        .drift { animation: drift 120s linear infinite; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .fade-up { animation: fadeUp 0.6s cubic-bezier(.16,1,.3,1) both; }
        @keyframes shimmer { 0% { transform: translateX(-120%); } 100% { transform: translateX(220%); } }
        .shimmer::before { content: ''; position: absolute; top: 0; left: 0; width: 60%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.35), transparent); transform: translateX(-120%); }
        .shimmer:hover::before { animation: shimmer 1.1s ease-out; }
        @keyframes slowRotate { to { transform: rotate(360deg); } }
        .slow-rotate { animation: slowRotate 60s linear infinite; }
        .article-body { font-size: 1.0625rem; line-height: 2; color: rgba(255, 237, 213, 0.82); }
        .article-body p { margin-bottom: 1.55em; }
        select option { background-color: #1a0705; color: #fef3c7; }
        @media (prefers-reduced-motion: reduce) {
            .star, .drift, .slow-rotate, .shimmer::before { animation: none !important; }
            .fade-up { animation: none; opacity: 1; transform: none; }
        }

        .article-body img {
            border-radius: 0.75rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            max-width: 100%;
            height: auto;
        }
        .article-body video,
        .article-body audio {
            border-radius: 0.75rem;
            max-width: 100%;
        }
        .article-body p {
            margin-bottom: 1rem;
            line-height: 1.8;
        }
        
    </style>
</head>
<body class="relative min-h-screen bg-[#0a0503] text-amber-100 antialiased">

    <x-notification-toast />

    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-[#1a0705] via-[#2a0b08] to-[#3b0f0a]"></div>
        <div class="absolute left-1/2 top-1/2 h-[900px] w-[900px] -translate-x-1/2 -translate-y-1/2 rounded-full" style="background: radial-gradient(circle, rgba(249,115,22,0.18) 0%, rgba(185,28,28,0.10) 35%, transparent 70%);"></div>
        <div class="absolute inset-0">
            @php $stars = [[8,12],[15,8],[23,16],[32,10],[41,14],[55,9],[63,18],[72,11],[81,15],[90,10],[12,28],[25,34],[38,25],[51,31],[64,27],[77,33],[88,29],[6,45],[18,52],[31,48],[44,55],[57,49],[70,53],[83,47],[94,51]]; @endphp
            @foreach ($stars as $i => $s)
                <div class="star absolute rounded-full bg-orange-100" style="top: {{ $s[1] }}%; left: {{ $s[0] }}%; width: {{ ($i % 3) + 1 }}px; height: {{ ($i % 3) + 1 }}px; --dur: {{ 3 + ($i % 5) }}s; --delay: {{ ($i % 7) * 0.4 }}s;"></div>
            @endforeach
        </div>
        <div class="drift absolute -inset-48 opacity-[0.07]">
            <svg class="h-full w-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="hiero" width="240" height="240" patternUnits="userSpaceOnUse">
                        <g fill="none" stroke="#fbbf24" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
                            <ellipse cx="40" cy="30" rx="9" ry="12"/><line x1="40" y1="42" x2="40" y2="72"/><line x1="26" y1="54" x2="54" y2="54"/>
                            <path d="M110 60 Q110 42 125 36 Q140 42 140 60"/><path d="M110 60 Q125 52 140 60"/><line x1="125" y1="60" x2="125" y2="76"/>
                            <path d="M175 32 Q190 22 205 32 Q190 40 175 32 Z"/><circle cx="190" cy="31" r="2" fill="#fbbf24"/><line x1="190" y1="36" x2="190" y2="50"/><line x1="182" y1="45" x2="198" y2="45"/>
                            <path d="M20 210 L48 155 L76 210 Z"/><line x1="48" y1="155" x2="48" y2="210"/>
                            <circle cx="150" cy="160" r="12"/><circle cx="150" cy="160" r="3.5" fill="#fbbf24"/>
                            <path d="M195 170 Q201 163 207 170 T219 170"/><path d="M195 184 Q201 177 207 184 T219 184"/>
                            <ellipse cx="100" cy="170" rx="10" ry="14"/><line x1="100" y1="156" x2="100" y2="150"/><path d="M90 170 Q80 165 75 170"/><path d="M110 170 Q120 165 125 170"/>
                        </g>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#hiero)"/>
            </svg>
        </div>
        <div class="absolute -bottom-2 left-0 right-0 h-[40vh] opacity-[0.35]">
            <svg viewBox="0 0 1200 400" preserveAspectRatio="xMidYEnd slice" class="h-full w-full">
                <defs><linearGradient id="pyramidGrad" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#1a0705"/><stop offset="100%" stop-color="#000000"/></linearGradient></defs>
                <polygon points="250,400 400,140 550,400" fill="url(#pyramidGrad)"/>
                <polygon points="620,400 850,80 1080,400" fill="url(#pyramidGrad)"/>
                <polygon points="1080,400 1150,260 1200,400" fill="url(#pyramidGrad)"/>
            </svg>
        </div>
        <div class="slow-rotate absolute left-10 top-[18%] hidden opacity-[0.12] lg:block" style="animation-duration: 180s;">
            <svg viewBox="0 0 100 150" class="h-32 w-20 text-amber-300" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                <ellipse cx="50" cy="30" rx="18" ry="22"/><line x1="50" y1="52" x2="50" y2="145"/><line x1="22" y1="90" x2="78" y2="90"/>
            </svg>
        </div>
        <div class="absolute right-10 top-[20%] hidden opacity-[0.12] lg:block">
            <svg viewBox="0 0 100 100" class="h-24 w-24 text-amber-300" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                <path d="M15 45 Q50 20 85 45 Q50 60 15 45 Z"/><circle cx="50" cy="44" r="4" fill="currentColor"/><line x1="50" y1="50" x2="50" y2="72"/><path d="M72 55 Q78 72 68 80"/>
            </svg>
        </div>
    </div>

    <header class="sticky top-0 z-40 border-b border-amber-400/10 bg-[#1a0705]/80 backdrop-blur-xl">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="font-display text-base font-bold tracking-widest text-amber-400 sm:text-lg">
                CAIRO<span class="text-orange-200">TIMES</span>
            </a>

            <div class="flex items-center gap-3">
                <nav class="hidden items-center gap-6 text-sm md:flex">
                    <a href="{{ route('articles.index') }}" @class(['transition', 'font-semibold text-amber-300' => request()->routeIs('articles.index'), 'text-amber-100/60 hover:text-amber-100' => ! request()->routeIs('articles.index')])>
                        {{ __('articles.title') }}
                    </a>
                    @if (auth()->check() && auth()->user()->hasVerifiedEmail())
                        <a href="{{ route('articles.create') }}" class="rounded-lg border border-amber-400/30 bg-gradient-to-r from-red-700 to-red-600 px-4 py-2 font-semibold text-white hover:from-red-600 hover:to-red-500">
                            {{ __('articles.write') }}
                        </a>
                    @endif
                </nav>

                @auth
                    <a href="{{ route('home') }}" aria-label="{{ __('articles.nav_home') }}" class="grid h-9 w-9 place-items-center rounded-full border border-amber-400/20 bg-black/20 text-amber-200/80 hover:border-amber-400/40">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hidden rounded-lg px-4 py-2 text-sm font-semibold text-amber-100/70 hover:text-amber-100 sm:inline-flex">{{ __('auth.submit_login') }}</a>
                    <a href="{{ route('register') }}" class="rounded-lg border border-amber-400/30 bg-gradient-to-r from-red-700 to-red-600 px-4 py-2 text-sm font-semibold text-white">{{ __('auth.submit_register') }}</a>
                @endauth

                <button id="mobile-menu-button" type="button" class="grid h-9 w-9 place-items-center rounded-lg text-amber-100 hover:bg-white/5 md:hidden" aria-label="{{ __('articles.nav_menu') }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden border-t border-amber-400/10 bg-[#1a0705]/95 px-4 py-4 md:hidden">
            <nav class="mx-auto flex max-w-6xl flex-col gap-1 text-sm">
                <a href="{{ route('articles.index') }}" class="rounded-xl px-3 py-2.5 text-amber-100/80 hover:bg-white/5">{{ __('articles.title') }}</a>
                @auth
                    <a href="{{ route('home') }}" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-amber-100/80 hover:bg-white/5">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/></svg>
                        <span>{{ __('articles.nav_home') }}</span>
                    </a>
                    @if (auth()->user()->hasVerifiedEmail())
                        <a href="{{ route('articles.create') }}" class="rounded-xl px-3 py-2.5 text-amber-100/80 hover:bg-white/5">{{ __('articles.write') }}</a>
                    @endif
                @else
                    <div class="mt-2 grid grid-cols-2 gap-2 border-t border-amber-400/10 pt-3">
                        <a href="{{ route('login') }}" class="rounded-lg border border-amber-400/20 px-3 py-2.5 text-center font-semibold text-amber-100/80">{{ __('auth.submit_login') }}</a>
                        <a href="{{ route('register') }}" class="rounded-lg border border-amber-400/30 bg-gradient-to-r from-red-700 to-red-600 px-3 py-2.5 text-center font-semibold text-white">{{ __('auth.submit_register') }}</a>
                    </div>
                @endauth
            </nav>
        </div>
    </header>

    @if (session('status'))
        <div class="relative z-20 border-b border-green-400/20 bg-green-900/40">
            <div class="mx-auto max-w-6xl px-4 py-2.5 text-sm text-green-200 sm:px-6 lg:px-8">{{ session('status') }}</div>
        </div>
    @endif

    <main class="relative z-10 pb-16">@yield('content')</main>

    <footer class="relative z-10 mt-10 border-t border-amber-400/10 bg-black/20 backdrop-blur">
        <div class="mx-auto flex max-w-6xl flex-col gap-4 px-4 py-8 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <div>
                <a href="{{ route('articles.index') }}" class="font-display text-base font-bold tracking-widest text-amber-400">
                    CAIRO<span class="text-orange-200">TIMES</span>
                </a>
                <p class="mt-2 max-w-sm text-sm text-amber-100/50">{{ __('articles.tagline') }}</p>
            </div>
            <div class="flex flex-col gap-3 sm:items-end">
                <div class="flex gap-2 text-xs">
                    @foreach (config('app.available_locales') as $code => $name)
                        <a href="?lang={{ $code }}" @class([
                            'rounded-lg px-3 py-1.5 backdrop-blur transition',
                            'bg-amber-500 font-bold text-black' => app()->getLocale() === $code,
                            'bg-white/10 text-amber-100 hover:bg-white/20' => app()->getLocale() !== $code,
                        ])>
                            {{ $name }}
                        </a>
                    @endforeach
                </div>
                <div class="text-[10px] uppercase tracking-[0.25em] text-amber-100/30 sm:text-end">
                    <p>&copy; {{ date('Y') }} CairoTimes. {{ __('articles.footer_rights') }}</p>
                    <p class="mt-1">{{ __('articles.footer_made') }}</p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mobileBtn = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');

            mobileBtn?.addEventListener('click', () => mobileMenu?.classList.toggle('hidden'));
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') mobileMenu?.classList.add('hidden');
            });
            document.querySelectorAll('[data-copy-link]').forEach((btn) => {
                btn.addEventListener('click', async () => {
                    const url = btn.getAttribute('data-copy-link');
                    const label = btn.querySelector('[data-copy-label]');
                    const orig = label?.textContent ?? '';
                    try {
                        await navigator.clipboard.writeText(url);
                        if (label) { label.textContent = btn.getAttribute('data-copied-label') || 'Copied!'; setTimeout(() => { label.textContent = orig; }, 2000); }
                    } catch { window.prompt(btn.getAttribute('data-copy-label') || 'Copy link', url); }
                });
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
