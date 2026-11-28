<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $query = Product::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }

        $products = $query->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Daftar produk berhasil diambil',
            'data'    => $products,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $product = Product::create($validated);

        // Clear relevant cache keys
        Cache::flush();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dibuat',
            'data'    => $product,
        ], 201);
    }

    public function show(string $id)
    {
        $product = Product::findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail produk berhasil diambil',
            'data'    => $product,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name'        => 'sometimes|required|string|max:255',
            'price'       => 'sometimes|required|numeric|min:0',
            'stock'       => 'sometimes|required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $product->update($validated);

        Cache::flush();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil diperbarui',
            'data'    => $product,
        ]);
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        Cache::flush();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus sementara (Soft Delete)',
        ]);
    }

    public function trash()
    {
        $trashed = Product::onlyTrashed()->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Daftar produk yang dihapus sementara (Trash)',
            'data'    => $trashed,
        ]);
    }

    public function restore(string $id)
    {
        $product = Product::withTrashed()->findOrFail($id);
        $product->restore();

        Cache::flush();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dipulihkan dari sampah',
            'data'    => $product,
        ]);
    }

    public function forceDelete(string $id)
    {
        $product = Product::withTrashed()->findOrFail($id);
        $product->forceDelete();

        Cache::flush();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus secara permanen',
        ]);
    }
}