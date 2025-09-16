@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-lg rounded-2xl p-8 mt-10">
    <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">Edit Produk</h2>

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Nama Produk -->
        <div>
            <label class="block font-semibold text-gray-700">Nama Produk</label>
            <input type="text" name="nama_barang" value="{{ old('nama_barang', $product->nama_barang) }}"
                class="w-full border rounded-xl p-3 focus:ring focus:ring-blue-400">
            @error('nama_barang') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <!-- Jumlah Produk -->
        <div>
            <label class="block font-semibold text-gray-700">Jumlah</label>
            <input type="number" name="jumlah_barang" value="{{ old('jumlah_barang', $product->jumlah_barang) }}"
                class="w-full border rounded-xl p-3 focus:ring focus:ring-blue-400">
            @error('jumlah_barang') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <!-- Kategori Produk -->
        <div>
            <label class="block font-semibold text-gray-700">Kondisi</label>
            <select name="status_barang" id="status_barang" class="w-full border rounded-xl p-3 focus:ring focus:ring-blue-400" placeholder="Masukkan kondisi">
                <option value="Baik">Baik</option>
                <option value="Rusak">Rusak</option>
            </select>
            @error('status_barang') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <!-- Gambar Produk -->
        <div>
            <label class="block font-semibold text-gray-700">Gambar Produk</label>
            <input type="file" name="gambar_barang" id="gambarInput" class="w-full border rounded-xl p-3 bg-gray-50">

            @if($product->gambar_barang)
                <div class="mt-4">
                    <p class="text-sm text-gray-500 mb-2">Gambar Lama:</p>
                    <img src="{{ asset('storage/'.$product->gambar_barang) }}" class="w-40 h-40 object-cover rounded-xl border">
                </div>
            @endif

            <!-- Preview Baru -->
            <div class="mt-4">
                <p class="text-sm text-gray-500 mb-2">Preview Gambar Baru:</p>
                <img id="previewImage" class="w-40 h-40 object-cover rounded-xl border hidden">
            </div>
        </div>

        <!-- Tombol Submit -->
        <div class="text-center">
            <button type="submit" class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-xl shadow-lg transition">
                Update Produk
            </button>
        </div>
    </form>
</div>

@endsection
