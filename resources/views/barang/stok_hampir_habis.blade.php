@extends('layouts.app')

@section('title', 'Barang Hampir Habis')

@section('content')
<div class="w-full max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-4 md:mb-6">
        <h2 class="text-xl md:text-2xl font-bold">Barang Hampir Habis</h2>
        <div class="flex gap-2">
            <a href="{{ route('barang.stok.hampir-habis.cetak') }}" target="_blank" class="bg-green-500 text-white px-3 md:px-4 py-2 rounded hover:bg-green-600 text-sm md:text-base">Cetak</a>
            <a href="{{ route('barang.index') }}" class="bg-gray-500 text-white px-3 md:px-4 py-2 rounded hover:bg-gray-600 text-sm md:text-base">Kembali</a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full text-sm md:text-base">
            <thead class="bg-yellow-100 border-b">
                <tr>
                    <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-gray-700">No</th>
                    <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-gray-700">Kode</th>
                    <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-gray-700">Nama</th>
                    <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-gray-700">Jenis</th>
                    <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-gray-700">Stok</th>
                    <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-gray-700">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($barangHampirHabis as $index => $item)
                <tr class="hover:bg-gray-50">
                    <td class="px-2 md:px-4 py-2 md:py-3 text-xs md:text-sm">{{ $index + 1 }}</td>
                    <td class="px-2 md:px-4 py-2 md:py-3 text-xs md:text-sm font-medium">{{ $item->kode_barang }}</td>
                    <td class="px-2 md:px-4 py-2 md:py-3 text-xs md:text-sm">{{ $item->nama_barang }}</td>
                    <td class="px-2 md:px-4 py-2 md:py-3 text-xs md:text-sm">{{ $item->jenis_barang }}</td>
                    <td class="px-2 md:px-4 py-2 md:py-3 text-xs md:text-sm">
                        <span class="px-2 py-1 text-xs font-medium rounded-full
                            @if($item->stok <= 1) bg-red-100 text-red-800
                            @elseif($item->stok <= 2 && $item->jenis_barang == 'Buku') bg-red-100 text-red-800
                            @elseif($item->stok < 5 && $item->jenis_barang == 'ATK') bg-orange-100 text-orange-800
                            @elseif($item->stok < 25 && $item->jenis_barang == 'Kertas') bg-yellow-100 text-yellow-800
                            @else bg-blue-100 text-blue-800 @endif">
                            {{ $item->stok }}
                        </span>
                    </td>
                    <td class="px-2 md:px-4 py-2 md:py-3 text-xs md:text-sm">
                        @if($item->jenis_barang == 'ATK' && $item->stok < 5)
                            <span class="px-2 py-1 text-xs font-medium bg-orange-100 text-orange-800 rounded-full">Perlu Dibeli</span>
                        @elseif($item->jenis_barang == 'Buku' && $item->stok < 2)
                            <span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">Perlu Dibeli Segera</span>
                        @elseif($item->jenis_barang == 'Kertas' && $item->stok < 25)
                            <span class="px-2 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">Perlu Dibeli</span>
                        @elseif($item->jenis_barang == 'Lem Perekat' && $item->stok == 1)
                            <span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">Perlu Dibeli Segera</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-2 md:px-4 py-4 text-center text-gray-500 text-sm">
                        Tidak ada barang yang hampir habis
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 md:mt-6 bg-blue-50 p-4 rounded-lg">
        <h3 class="text-sm md:text-base font-semibold text-blue-800 mb-2">Kriteria Barang Hampir Habis:</h3>
        <ul class="text-xs md:text-sm text-blue-700 space-y-1">
            <li>• ATK: Stok kurang dari 5</li>
            <li>• Buku: Stok kurang dari 2</li>
            <li>• Kertas: Stok kurang dari 25</li>
            <li>• Lem Perekat: Stok sama dengan 1</li>
        </ul>
    </div>
</div>
@endsection
