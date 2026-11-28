<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fdfdfe">
    <!-- Keep this color in sync with --title-screen-background-color in app.css; metadata cannot use CSS variables. -->
    <title>Case 3 Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .title-screen {
            background:
                radial-gradient(ellipse at 72% 42%, var(--title-screen-upper-right-glow-color), transparent 38rem),
                radial-gradient(ellipse at 16% 100%, var(--title-screen-bottom-left-glow-color), transparent 35rem),
                var(--title-screen-background-color);
        }

        .title-screen::before {
            position: absolute;
            inset: 0;
            background-image: linear-gradient(var(--title-screen-grid-line-color) 1px, transparent 1px),
                linear-gradient(90deg, var(--title-screen-grid-line-color) 1px, transparent 1px);
            background-size: 52px 52px;
            content: "";
            mask-image: linear-gradient(to bottom, transparent, black 35%, transparent);
            pointer-events: none;
        }

        .title-orb {
            animation: float 8s ease-in-out infinite;
        }

        .title-orb-ring {
            animation: spin 28s linear infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>
<body class="min-h-screen text-slate-800 antialiased">
    <main class="title-screen relative isolate flex min-h-screen overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute -right-36 top-1/2 hidden h-[34rem] w-[34rem] -translate-y-1/2 items-center justify-center sm:flex">
            <div class="title-orbit-ring absolute inset-0 rounded-full border">
                <span class="title-orb-dot absolute left-1/2 top-0 h-2 w-2 -translate-x-1/2 rounded-full"></span>
            </div>
            <div class="title-orbit-inner-ring absolute inset-8 rounded-full border"></div>
            <div class="title-orb title-orb-surface h-72 w-72 rounded-full blur-sm"></div>
            <div class="title-orb-core absolute h-44 w-44 rounded-full border"></div>
        </div>

        <div class="relative z-10 mx-auto flex min-h-screen w-full max-w-7xl flex-col px-5 py-6 sm:px-10 sm:py-9 lg:px-16">
            <header class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3" aria-label="Case 3 home">
                    <span class="title-brand-mark flex h-11 w-11 items-center justify-center rounded-xl border text-sm font-extrabold tracking-tight">C3</span>
                    <span class="text-sm font-bold tracking-wide text-slate-800 sm:text-base">CASE 3 <span class="font-medium text-slate-500">/ MANAGEMENT</span></span>
                </a>
                <span class="hidden items-center gap-2 text-xs font-semibold uppercase tracking-[0.2em] text-slate-500 sm:inline-flex">
                    <span class="title-online-indicator h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    Your workspace awaits
                </span>
            </header>

            <section class="my-auto grid items-center gap-12 py-16 sm:py-20 lg:grid-cols-[minmax(0,1fr)_minmax(18rem,0.8fr)]">
                <div class="max-w-2xl">
                    <p class="title-intro-badge mb-5 inline-flex items-center gap-2 rounded-full border px-3.5 py-2 text-[10px] font-bold uppercase tracking-[0.22em] sm:text-xs">
                        <span class="text-sky-600">✦</span>
                        Product management system
                    </p>

                    <h1 class="text-5xl font-extrabold leading-[0.98] tracking-[-0.06em] text-slate-900 sm:text-7xl lg:text-8xl">
                        CASE <span class="title-heading-highlight bg-clip-text text-transparent">3</span>
                    </h1>
                    <p class="mt-4 text-lg font-semibold tracking-[0.13em] text-slate-600 sm:text-2xl">MANAGEMENT SYSTEM</p>
                    <p class="mt-6 max-w-xl text-sm leading-7 text-slate-600 sm:text-base sm:leading-8">
                        Kelola katalog produk, pantau stok, dan jaga semuanya tetap teratur—semua dari satu workspace yang mudah digunakan.
                    </p>

                    <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ auth()->check() ? route('products.index') : route('login') }}"
                           class="title-start-button group inline-flex min-h-14 items-center justify-center gap-3 rounded-xl px-7 text-sm font-extrabold text-white transition hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-offset-[var(--title-screen-background-color)]">
                            <span>{{ auth()->check() ? 'BUKA WORKSPACE' : 'MULAI SEKARANG' }}</span>
                            <span aria-hidden="true" class="text-lg transition-transform group-hover:translate-x-1">→</span>
                        </a>
                        @guest
                            <a href="{{ route('register') }}"
                               class="title-register-button inline-flex min-h-14 items-center justify-center rounded-xl border border-sky-200 bg-white px-7 text-sm font-bold text-sky-700 transition hover:border-sky-300 hover:bg-sky-50 focus:outline-none focus-visible:ring-2">
                                BUAT AKUN
                            </a>
                        @endguest
                    </div>

                    <div class="mt-10 flex flex-wrap gap-x-6 gap-y-3 text-xs font-medium text-slate-500 sm:text-sm">
                        <span class="inline-flex items-center gap-2"><span class="text-emerald-700">✓</span> Kelola produk</span>
                        <span class="inline-flex items-center gap-2"><span class="text-emerald-700">✓</span> Pantau stok</span>
                        <span class="inline-flex items-center gap-2"><span class="text-emerald-700">✓</span> Akses aman</span>
                    </div>
                </div>

                <div aria-label="Ilustrasi workspace produk" class="relative mx-auto hidden w-full max-w-md lg:block">
                    <div class="title-illustration-glow absolute -inset-8 rounded-full blur-3xl"></div>
                    <div class="title-illustration-panel relative rounded-2xl border border-slate-200 bg-white/90 p-5 backdrop-blur">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-4">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">Overview</p>
                                <p class="mt-1 text-sm font-bold text-slate-900">Product workspace</p>
                            </div>
                            <span class="title-illustration-icon flex h-8 w-8 items-center justify-center rounded-lg">✦</span>
                        </div>
                        <div class="mt-5 grid grid-cols-2 gap-3">
                            <div class="rounded-xl border border-slate-100 bg-sky-50/60 p-4">
                                <p class="text-xs text-slate-500">Products</p>
                                <p class="mt-2 text-2xl font-extrabold text-slate-900">01 <span class="title-illustration-number-accent text-sm">/</span></p>
                            </div>
                            <div class="rounded-xl border border-slate-100 bg-sky-50/60 p-4">
                                <p class="text-xs text-slate-500">Workspace</p>
                                <p class="mt-2 text-sm font-bold text-emerald-700">READY</p>
                            </div>
                        </div>
                        <div class="mt-3 space-y-2.5 rounded-xl border border-slate-100 bg-sky-50/60 p-4">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-sky-100 text-sky-700">▦</span>
                                <div class="flex-1">
                                    <div class="h-2 w-28 rounded-full bg-sky-200"></div>
                                    <div class="mt-2 h-1.5 w-16 rounded-full bg-sky-100"></div>
                                </div>
                                <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                            </div>
                            <div class="h-px bg-slate-200"></div>
                            <div class="flex items-center gap-3">
                                <span class="title-illustration-icon flex h-9 w-9 items-center justify-center rounded-lg">◇</span>
                                <div class="flex-1">
                                    <div class="h-2 w-24 rounded-full bg-sky-200"></div>
                                    <div class="mt-2 h-1.5 w-20 rounded-full bg-sky-100"></div>
                                </div>
                                <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center justify-between px-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-600">
                            <span>Simple</span><span class="title-illustration-divider">•</span><span>Organized</span><span class="title-illustration-divider">•</span><span>Yours</span>
                        </div>
                    </div>
                    <p class="mt-5 text-center text-xs font-medium tracking-wide text-slate-600">Your products. Your workflow. One place.</p>
                </div>
            </section>

            <footer class="flex flex-col gap-2 border-t border-slate-200 pt-5 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
                <p>Published by <span class="font-semibold text-slate-700">Raihan Putra</span></p>
                <p>CASE 3 MANAGEMENT SYSTEM <span class="text-slate-400">•</span> EST. 2026</p>
            </footer>
        </div>
    </main>
</body>
</html>
