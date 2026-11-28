<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $title ?? 'Autentikasi - Case 3 Management' }}</title>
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
<body class="min-h-full flex items-center justify-center p-4 text-white {{ request()->routeIs('login') ? 'login-screen' : 'register-screen' }}">

    <!-- Flash Notifications -->
    @if(session()->has('success') || session()->has('error'))
        <div x-data="{ show: true }" 
             x-show="show" 
             x-init="setTimeout(() => show = false, 5000)" 
             x-transition
             class="fixed top-5 right-5 z-50 max-w-sm w-full p-4 rounded-xl shadow-xl border flex items-start space-x-3 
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

    <div class="w-full max-w-md">
        {{ $slot }}
    </div>

    @livewireScripts
    @fluxScripts
</body>
</html>
