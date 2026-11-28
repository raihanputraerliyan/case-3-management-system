<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $title ?? 'Case 3 Management System' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @fluxAppearance

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
@php
    $showProductNavigation = false;
@endphp
<body class="dashboard-screen min-h-full flex flex-col text-slate-500 antialiased">

    <!-- Top Navigation Bar (Mobile-Friendly & Responsive) -->
    <header x-data="{ mobileNav: false, userDropdown: false }" class="bg-white/95 backdrop-blur-md border-b border-slate-200 sticky top-0 z-40 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand / Logo -->
                <div class="flex items-center space-x-3">
                    <a href="{{ route('products.index') }}" class="flex items-center space-x-2.5">
                        <div class="dashboard-header-logo h-10 w-10 rounded-xl flex items-center justify-center text-white font-black text-xl">
                            C3
                        </div>
                        <div class="leading-tight">
                            <span class="block text-base font-extrabold text-slate-900 tracking-tight">Laragon Case 3</span>
                            <span class="dashboard-brand-subtitle block text-xs font-medium">Kairo</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                @if($showProductNavigation)
                    <nav class="hidden md:flex items-center space-x-1 lg:space-x-2">
                        <a href="{{ route('products.index') }}" 
                           class="px-3.5 py-2 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('products.index') ? 'dashboard-navigation-active' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            📦 Kelola Produk
                        </a>
                    </nav>
                @endif

                <!-- Desktop User Menu & Logout -->
                <div class="hidden md:flex items-center space-x-3">
                    <div class="flex items-center space-x-2 pl-3 border-l border-slate-200">
                        <div class="dashboard-user-avatar h-9 w-9 rounded-full font-bold flex items-center justify-center text-sm border">
                            {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                        </div>
                        <div class="text-left text-xs leading-tight pr-2">
                            <div class="font-bold text-slate-800">{{ auth()->user()->name ?? 'Pengguna' }}</div>
                            <div class="text-slate-400 truncate max-w-[140px">{{ auth()->user()->email ?? '' }}</div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" 
                                class="inline-flex items-center px-3 py-1.5 border border-rose-200 text-xs font-semibold rounded-lg text-rose-700 bg-rose-50 hover:bg-rose-100 hover:border-rose-300 transition-colors cursor-pointer shadow-2xs">
                            Keluar
                        </button>
                    </form>
                </div>

                <!-- Mobile Hamburger Button -->
                <div class="flex items-center md:hidden">
                    <button @click="mobileNav = !mobileNav" 
                            type="button" 
                            class="p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-hidden"
                            aria-label="Toggle navigation">
                        <svg x-show="!mobileNav" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                        <svg x-show="mobileNav" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer / Menu (Alpine.js transition) -->
        <div x-show="mobileNav" 
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="md:hidden border-b border-slate-200 bg-white px-4 pt-3 pb-4 space-y-2">
            
            <div class="flex items-center space-x-3 pb-3 mb-2 border-b border-slate-100">
                <div class="dashboard-user-avatar h-10 w-10 rounded-full font-bold flex items-center justify-center text-sm border">
                    {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                </div>
                <div>
                    <div class="font-bold text-sm text-slate-800">{{ auth()->user()->name ?? 'Pengguna' }}</div>
                    <div class="text-xs text-slate-500">{{ auth()->user()->email ?? '' }}</div>
                </div>
            </div>

            @if($showProductNavigation)
                <a href="{{ route('products.index') }}" 
                   class="block px-3 py-2 text-sm font-semibold rounded-lg {{ request()->routeIs('products.index') ? 'dashboard-navigation-active' : 'text-slate-700 hover:bg-slate-50' }}">
                    📦 Kelola Produk (CRUD)
                </a>
            @endif
            <div class="pt-2">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 text-sm font-semibold text-rose-600 rounded-lg hover:bg-rose-50 transition-colors">
                        🚪 Keluar dari Sistem
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Global Toast / Flash Notifications -->
    @if(session()->has('success') || session()->has('error'))
        <div x-data="{ show: true }" 
             x-show="show" 
             x-init="setTimeout(() => show = false, 5000)" 
             x-transition
             class="fixed bottom-5 right-5 z-50 max-w-sm w-full p-4 rounded-xl shadow-xl border flex items-start space-x-3 
                    {{ session()->has('success') ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-rose-50 border-rose-200 text-rose-900' }}">
            <div class="shrink-0 mt-0.5 text-lg">
                {{ session()->has('success') ? '✅' : '⚠️' }}
            </div>
            <div class="flex-1 text-sm font-medium">
                {{ session('success') ?? session('error') }}
            </div>
            <button @click="show = false" class="text-slate-400 hover:text-slate-600 text-sm font-bold">&times;</button>
        </div>
    @endif

    <!-- Main Content Container -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-4 text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-2">
            <span>&copy; {{ date('Y') }} <strong>Case 3 Project</strong>. Laragon Engine • Tailwind CSS • Livewire • Flux.</span>
            <span class="inline-flex items-center gap-1.5 text-slate-400">
                <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Port-Forward Ready & Mobile Responsive
            </span>
        </div>
    </footer>

    @livewireScripts
    @fluxScripts
</body>
</html>