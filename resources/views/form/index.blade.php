@extends('layouts.app')

@section('title', 'Daftar Pinjaman')

@section('content')
<div class="max-w-5xl mx-auto bg-white shadow-lg rounded-2xl p-8 mt-10">
    <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">Daftar Pinjaman</h2>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full border-collapse border border-gray-300">
        <thead class="bg-gray-100">
            <tr>
                <th class="border p-3">Nama Peminjam</th>
                <th class="border p-3">Nama Barang</th>
                <th class="border p-3">Jumlah</th>
                <th class="border p-3">Tanggal Pinjam</th>
                <th class="border p-3">Tanggal Kembali</th>
                <th class="border p-3">Status</th>
                <th class="border p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($forms as $form)
                <tr>
                    <td class="border p-3">{{ $form->nama_peminjam }}</td>
                    <td class="border p-3">{{ $form->nama_barang }}</td>
                    <td class="border p-3">{{ $form->jumlah_barang }}</td>
                    <td class="border p-3">{{ $form->tanggal_pinjam }}</td>
                    <td class="border p-3">{{ $form->tanggal_kembali }}</td>
                    <td class="border p-3">
                        <span class="px-2 py-1 rounded text-white 
                            @if($form->status == 'pending') bg-yellow-500 
                            @elseif($form->status == 'approved') bg-green-600 
                            @else bg-red-600 @endif">
                            {{ ucfirst($form->status) }}
                        </span>
                    </td>
                    <td class="border p-3 space-x-2">
    @if($form->status == 'pending')
        <form action="{{ route('form.approve', $form->id) }}" method="POST" class="inline">
            @csrf
            <button class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">Approve</button>
        </form>
        <form action="{{ route('form.decline', $form->id) }}" method="POST" class="inline">
            @csrf
            <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Decline</button>
        </form>
    @endif
</td>


                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center p-4">Belum ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $forms->links() }}
    </div>
</div>
@endsection
