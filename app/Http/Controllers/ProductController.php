<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('dashboard', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'status_barang' => 'required|string|max:255',
            'gambar_barang' => 'nullable|image|max:2048',
            'jumlah_barang' => 'required|integer|min:0',
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar_barang')) {
            $gambarPath = $request->file('gambar_barang')->store('products', 'public');
        }

        Product::create([
            'nama_barang' => $request->nama_barang,
            'status_barang' => $request->status_barang,
            'gambar_barang' => $gambarPath,
            'jumlah_barang' => $request->jumlah_barang,
        ]);

        return redirect()->route('dashboard')->with('success', 'Produk ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'status_barang' => 'required|string|max:255',
            'gambar_barang' => 'nullable|image|max:2048',
            'jumlah_barang' => 'required|integer|min:0',
        ]);

        $gambarPath = $product->gambar_barang;
        if ($request->hasFile('gambar_barang')) {
            $gambarPath = $request->file('gambar_barang')->store('products', 'public');
        }

        $product->update([
            'nama_barang' => $request->nama_barang,
            'status_barang' => $request->status_barang,
            'gambar_barang' => $gambarPath,
            'jumlah_barang' => $request->jumlah_barang,
        ]);

        return redirect()->route('dashboard')->with('success', 'Produk diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        if ($product->gambar_barang && file_exists(storage_path("app/public/{$product->gambar_barang}"))) {
            unlink(storage_path("app/public/{$product->gambar_barang}"));
        }

        $product->delete();
        return redirect()->route('dashboard')->with('success', 'Produk dihapus!');
    }
}
