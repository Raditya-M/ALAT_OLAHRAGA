@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-lg rounded-2xl p-8 mt-10">
    <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">Tambah Produk</h2>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Nama Produk -->
        <div>
            <label class="block font-semibold text-gray-700">Nama Barang</label>
            <input type="text" name="nama_barang" class="w-full border rounded-xl p-3 focus:ring focus:ring-blue-400" placeholder="Masukkan barang">
            @error('nama_barang') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <!-- Stok Produk -->
        <div>
            <label class="block font-semibold text-gray-700">Jumlah</label>
            <input type="number" name="jumlah_barang" class="w-full border rounded-xl p-3 focus:ring focus:ring-blue-400" placeholder="Masukkan jumlah">
            @error('jumlah_barang') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <!-- Kondisi Produk -->
        <div>
            <label class="block font-semibold text-gray-700">Kondisi</label>
            <select name="status_barang" id="status_barang" class="w-full border rounded-xl p-3 focus:ring focus:ring-blue-400" placeholder="Masukkan kondisi">
                <option value="Baik">Baik</option>
                <option value="Rusak">Rusak</option>
            </select>
            @error('status_barang') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <!-- Gambar Produk + Preview -->
        <div>
            <label class="block font-semibold text-gray-700">Gambar</label>
            <input type="file" name="gambar_barang" id="gambarInput" class="w-full border rounded-xl p-3 bg-gray-50">
            @error('gambar_barang') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror

            <!-- Preview Container -->
            <div class="mt-4">
                <p class="text-sm text-gray-500 mb-2">Preview:</p>
                <img id="previewImage" class="w-40 h-40 object-cover rounded-xl border hidden">
            </div>
        </div>

        <!-- Tombol Submit -->
        <div class="text-center">
            <button type="submit" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl shadow-lg hover:bg-blue-700 transition">
                Simpan Produk
            </button>
        </div>
    </form>
</div>

<!-- Script Preview Gambar -->
<script>
    document.getElementById('gambarInput').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('previewImage');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        } else {
            preview.src = "";
            preview.classList.add('hidden');
        }
    });
</script>
@endsection
