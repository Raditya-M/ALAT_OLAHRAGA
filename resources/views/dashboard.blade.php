@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<!-- Clean black and white dashboard styling -->
<div class="max-w-6xl mx-auto mt-10 px-4">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl text-black font-bold">Daftar Produk</h1>
        <a href="{{ route('products.create') }}" class="px-6 py-3 bg-black text-white rounded-xl font-semibold shadow-sm hover:bg-gray-800 transition-all duration-200">
            + Tambah Produk
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border-2 border-green-200 text-green-800 rounded-xl font-medium">
            {{ session('success') }}
        </div>
    @endif

    <!-- Clean black and white table styling -->
    <div class="bg-white border-2 border-black rounded-xl shadow-lg overflow-hidden">
        <table class="w-full border-collapse">
            <thead class="bg-gray-50 border-b-2 border-black">
                <tr>
                    <th class="p-4 text-left font-bold text-black">#</th>
                    <th class="p-4 text-left font-bold text-black">Nama Barang</th>
                    <th class="p-4 text-left font-bold text-black">Kondisi</th>
                    <th class="p-4 text-left font-bold text-black">Jumlah</th>
                    <th class="p-4 text-left font-bold text-black">Gambar</th>
                    <th class="p-4 text-center font-bold text-black">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr class="border-b border-gray-200 hover:bg-gray-50 transition-colors duration-150">
                    <td class="p-4 font-medium text-black">{{ $loop->iteration }}</td>
                    <td class="p-4 font-medium text-black">{{ $product->nama_barang }}</td>
                    <td class="p-4 text-gray-700">{{ $product->status_barang }}</td>
                    <td class="p-4 text-gray-700">{{ $product->jumlah_barang }}</td>
                    <td class="p-4">
                        @if($product->gambar_barang)
                            <img src="{{ asset('storage/'.$product->gambar_barang) }}" class="w-16 h-16 object-cover rounded-lg border-2 border-gray-200">
                        @else
                            <span class="text-gray-500 font-medium">-</span>
                        @endif
                    </td>
                    <td class="p-4 text-center">
                        <div class="flex gap-2 justify-center">
                            <a href="{{ route('products.edit', $product->id) }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg font-medium hover:bg-gray-700 transition-colors duration-200">Edit</a>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('hapus?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="px-4 py-2 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition-colors duration-200">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center p-8 text-gray-500 font-medium">Belum ada produk</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">
        {{ $products->links() }}
    </div>
</div>
@endsection
