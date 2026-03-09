@extends('layouts.app')

@section('title', 'Barang Habis')

@section('content')
<div class="w-full max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-4 md:mb-6">
        <h2 class="text-xl md:text-2xl font-bold">Barang Habis</h2>
        <div class="flex gap-2">
            <a href="{{ route('barang.stok.habis.cetak') }}" target="_blank" class="bg-green-500 text-white px-3 md:px-4 py-2 rounded hover:bg-green-600 text-sm md:text-base">Cetak</a>
            <a href="{{ route('barang.index') }}" class="bg-gray-500 text-white px-3 md:px-4 py-2 rounded hover:bg-gray-600 text-sm md:text-base">Kembali</a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full text-sm md:text-base">
            <thead class="bg-red-100 border-b">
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
                @forelse($barangHabis as $index => $item)
                <tr class="hover:bg-gray-50">
                    <td class="px-2 md:px-4 py-2 md:py-3 text-xs md:text-sm">{{ $index + 1 }}</td>
                    <td class="px-2 md:px-4 py-2 md:py-3 text-xs md:text-sm font-medium">{{ $item->kode_barang }}</td>
                    <td class="px-2 md:px-4 py-2 md:py-3 text-xs md:text-sm">{{ $item->nama_barang }}</td>
                    <td class="px-2 md:px-4 py-2 md:py-3 text-xs md:text-sm">{{ $item->jenis_barang }}</td>
                    <td class="px-2 md:px-4 py-2 md:py-3 text-xs md:text-sm">
                        <span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">
                            {{ $item->stok }}
                        </span>
                    </td>
                    <td class="px-2 md:px-4 py-2 md:py-3 text-xs md:text-sm">
                        <span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">Habis - Perlu Dibeli</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-2 md:px-4 py-4 text-center text-gray-500 text-sm">
                        Tidak ada barang yang habis
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 md:mt-6 bg-red-50 p-4 rounded-lg">
        <h3 class="text-sm md:text-base font-semibold text-red-800 mb-2">Kriteria Barang Habis:</h3>
        <ul class="text-xs md:text-sm text-red-700 space-y-1">
            <li>• Semua jenis barang dengan stok = 0</li>
        </ul>
    </div>
</div>
@endsection
