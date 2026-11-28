<div class="space-y-6">
    @php
        $showQuickNavigation = false;
    @endphp

    <section class="space-y-4" aria-labelledby="dashboard-heading">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Website Raihan</p>
                <h1 id="dashboard-heading" class="mt-1 text-2xl font-black tracking-tight text-slate-900">Dashboard</h1>
                <p class="mt-1 text-sm text-slate-500">Bisa untuk check online atau offline.</p>
            </div>
            <span class="text-xs font-medium text-slate-400">Diperbarui {{ now()->format('d M Y, H:i') }}</span>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
            <div class="flex items-center justify-between rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Pengguna</span>
                    <div class="mt-1 text-2xl font-black text-slate-900">{{ number_format($totalUsers) }}</div>
                    <span class="mt-0.5 text-[11px] font-semibold text-slate-500">Akun terdaftar</span>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-xl">👥</div>
            </div>

            <div class="flex items-center justify-between rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Sedang Online</span>
                    <div class="mt-1 text-2xl font-black text-slate-900">{{ $onlineUsers === null ? '—' : number_format($onlineUsers) }}</div>
                    <span class="mt-0.5 text-[11px] font-semibold text-emerald-600">Aktif 5 menit terakhir</span>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-xl">🟢</div>
            </div>

            <div class="flex items-center justify-between rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Sedang Offline</span>
                    <div class="mt-1 text-2xl font-black text-slate-900">{{ $offlineUsers === null ? '—' : number_format($offlineUsers) }}</div>
                    <span class="mt-0.5 text-[11px] font-semibold text-slate-500">Tidak aktif saat ini</span>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-xl">⚪</div>
            </div>

            <div class="flex items-center justify-between rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Produk Aktif</span>
                    <div class="mt-1 text-2xl font-black text-slate-900">{{ number_format($totalActive) }}</div>
                    <span class="mt-0.5 text-[11px] font-semibold text-emerald-600">Tersedia di katalog</span>
                </div>
                <div class="dashboard-product-icon flex h-12 w-12 items-center justify-center rounded-xl text-xl font-bold">📦</div>
            </div>

            <div class="flex items-center justify-between rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Produk di Sampah</span>
                    <div class="mt-1 text-2xl font-black text-slate-900">{{ number_format($totalTrashed) }}</div>
                    <span class="mt-0.5 text-[11px] font-semibold text-amber-600">Dapat dipulihkan</span>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-xl">🗑️</div>
            </div>
        </div>
    </section>

    @if($showQuickNavigation)
        <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs sm:p-6" aria-labelledby="quick-links-heading">
            <div class="mb-4">
                <h2 id="quick-links-heading" class="text-sm font-extrabold text-slate-900">Navigasi Cepat</h2>
                <p class="mt-1 text-xs text-slate-500">Akses tindakan yang sering digunakan.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <button wire:click="openCreateModal"
                        type="button"
                        class="dashboard-primary-action inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-bold text-white shadow-md transition-all cursor-pointer">
                    <span class="text-base leading-none">+</span>
                    Tambah Produk
                </button>
                <button wire:click="toggleTrashView(false)"
                        type="button"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition-colors hover:bg-slate-50 cursor-pointer">
                    📦 Kelola Produk Aktif
                </button>
                <button wire:click="toggleTrashView(true)"
                        type="button"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-2.5 text-sm font-bold text-amber-800 transition-colors hover:bg-amber-100 cursor-pointer">
                    🗑️ Buka Kotak Sampah
                </button>
            </div>
            @if($onlineUsers === null)
                <p class="mt-4 text-xs text-amber-700">Statistik online/offline tersedia saat session driver menggunakan database.</p>
            @endif
        </section>
    @endif

    <!-- Main Table / Cards Container -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <!-- Controls Bar (Responsive: Stacks on mobile, inline on desktop) -->
        <div class="p-4 sm:p-6 border-b border-slate-100 space-y-4">
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                
                <!-- View Mode Tabs (Active vs Trash) -->
                <div class="inline-flex p-1 bg-slate-100 rounded-xl max-w-fit">
                    <button wire:click="toggleTrashView(false)" 
                            type="button"
                            class="px-3.5 py-1.5 text-xs sm:text-sm font-bold rounded-lg transition-all cursor-pointer {{ !$showTrash ? 'bg-white dashboard-active-tab-label shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                        📦 Produk Aktif ({{ $totalActive }})
                    </button>
                    <button wire:click="toggleTrashView(true)" 
                            type="button"
                            class="px-3.5 py-1.5 text-xs sm:text-sm font-bold rounded-lg transition-all cursor-pointer {{ $showTrash ? 'bg-white text-rose-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                        🗑️ Kotak Sampah ({{ $totalTrashed }})
                    </button>
                </div>

                <!-- Add Button (Only on active tab) -->
                @if(!$showTrash)
                    <div>
                        <button wire:click="openCreateModal" 
                                type="button" 
                                class="dashboard-primary-action w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 text-white text-sm font-bold rounded-xl shadow-md transition-all cursor-pointer">
                            <span class="text-base leading-none">+</span>
                            <span>Tambah Produk Baru</span>
                        </button>
                    </div>
                @endif
            </div>

            <!-- Search Bar -->
            <div class="relative">
                <input wire:model.live.debounce.300ms="search" 
                       type="text" 
                       placeholder="Cari berdasarkan nama produk atau deskripsi..." 
                       class="dashboard-form-input w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm placeholder:text-slate-400 focus:bg-white focus:outline-hidden transition-all">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    🔍
                </div>
                @if(!empty($search))
                    <button wire:click="$set('search', '')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-xs text-slate-400 hover:text-slate-600 font-bold">
                        Hapus filter &times;
                    </button>
                @endif
            </div>
        </div>

        <!-- Responsive Display: Desktop Table View (Hidden on mobile) -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-700">
                <thead class="bg-slate-50/80 border-b border-slate-200/80 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th scope="col" class="py-3.5 px-6">No.</th>
                        <th scope="col" class="py-3.5 px-6">Nama Produk</th>
                        <th scope="col" class="py-3.5 px-6">Harga</th>
                        <th scope="col" class="py-3.5 px-6">Stok</th>
                        <th scope="col" class="py-3.5 px-6">Status</th>
                        <th scope="col" class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $product)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="py-4 px-6 font-mono text-xs text-slate-400">
                                #{{ $products->firstItem() + $loop->index }}
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-bold text-slate-900">{{ $product->name }}</div>
                                <div class="text-xs text-slate-500 line-clamp-1 max-w-sm mt-0.5">
                                    {{ $product->description ?: 'Tidak ada keterangan tambahan.' }}
                                </div>
                            </td>
                            <td class="py-4 px-6 font-semibold text-slate-900">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-6">
                                @if($product->stock > 5)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ $product->stock }} unit
                                    </span>
                                @elseif($product->stock > 0)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        {{ $product->stock }} (Menipis)
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        Habis
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                @if($product->trashed())
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-rose-100 text-rose-800">
                                        Dihapus Sementara
                                    </span>
                                @else
                                    <span class="dashboard-active-product-badge inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold">
                                        Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <!-- Detail Button -->
                                    <button wire:click="showDetail({{ $product->id }})" 
                                            type="button" 
                                            class="p-1.5 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition-colors cursor-pointer"
                                            title="Lihat Detail">
                                        👁️
                                    </button>

                                    @if($showTrash)
                                        <!-- Restore Button -->
                                        <button wire:click="restore({{ $product->id }})" 
                                                type="button" 
                                                class="px-2.5 py-1 rounded-lg text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 transition-colors cursor-pointer">
                                            Pulihkan
                                        </button>
                                        <!-- Force Delete Button -->
                                        <button wire:click="forceDelete({{ $product->id }})" 
                                                wire:confirm="Yakin ingin menghapus produk ini secara permanen? Data tidak dapat dikembalikan!"
                                                type="button" 
                                                class="px-2.5 py-1 rounded-lg text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition-colors cursor-pointer">
                                            Hapus Permanen
                                        </button>
                                    @else
                                        <!-- Edit Button -->
                                        <button wire:click="openEditModal({{ $product->id }})" 
                                                type="button" 
                                                class="px-2.5 py-1 rounded-lg text-xs font-bold text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200 transition-colors cursor-pointer">
                                            Ubah
                                        </button>
                                        <!-- Soft Delete Button -->
                                        <button wire:click="delete({{ $product->id }})" 
                                                wire:confirm="Pindahkan produk ke kotak sampah (Soft Delete)?"
                                                type="button" 
                                                class="px-2.5 py-1 rounded-lg text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition-colors cursor-pointer">
                                            Hapus
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                <div class="text-3xl mb-2">🔍</div>
                                <div class="font-bold text-slate-700">Tidak ada data produk ditemukan</div>
                                <div class="text-xs text-slate-400 mt-1">Coba sesuaikan kata kunci pencarian atau tambahkan produk baru.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Responsive Display: Mobile Cards View (Visible on mobile only) -->
        <div class="block md:hidden divide-y divide-slate-100">
            @forelse($products as $product)
                <div class="p-4 space-y-3 hover:bg-slate-50 transition-colors">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="text-[10px] font-mono text-slate-400">#{{ $products->firstItem() + $loop->index }}</span>
                            <h3 class="font-bold text-base text-slate-900 leading-snug">{{ $product->name }}</h3>
                        </div>
                        <span class="dashboard-product-price text-sm font-extrabold shrink-0">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </span>
                    </div>

                    <p class="text-xs text-slate-500 line-clamp-2">
                        {{ $product->description ?: 'Tidak ada keterangan tambahan.' }}
                    </p>

                    <div class="flex items-center justify-between text-xs pt-1">
                        <span class="text-slate-500">
                            Stok: <strong class="text-slate-800">{{ $product->stock }} unit</strong>
                        </span>
                        @if($product->trashed())
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800">
                                Dihapus Sementara
                            </span>
                        @else
                            <span class="dashboard-active-product-badge px-2 py-0.5 rounded text-[10px] font-bold">
                                Aktif
                            </span>
                        @endif
                    </div>

                    <!-- Mobile Action Buttons -->
                    <div class="pt-2 flex items-center gap-2">
                        <button wire:click="showDetail({{ $product->id }})" 
                                type="button" 
                                class="flex-1 py-1.5 px-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg text-center cursor-pointer">
                            Detail
                        </button>

                        @if($showTrash)
                            <button wire:click="restore({{ $product->id }})" 
                                    type="button" 
                                    class="flex-1 py-1.5 px-2 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-lg border border-emerald-200 text-center cursor-pointer">
                                Pulihkan
                            </button>
                            <button wire:click="forceDelete({{ $product->id }})" 
                                    wire:confirm="Hapus permanen?"
                                    type="button" 
                                    class="flex-1 py-1.5 px-2 bg-rose-50 text-rose-700 text-xs font-bold rounded-lg border border-rose-200 text-center cursor-pointer">
                                Permanen
                            </button>
                        @else
                            <button wire:click="openEditModal({{ $product->id }})" 
                                    type="button" 
                                    class="flex-1 py-1.5 px-2 bg-amber-50 text-amber-700 text-xs font-bold rounded-lg border border-amber-200 text-center cursor-pointer">
                                Ubah
                            </button>
                            <button wire:click="delete({{ $product->id }})" 
                                    wire:confirm="Pindahkan ke sampah?"
                                    type="button" 
                                    class="flex-1 py-1.5 px-2 bg-rose-50 text-rose-700 text-xs font-bold rounded-lg border border-rose-200 text-center cursor-pointer">
                                Hapus
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-slate-400">
                    <div class="text-3xl mb-1">🔍</div>
                    <div class="font-bold text-slate-700 text-sm">Tidak ada produk ditemukan</div>
                    <div class="text-xs text-slate-400 mt-1">Coba kata kunci lain atau tambahkan data.</div>
                </div>
            @endforelse
        </div>

        <!-- Pagination Bar -->
        <div class="p-4 sm:p-6 border-t border-slate-100 bg-slate-50/50">
            {{ $products->links() }}
        </div>
    </div>

    <!-- Alpine.js Modal for Create / Edit Product -->
    @if($isFormModalOpen)
        <div class="fixed inset-0 z-50 overflow-y-auto"
             x-data
             @keydown.escape.window="$wire.closeModals()">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" 
                 wire:click="closeModals"></div>

            <div class="min-h-full flex items-center justify-center p-4">
                <div class="relative bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-lg p-6 sm:p-8 overflow-hidden z-10"
                     @click.stop>
                    
                    <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                        <h2 class="text-lg font-bold text-slate-900">
                            {{ $selected_id ? '✏️ Ubah Data Produk' : '✨ Tambah Produk Baru' }}
                        </h2>
                        <button wire:click="closeModals" class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
                    </div>

                    <form wire:submit.prevent="save" class="space-y-4">
                        <!-- Product Name -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">
                                Nama Produk <span class="text-rose-500">*</span>
                            </label>
                            <input wire:model.defer="name" 
                                   type="text" 
                                   required 
                                   placeholder="Contoh: MacBook Pro 16 M3" 
                                   class="dashboard-form-input w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:bg-white focus:outline-hidden transition-all @error('name') @enderror">
                            @error('name') <span class="text-rose-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Price & Stock Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">
                                    Harga (IDR) <span class="text-rose-500">*</span>
                                </label>
                                <input wire:model.defer="price" 
                                       type="number" 
                                       min="0" 
                                       step="1000"
                                       required 
                                       placeholder="Contoh: 25000000" 
                                       class="dashboard-form-input w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:bg-white focus:outline-hidden transition-all @error('price') @enderror">
                                @error('price') <span class="text-rose-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">
                                    Jumlah Stok <span class="text-rose-500">*</span>
                                </label>
                                <input wire:model.defer="stock" 
                                       type="number" 
                                       min="0" 
                                       required 
                                       placeholder="Contoh: 15" 
                                       class="dashboard-form-input w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:bg-white focus:outline-hidden transition-all @error('stock') @enderror">
                                @error('stock') <span class="text-rose-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">
                                Deskripsi / Catatan Tambahan
                            </label>
                            <textarea wire:model.defer="description" 
                                      rows="3" 
                                      placeholder="Keterangan spesifikasi produk..." 
                                      class="dashboard-form-input w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm focus:bg-white focus:outline-hidden transition-all @error('description') @enderror"></textarea>
                            @error('description') <span class="text-rose-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                            <button type="button" 
                                    wire:click="closeModals" 
                                    class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition-colors cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" 
                                    wire:loading.attr="disabled"
                                    class="dashboard-primary-action px-5 py-2 text-white text-xs font-bold rounded-xl shadow-md transition-colors flex items-center gap-1.5 cursor-pointer">
                                <span wire:loading.remove wire:target="save">{{ $selected_id ? 'Perbarui Data' : 'Simpan Produk' }}</span>
                                <span wire:loading wire:target="save">Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Alpine.js Detail Modal -->
    @if($isDetailModalOpen && $detailProduct)
        <div class="fixed inset-0 z-50 overflow-y-auto"
             x-data
             @keydown.escape.window="$wire.closeModals()">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs" 
                 wire:click="closeModals"></div>

            <div class="min-h-full flex items-center justify-center p-4">
                <div class="relative bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-lg max-h-[90vh] overflow-y-auto p-6 z-10"
                     @click.stop>
                    
                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                        <div class="flex items-center gap-2">
                            <div class="dashboard-detail-icon h-8 w-8 rounded-lg flex items-center justify-center font-bold text-sm">
                                📦
                            </div>
                            <h3 class="font-bold text-base text-slate-900">Detail Informasi Produk</h3>
                        </div>
                        <button wire:click="closeModals" class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
                    </div>

                    <div class="space-y-3 text-sm">
                        <div>
                            <span class="text-xs text-slate-400 uppercase font-semibold">Nama Produk</span>
                            <div class="text-base font-bold text-slate-900">{{ $detailProduct->name }}</div>
                        </div>

                        <div class="grid grid-cols-2 gap-2 bg-slate-50 p-3 rounded-xl border border-slate-100">
                            <div>
                                <span class="text-xs text-slate-400">Harga Satuan:</span>
                                <div class="dashboard-detail-price font-extrabold">Rp {{ number_format($detailProduct->price, 0, ',', '.') }}</div>
                            </div>
                            <div>
                                <span class="text-xs text-slate-400">Total Stok:</span>
                                <div class="font-bold text-slate-800">{{ $detailProduct->stock }} unit</div>
                            </div>
                        </div>

                        <div>
                            <span class="text-xs text-slate-400 uppercase font-semibold">Deskripsi:</span>
                            <p class="text-slate-600 text-xs mt-1 bg-slate-50 p-3 rounded-xl border border-slate-100 leading-relaxed">
                                {{ $detailProduct->description ?: 'Tidak ada deskripsi.' }}
                            </p>
                        </div>

                        <div class="text-[11px] text-slate-400 pt-2 border-t border-slate-100 flex justify-between">
                            <span>Dibuat: {{ $detailProduct->created_at->format('d M Y H:i') }}</span>
                            @if($detailProduct->trashed())
                                <span class="text-rose-500 font-bold">Status: Soft-Deleted ({{ $detailProduct->deleted_at->format('d M Y H:i') }})</span>
                            @else
                                <span class="text-emerald-600 font-bold">Status: Aktif</span>
                            @endif
                        </div>

                        <!-- Fitur Komentar Produk -->
                        <div class="pt-4 border-t border-slate-100">
                            <livewire:komentar-produk :product_id="$detailProduct->id" :key="'komentar-'.$detailProduct->id" />
                        </div>
                    </div>

                    <div class="pt-4 mt-4 border-t border-slate-100 flex justify-end">
                        <button type="button" 
                                wire:click="closeModals" 
                                class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition-colors cursor-pointer">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>
