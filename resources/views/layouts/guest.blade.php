<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#08080c">
    <title>@yield('title', config('app.name'))</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('brand-favicon.svg') }}?v=2">
    <link rel="icon" type="image/x-icon" href="{{ asset('brand-favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('brand-touch-icon.png') }}?v=2">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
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
        [x-cloak] { display: none !important; }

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

        .surface { background: rgba(16, 16, 21, .82); border: 1px solid var(--line); backdrop-filter: blur(18px); }
        .surface-hover { transition: border-color .2s ease, background .2s ease, transform .2s ease; }
        .surface-hover:hover { border-color: rgba(236, 72, 153, .28); background: #14141b; }

        .gradient-text {
            background: linear-gradient(100deg, #fff 5%, #f9a8d4 48%, #c084fc 95%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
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

        .pill {
            display: inline-flex; align-items: center; gap: .4rem;
            border-radius: .6rem; border: 1px solid var(--line);
            background: #14141b; color: #c4c4cc;
            padding: .4rem .75rem; font-size: .75rem; font-weight: 600;
            transition: border-color .2s ease, background .2s ease, color .2s ease;
        }
        .pill:hover { border-color: rgba(236, 72, 153, .35); background: #181820; color: #fff; }

        select option { background-color: #101015; color: #f4f4f5; }

        @keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
        .fade-up { animation: fadeUp .55s cubic-bezier(.16, 1, .3, 1) both; }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .fade-up { animation: none; opacity: 1; transform: none; }
        }

        /* ── Dark-mode compatibility for the existing light cards/forms ── */
        .guest-shell .bg-white { background-color: #0d0d12 !important; }
        .guest-shell .bg-white\/95 { background-color: rgba(13, 13, 18, .92) !important; }
        .guest-shell .bg-gray-50 { background-color: #0d0d12 !important; }
        .guest-shell .bg-gray-100 { background-color: #16161d !important; }
        .guest-shell .bg-gray-200 { background-color: #26262f !important; }
        .guest-shell .hover\:bg-gray-50:hover { background-color: #16161d !important; }
        .guest-shell .hover\:bg-gray-100:hover { background-color: #1a1a22 !important; }

        .guest-shell .text-gray-900 { color: #f4f4f5 !important; }
        .guest-shell .text-gray-800 { color: #e4e4e7 !important; }
        .guest-shell .text-gray-700 { color: #d4d4d8 !important; }
        .guest-shell .text-gray-600 { color: #c4c4cc !important; }
        .guest-shell .text-gray-500 { color: #a1a1aa !important; }
        .guest-shell .text-gray-400 { color: #71717a !important; }

        .guest-shell .border-gray-100 { border-color: rgba(255, 255, 255, .06) !important; }
        .guest-shell .border-gray-200 { border-color: rgba(255, 255, 255, .08) !important; }
        .guest-shell .border-gray-300 { border-color: rgba(255, 255, 255, .12) !important; }
        .guest-shell .divide-gray-100 > :not([hidden]) ~ :not([hidden]) { border-color: rgba(255, 255, 255, .06) !important; }

        .guest-shell input, .guest-shell textarea, .guest-shell select { color: #f4f4f5; }
        .guest-shell input::placeholder, .guest-shell textarea::placeholder { color: #71717a; }

        .guest-shell .bg-red-50 { background-color: rgba(244, 63, 94, .10) !important; }
        .guest-shell .text-red-800 { color: #fda4af !important; }
        .guest-shell .bg-green-50 { background-color: rgba(16, 185, 129, .10) !important; }
        .guest-shell .text-green-800 { color: #6ee7b7 !important; }
        .guest-shell .bg-amber-50 { background-color: rgba(236, 72, 153, .10) !important; }
        .guest-shell .text-amber-800 { color: #f9a8d4 !important; }
        .guest-shell .bg-blue-50 { background-color: rgba(59, 130, 246, .10) !important; }
        .guest-shell .text-blue-800 { color: #93c5fd !important; }
    </style>
</head>
<body class="guest-shell relative min-h-screen bg-[#08080c] text-zinc-100 antialiased">

    <x-notification-toast />

    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute inset-0 bg-grid"></div>
        <div class="absolute -top-48 left-1/2 h-[620px] w-[980px] -translate-x-1/2 glow-pink"></div>
        <div class="absolute -bottom-48 -right-40 h-[520px] w-[520px] glow-violet"></div>
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-pink-500/30 to-transparent"></div>
    </div>

    <x-app-header />

    <div class="relative z-10 flex min-h-[calc(100vh-72px)] items-center justify-center p-4 py-10">
        @yield('content')
    </div>
</body>
</html>
