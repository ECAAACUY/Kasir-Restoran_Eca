<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;

class ProductController extends Controller
{
    public function store(Request $request)
    {
        // Remove dots (thousand separators) if any
        $request->merge([
            'harga' => str_replace('.', '', $request->harga),
            'stok' => str_replace('.', '', $request->stok),
        ]);

        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
        ]);

        Product::create($request->all());
        return redirect()->back()->with('success', 'Produk berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        // Remove dots (thousand separators) if any
        $request->merge([
            'harga' => str_replace('.', '', $request->harga),
            'stok' => str_replace('.', '', $request->stok),
        ]);

        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
        ]);

        $product = Product::findOrFail($id);
        $product->update($request->all());
        return redirect()->back()->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->back()->with('success', 'Produk berhasil dihapus!');
    }
}
