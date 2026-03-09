@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 mb-6 md:mb-8">
    <div class="bg-white p-4 md:p-6 rounded-lg shadow hover:shadow-lg transition">
        <h3 class="text-sm md:text-lg font-semibold text-gray-700 mb-2">Total Barang</h3>
        <p class="text-2xl md:text-3xl font-bold text-blue-600">{{ $totalBarang }}</p>
    </div>

    <div class="bg-white p-4 md:p-6 rounded-lg shadow hover:shadow-lg transition">
        <h3 class="text-sm md:text-lg font-semibold text-gray-700 mb-2">Transaksi Hari Ini</h3>
        <p class="text-2xl md:text-3xl font-bold text-green-600">{{ $totalTransaksiHariIni }}</p>
    </div>

    <div class="bg-white p-4 md:p-6 rounded-lg shadow hover:shadow-lg transition">
        <h3 class="text-sm md:text-lg font-semibold text-gray-700 mb-2">Pendapatan Hari Ini</h3>
        <p class="text-2xl md:text-3xl font-bold text-purple-600">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="p-4 md:p-6 border-b">
        <h3 class="text-base md:text-lg font-semibold text-gray-700">Transaksi Terbaru</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-blue-700 border-b">
                    <th class="px-3 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white">Kode</th>
                    <th class="px-3 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white">Tanggal</th>
                    <th class="px-3 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white">Kasir</th>
                    <th class="px-3 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksiTerbaru as $trx)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="px-3 md:px-4 py-2 md:py-3 text-xs md:text-sm">{{ $trx->kode_transaksi }}</td>
                    <td class="px-3 md:px-4 py-2 md:py-3 text-xs md:text-sm">{{ $trx->tanggal->format('d/m/Y') }}</td>
                    <td class="px-3 md:px-4 py-2 md:py-3 text-xs md:text-sm">{{ $trx->kasir }}</td>
                    <td class="px-3 md:px-4 py-2 md:py-3 text-xs md:text-sm font-medium">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-3 md:px-4 py-4 text-center text-gray-500 text-sm">Belum ada transaksi</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
