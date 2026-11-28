<?php

namespace App\Livewire;

use App\Models\Komentar;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class KomentarProduk extends Component
{
    public int|string $product_id;
    public string $komentar = '';

    protected function rules(): array
    {
        return [
            'komentar' => ['required', 'string', 'min:3', 'max:500'],
        ];
    }

    protected function messages(): array
    {
        return [
            'komentar.required' => 'Komentar tidak boleh kosong.',
            'komentar.string'   => 'Komentar harus berupa teks.',
            'komentar.min'      => 'Komentar minimal berisi 3 karakter.',
            'komentar.max'      => 'Komentar maksimal berisi 500 karakter.',
        ];
    }

    public function mount($product_id): void
    {
        $this->product_id = (int) $product_id;
    }

    public function kirimKomentar(): void
    {
        if (!Auth::check()) {
            session()->flash('error_komentar', 'Anda harus login terlebih dahulu untuk mengirim komentar.');
            return;
        }

        $this->validate();

        Komentar::create([
            'user_id'    => Auth::id(),
            'product_id' => $this->product_id,
            'komentar'   => $this->komentar,
        ]);

        $this->reset('komentar');
        session()->flash('success_komentar', 'Komentar berhasil ditambahkan.');
    }

    public function render()
    {
        $daftarKomentar = Komentar::with('user')
            ->where('product_id', $this->product_id)
            ->latest()
            ->get();

        return view('livewire.komentar-produk', [
            'daftarKomentar' => $daftarKomentar,
        ]);
    }
}
