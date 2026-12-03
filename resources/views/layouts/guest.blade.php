<!DOCTYPE html>

<html lang="{{ app()->getLocale() }}"
      dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cairo:400,600,700,900|cinzel:600,700,900" rel="stylesheet">

    <style>
        [x-cloak] { display: none !important; }

        body { font-family: 'Cairo', system-ui, sans-serif; }
        .font-display { font-family: 'Cinzel', serif; letter-spacing: 0.02em; }

        @keyframes twinkle {
            0%, 100% { opacity: 0.15; }
            50% { opacity: 0.6; }
        }
        .star { animation: twinkle var(--dur, 4s) ease-in-out infinite; animation-delay: var(--delay, 0s); }

        @keyframes drift {
            from { transform: translate3d(0,0,0); }
            to   { transform: translate3d(-200px,-200px,0); }
        }
        .drift { animation: drift 120s linear infinite; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-up { animation: fadeUp 0.6s cubic-bezier(.16,1,.3,1) both; }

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

        @keyframes slowRotate { to { transform: rotate(360deg); } }
        .slow-rotate { animation: slowRotate 60s linear infinite; }

        @media (prefers-reduced-motion: reduce) {
            .star, .drift, .slow-rotate, .shimmer::before { animation: none !important; }
            .fade-up { animation: none; opacity: 1; transform: none; }
        }
    </style>
</head>
<body class="min-h-screen relative bg-[#0a0503] text-gray-900 antialiased">

    {{-- ═══ NOTIFICATION TOASTS (top, 10 seconds) ═══ --}}
    <x-notification-toast />

    {{-- ═══ DECORATION WRAPPER ═══ --}}
    <div class="fixed inset-0 overflow-hidden pointer-events-none">

        {{-- LAYER 1: Gradient sky --}}
        <div class="absolute inset-0 bg-gradient-to-b from-[#1a0705] via-[#2a0b08] to-[#3b0f0a]"></div>

        {{-- LAYER 2: Sun glow --}}
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[900px] h-[900px] rounded-full"
             style="background: radial-gradient(circle, rgba(249,115,22,0.18) 0%, rgba(185,28,28,0.10) 35%, transparent 70%);"></div>

        {{-- LAYER 3: Stars --}}
        <div class="absolute inset-0">
            @php $stars = [[8,12],[15,8],[23,16],[32,10],[41,14],[55,9],[63,18],[72,11],[81,15],[90,10],[12,28],[25,34],[38,25],[51,31],[64,27],[77,33],[88,29],[6,45],[18,52],[31,48],[44,55],[57,49],[70,53],[83,47],[94,51]]; @endphp
            @foreach ($stars as $i => $s)
                <div class="star absolute rounded-full bg-orange-100"
                     style="top: {{ $s[1] }}%; left: {{ $s[0] }}%; width: {{ ($i % 3) + 1 }}px; height: {{ ($i % 3) + 1 }}px;
                            --dur: {{ 3 + ($i % 5) }}s; --delay: {{ ($i % 7) * 0.4 }}s;"></div>
            @endforeach
        </div>

        {{-- LAYER 4: Hieroglyph pattern --}}
        <div class="absolute -inset-48 opacity-[0.07] drift">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="hiero" width="240" height="240" patternUnits="userSpaceOnUse">
                        <g fill="none" stroke="#fbbf24" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
                            <ellipse cx="40" cy="30" rx="9" ry="12"/>
                            <line x1="40" y1="42" x2="40" y2="72"/>
                            <line x1="26" y1="54" x2="54" y2="54"/>

                            <path d="M110 60 Q110 42 125 36 Q140 42 140 60"/>
                            <path d="M110 60 Q125 52 140 60"/>
                            <line x1="125" y1="60" x2="125" y2="76"/>

                            <path d="M175 32 Q190 22 205 32 Q190 40 175 32 Z"/>
                            <circle cx="190" cy="31" r="2" fill="#fbbf24"/>
                            <line x1="190" y1="36" x2="190" y2="50"/>
                            <line x1="182" y1="45" x2="198" y2="45"/>

                            <path d="M20 210 L48 155 L76 210 Z"/>
                            <line x1="48" y1="155" x2="48" y2="210"/>

                            <circle cx="150" cy="160" r="12"/>
                            <circle cx="150" cy="160" r="3.5" fill="#fbbf24"/>

                            <path d="M195 170 Q201 163 207 170 T219 170"/>
                            <path d="M195 184 Q201 177 207 184 T219 184"/>

                            <ellipse cx="100" cy="170" rx="10" ry="14"/>
                            <line x1="100" y1="156" x2="100" y2="150"/>
                            <path d="M90 170 Q80 165 75 170"/>
                            <path d="M110 170 Q120 165 125 170"/>
                        </g>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#hiero)"/>
            </svg>
        </div>

        {{-- LAYER 5: Pyramids --}}
        <div class="absolute -bottom-2 left-0 right-0 h-[40vh] opacity-[0.35]">
            <svg viewBox="0 0 1200 400" preserveAspectRatio="xMidYEnd slice" class="w-full h-full">
                <defs>
                    <linearGradient id="pyramidGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#1a0705"/>
                        <stop offset="100%" stop-color="#000000"/>
                    </linearGradient>
                </defs>
                <polygon points="250,400 400,140 550,400" fill="url(#pyramidGrad)"/>
                <polygon points="620,400 850,80 1080,400" fill="url(#pyramidGrad)"/>
                <polygon points="1080,400 1150,260 1200,400" fill="url(#pyramidGrad)"/>
            </svg>
        </div>

        {{-- LAYER 6: Ankh left --}}
        <div class="absolute top-[18%] left-10 hidden lg:block opacity-[0.12] slow-rotate" style="animation-duration: 180s;">
            <svg viewBox="0 0 100 150" class="w-20 h-32 text-amber-300" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                <ellipse cx="50" cy="30" rx="18" ry="22"/>
                <line x1="50" y1="52" x2="50" y2="145"/>
                <line x1="22" y1="90" x2="78" y2="90"/>
            </svg>
        </div>

        {{-- LAYER 6b: Eye of Horus right --}}
        <div class="absolute top-[20%] right-10 hidden lg:block opacity-[0.12]">
            <svg viewBox="0 0 100 100" class="w-24 h-24 text-amber-300" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                <path d="M15 45 Q50 20 85 45 Q50 60 15 45 Z"/>
                <circle cx="50" cy="44" r="4" fill="currentColor"/>
                <line x1="50" y1="50" x2="50" y2="72"/>
                <path d="M72 55 Q78 72 68 80"/>
            </svg>
        </div>

    </div>

    {{-- ═══ CONTENT ═══ --}}
    <div class="relative z-10 min-h-screen flex items-center justify-center p-4 py-10">
        @yield('content')
    </div>

    {{-- Language switcher --}}
    <div class="fixed bottom-4 end-4 z-20 flex gap-2 text-xs">
        @foreach (config('app.available_locales') as $code => $name)
            <a href="?lang={{ $code }}"
               @class([
                   'px-3 py-1.5 rounded-lg backdrop-blur transition',
                   'bg-amber-500 text-black font-bold' => app()->getLocale() === $code,
                   'bg-white/10 text-amber-100 hover:bg-white/20' => app()->getLocale() !== $code,
               ])>
                {{ $name }}
            </a>
        @endforeach
    </div>
</body>
</html>
