<div class="space-y-4">
    <!-- Header Bagian Komentar -->
    <div class="flex items-center justify-between border-b border-slate-100 pb-2">
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 flex items-center gap-1.5">
            <span>💬</span>
            <span>Komentar ({{ $daftarKomentar->count() }})</span>
        </h4>
    </div>

    <!-- Alert Sukses / Error -->
    @if (session()->has('success_komentar'))
        <div class="p-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs rounded-xl flex items-center gap-2">
            <span>✅</span>
            <span>{{ session('success_komentar') }}</span>
        </div>
    @endif

    @if (session()->has('error_komentar'))
        <div class="p-3 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl flex items-center gap-2">
            <span>⚠️</span>
            <span>{{ session('error_komentar') }}</span>
        </div>
    @endif

    <!-- Form Tambah Komentar / Ajakan Login -->
    @auth
        <form wire:submit.prevent="kirimKomentar" class="space-y-2">
            <div>
                <label for="komentar-input-{{ $product_id }}" class="sr-only">Tulis Komentar</label>
                <textarea 
                    id="komentar-input-{{ $product_id }}"
                    wire:model="komentar" 
                    rows="3" 
                    placeholder="Tulis pendapat atau pertanyaan Anda tentang produk ini..."
                    class="w-full text-xs p-3 rounded-xl border border-slate-200 bg-white focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all outline-none resize-none placeholder:text-slate-400"
                ></textarea>
                @error('komentar')
                    <p class="text-rose-500 text-[11px] mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end">
                <button 
                    type="submit" 
                    wire:loading.attr="disabled"
                    class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 disabled:opacity-50 text-white text-xs font-bold rounded-xl transition-all cursor-pointer flex items-center gap-1.5 shadow-xs"
                >
                    <span wire:loading.remove wire:target="kirimKomentar">Kirim Komentar</span>
                    <span wire:loading wire:target="kirimKomentar">Mengirim...</span>
                </button>
            </div>
        </form>
    @else
        <div class="p-3.5 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-800 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span>🔒</span>
                <span>Ingin ikut berdiskusi? Silakan login terlebih dahulu.</span>
            </div>
            <a 
                href="{{ route('login') }}" 
                class="px-3 py-1.5 bg-amber-600 hover:bg-amber-700 active:bg-amber-800 text-white font-bold rounded-lg transition-colors whitespace-nowrap"
            >
                Login
            </a>
        </div>
    @endauth

    <!-- Daftar Komentar -->
    <div class="space-y-2.5 max-h-60 overflow-y-auto pr-1">
        @forelse ($daftarKomentar as $item)
            <div class="p-3 bg-slate-50 border border-slate-100 rounded-xl space-y-1">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="h-6 w-6 rounded-full bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center text-[10px]">
                            {{ strtoupper(substr($item->user->name ?? 'U', 0, 1)) }}
                        </div>
                        <span class="font-bold text-xs text-slate-800">{{ $item->user->name ?? 'Pengguna' }}</span>
                    </div>
                    <span class="text-[11px] text-slate-400 font-medium">
                        {{ $item->created_at ? $item->created_at->diffForHumans() : '-' }}
                    </span>
                </div>
                <p class="text-xs text-slate-600 pl-8 leading-relaxed whitespace-pre-line">
                    {{ $item->komentar }}
                </p>
            </div>
        @empty
            <div class="text-center py-6 bg-slate-50/60 border border-dashed border-slate-200 rounded-xl">
                <span class="text-xl">💬</span>
                <p class="text-xs text-slate-400 mt-1">Belum ada komentar untuk produk ini.</p>
                <p class="text-[11px] text-slate-400">Jadilah yang pertama memberikan ulasan!</p>
            </div>
        @endforelse
    </div>
</div>
