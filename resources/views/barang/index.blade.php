@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')
<div class="flex justify-end mb-4 md:mb-6">
    <a href="{{ route('barang.create') }}" class="bg-blue-500 text-white px-3 md:px-4 py-2 rounded hover:bg-blue-600 text-sm md:text-base">Tambah Barang</a>
</div>

<!-- Search Form -->
<form method="GET" class="mb-4 md:mb-6">
    <div class="flex flex-col sm:flex-row gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari barang..."
               class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 text-sm">Cari</button>
    </div>
</form>

<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-sm md:text-base">
        <thead class="bg-blue-700 border-b">
            <tr>
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white">No</th>
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white">Kode</th>
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white">Nama</th>
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white">Jenis</th>
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white">Harga Beli</th>
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white">Harga Jual</th>
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white">Stok</th>
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($barang as $index => $item)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-2 md:px-4 py-2 md:py-3 text-xs md:text-sm">{{ $barang->firstItem() + $index }}</td>
                <td class="px-2 md:px-4 py-2 md:py-3 text-xs md:text-sm font-medium">{{ $item->kode_barang }}</td>
                <td class="px-2 md:px-4 py-2 md:py-3 text-xs md:text-sm">{{ $item->nama_barang }}</td>
                <td class="px-2 md:px-4 py-2 md:py-3 text-xs md:text-sm">{{ $item->jenis_barang }}</td>
                <td class="px-2 md:px-4 py-2 md:py-3 text-xs md:text-sm">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                <td class="px-2 md:px-4 py-2 md:py-3 text-xs md:text-sm">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                <td class="px-2 md:px-4 py-2 md:py-3 text-xs md:text-sm">{{ $item->stok }}</td>
                <td class="px-2 md:px-4 py-2 md:py-3 text-xs md:text-sm space-x-2">
                    <a href="{{ route('barang.edit', $item->id_barang) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                    <form method="POST" action="{{ route('barang.destroy', $item->id_barang) }}" class="inline" onsubmit="return confirm('Yakin hapus?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-4 py-4 text-center text-gray-500 text-sm">Tidak ada data barang</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4 md:mt-6">
    {{ $barang->links() }}
</div>
@endsection
