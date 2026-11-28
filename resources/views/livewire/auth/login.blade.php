<div class="login-card bg-white/90 backdrop-blur-xl border border-slate-200/80 rounded-2xl shadow-xl shadow-slate-200/50 p-6 sm:p-8">
    <!-- Header -->
    <div class="text-center mb-8">
        <div class="login-logo inline-flex h-12 w-12 rounded-2xl items-center justify-center text-white font-extrabold text-2xl mb-3">
            C3
        </div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Masuk ke Akun</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Sistem Manajemen Case 3 Raihan Putra</p>
    </div>

    <!-- Login Form -->
    <form wire:submit.prevent="login" class="space-y-4">
        <!-- Email Field -->
        <div>
            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                Alamat Email
            </label>
            <div class="relative">
                <input wire:model.defer="email" 
                       type="email" 
                       id="email" 
                       required 
                       autocomplete="email"
                       placeholder="nama@domain.com"
                       class="login-input w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 placeholder:text-slate-400 focus:outline-hidden transition-all @error('email') @enderror">
            </div>
            @error('email')
                <p class="mt-1.5 text-xs text-rose-600 font-medium flex items-center space-x-1">
                    <span>⚠️</span>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <!-- Password Field with Alpine.js Show/Hide Toggle -->
        <div x-data="{ showPass: false }">
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                    Kata Sandi
                </label>
                <button type="button" 
                        @click="showPass = !showPass" 
                        class="login-link text-[11px] font-semibold">
                    <span x-text="showPass ? 'Sembunyikan' : 'Lihat Sandi'"></span>
                </button>
            </div>
            <div class="relative">
                <input wire:model.defer="password" 
                       :type="showPass ? 'text' : 'password'" 
                       id="password" 
                       required 
                       placeholder="••••••••"
                       class="login-input w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 placeholder:text-slate-400 focus:outline-hidden transition-all @error('password') @enderror">
            </div>
            @error('password')
                <p class="mt-1.5 text-xs text-rose-600 font-medium flex items-center space-x-1">
                    <span>⚠️</span>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <!-- Remember Me Checkbox -->
        <div class="flex items-center justify-between pt-1">
            <label class="flex items-center space-x-2.5 cursor-pointer select-none">
                <input wire:model="remember"
                       type="checkbox" 
                       class="login-checkbox h-4 w-4 rounded border-slate-300">
                <span class="text-xs text-slate-600 font-medium">Ingat Saya di Perangkat Ini</span>
            </label>
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit" 
                    wire:loading.attr="disabled"
                    class="login-submit-button w-full py-2.5 px-4 text-white text-sm font-bold rounded-xl focus:outline-hidden transition-all duration-150 flex items-center justify-center space-x-2 disabled:opacity-60 cursor-pointer">
                <span wire:loading.remove wire:target="login">Masuk ke Sistem</span>
                <span wire:loading wire:target="login" class="flex items-center space-x-2">
                    <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                    <span>Memproses...</span>
                </span>
            </button>
        </div>
    </form>

    <!-- Register Link -->
    <div class="mt-6 pt-5 border-t border-slate-100 text-center">
        <p class="text-xs sm:text-sm text-slate-600">
            Belum memiliki akun?
            <a href="{{ route('register') }}" class="login-link font-bold transition-colors ml-1">
                Daftar Sekarang
            </a>
        </p>
    </div>
</div>
