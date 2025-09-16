@extends('layouts.app')

@section('title', 'Pinjem Produk')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-lg rounded-2xl p-8 mt-10">
    <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">Form Peminjaman</h2>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('form.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Nama Peminjam -->
        <div>
            <label class="block font-semibold text-gray-700">Nama Peminjam</label>
            <input type="text" name="nama_peminjam" class="w-full border rounded-xl p-3 focus:ring focus:ring-blue-400" placeholder="Masukkan Nama">
            @error('nama_peminjam') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <!-- Tanggal Pinjam -->
        <div>
            <label class="block font-semibold text-gray-700">Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" class="w-full border rounded-xl p-3 focus:ring focus:ring-blue-400">
            @error('tanggal_pinjam') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <!-- Tanggal Kembali -->
        <div>
            <label class="block font-semibold text-gray-700">Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" class="w-full border rounded-xl p-3 focus:ring focus:ring-blue-400">
            @error('tanggal_kembali') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <!-- Nama Barang -->
        <div>
            <label class="block font-semibold text-gray-700">Nama Barang</label>
            <input type="text" name="nama_barang" class="w-full border rounded-xl p-3 focus:ring focus:ring-blue-400" placeholder="Nama barang">
            @error('nama_barang') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <!-- Jumlah Barang -->
        <div>
            <label class="block font-semibold text-gray-700">Jumlah Barang</label>
            <input type="number" name="jumlah_barang" class="w-full border rounded-xl p-3 focus:ring focus:ring-blue-400" placeholder="Jumlah barang">
            @error('jumlah_barang') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <!-- Tombol Submit -->
        <div class="text-center">
            <button type="submit" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl shadow-lg hover:bg-blue-700 transition">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
