<?php

namespace App\Livewire\Products;

use App\Jobs\ProcessCacheCleanup;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Dashboard - Case 3 Management')]
class Index extends Component
{
    use WithPagination;

    // Form inputs
    public string $name = '';
    public string $price = '';
    public string $stock = '';
    public string $description = '';
    public ?int $selected_id = null;

    // UI state
    #[Url]
    public string $search = '';
    public bool $showTrash = false;
    public bool $isFormModalOpen = false;
    public bool $isDetailModalOpen = false;
    public ?Product $detailProduct = null;

    // Cache metrics
    public array $cacheInfo = [
        'is_hit'    => false,
        'duration'  => 0,
        'key'       => '',
        'driver'    => '',
        'time'      => '',
    ];

    protected function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'min:3', 'max:255'],
            'price'       => ['required', 'numeric', 'min:0'],
            'stock'       => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required'     => 'Nama produk wajib diisi.',
            'name.min'          => 'Nama produk minimal 3 karakter.',
            'price.required'    => 'Harga produk wajib diisi.',
            'price.numeric'     => 'Harga harus berupa angka numerik valid.',
            'price.min'         => 'Harga tidak boleh negatif.',
            'stock.required'    => 'Jumlah stok wajib diisi.',
            'stock.integer'     => 'Stok harus berupa bilangan bulat.',
            'stock.min'         => 'Stok tidak boleh kurang dari 0.',
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->resetInput();
        $this->resetErrorBag();
        $this->isFormModalOpen = true;
    }

    public function openEditModal(int $id)
    {
        $this->resetErrorBag();
        $product = Product::findOrFail($id);
        $this->selected_id = $id;
        $this->name        = $product->name;
        $this->price       = (string) $product->price;
        $this->stock       = (string) $product->stock;
        $this->description = $product->description ?? '';

        $this->isFormModalOpen = true;
    }

    public function showDetail(int $id)
    {
        $this->detailProduct = Product::withTrashed()->findOrFail($id);
        $this->isDetailModalOpen = true;
    }

    public function closeModals()
    {
        $this->isFormModalOpen = false;
        $this->isDetailModalOpen = false;
        $this->resetInput();
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name'        => $this->name,
            'price'       => (float) $this->price,
            'stock'       => (int) $this->stock,
            'description' => $this->description ?: null,
        ];

        if ($this->selected_id) {
            $product = Product::findOrFail($this->selected_id);
            $product->update($data);
            session()->flash('success', "Produk '{$product->name}' berhasil diperbarui.");
        } else {
            $product = Product::create($data);
            session()->flash('success', "Produk baru '{$product->name}' berhasil ditambahkan.");
        }

        $this->clearCache();
        $this->closeModals();
    }

    public function delete(int $id)
    {
        $product = Product::findOrFail($id);
        $name = $product->name;
        $product->delete();

        $this->clearCache();
        session()->flash('success', "Produk '{$name}' berhasil dipindahkan ke kotak sampah (Soft Delete).");
    }

    public function restore(int $id)
    {
        $product = Product::withTrashed()->findOrFail($id);
        $name = $product->name;
        $product->restore();

        $this->clearCache();
        session()->flash('success', "Produk '{$name}' berhasil dipulihkan dari kotak sampah.");
    }

    public function forceDelete(int $id)
    {
        $product = Product::withTrashed()->findOrFail($id);
        $name = $product->name;
        $product->forceDelete();

        $this->clearCache();
        session()->flash('success', "Produk '{$name}' telah dihapus secara permanen dari basis data.");
    }

    public function toggleTrashView(bool $state)
    {
        $this->showTrash = $state;
        $this->resetPage();
    }

    public function clearCache()
    {
        Cache::flush();
        session()->flash('success', 'Seluruh Cache halaman telah dibersihkan secara instan!');
    }

    public function dispatchCleanupJob()
    {
        // Memanfaatkan Job & Queue secara asynchronous
        ProcessCacheCleanup::dispatch();
        session()->flash('success', 'Job antrean (ProcessCacheCleanup) berhasil didispatch ke Queue Database Laragon!');
    }

    public function resetInput()
    {
        $this->reset(['name', 'price', 'stock', 'description', 'selected_id']);
    }

    public function render()
    {
        $page = $this->getPage();
        $type = $this->showTrash ? 'trash' : 'active';
        $cacheKey = "products_{$type}_page_{$page}_search_" . md5($this->search);

        // Pengukuran performa Cache HIT vs MISS
        $isHit = Cache::has($cacheKey);
        $startTime = microtime(true);

        $products = Cache::remember($cacheKey, 60, function () {
            $query = $this->showTrash ? Product::query() : Product::query();

            if (!empty($this->search)) {
                $query->searchProduct($this->search); 
            }

            return $query->latest()->paginate(8);
        });

        $duration = round((microtime(true) - $startTime) * 1000, 2);

        $this->cacheInfo = [
            'is_hit'   => $isHit,
            'duration' => $duration,
            'key'      => $cacheKey,
            'driver'   => config('cache.default', 'database'),
            'time'     => now()->format('H:i:s'),
        ];

        // Hitung statistik untuk dasbor ringkas
        $totalActive  = Product::count();
        $totalTrashed = Product::onlyTrashed()->count();
        $totalUsers = User::count();
        $onlineUsers = null;

        if (config('session.driver') === 'database') {
            $sessionTable = config('session.table', 'sessions');
            $onlineUsers = DB::table("{$sessionTable} as active_sessions")
                ->join('users', 'active_sessions.user_id', '=', 'users.id')
                ->where('active_sessions.last_activity', '>=', now()->subMinutes(5)->timestamp)
                ->distinct()
                ->count('active_sessions.user_id');
        }

        return view('livewire.products.index', [
            'products'     => $products,
            'totalActive'  => $totalActive,
            'totalTrashed' => $totalTrashed,
            'totalUsers'   => $totalUsers,
            'onlineUsers'  => $onlineUsers,
            'offlineUsers' => $onlineUsers === null ? null : max(0, $totalUsers - $onlineUsers),
        ]);
    }
}