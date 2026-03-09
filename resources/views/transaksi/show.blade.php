@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="w-full max-w-4xl mx-auto bg-white p-4 md:p-6 rounded-lg shadow">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 md:gap-0 mb-4 md:mb-6">
        <a href="{{ route('transaksi.cetak', $transaksi->id_transaksi) }}" target="_blank" class="bg-green-500 text-white px-4 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-green-600 text-center">Cetak Struk</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 md:gap-6 mb-4 md:mb-6">
        <div>
            <strong class="text-sm md:text-base">Kode Transaksi:</strong> <span class="text-xs md:text-base">{{ $transaksi->kode_transaksi }}</span>
        </div>
        <div>
            <strong class="text-sm md:text-base">Tanggal:</strong> <span class="text-xs md:text-base">{{ $transaksi->tanggal->format('d/m/Y') }}</span>
        </div>
        <div>
            <strong class="text-sm md:text-base">Kasir:</strong> <span class="text-xs md:text-base">{{ $transaksi->kasir }}</span>
        </div>
        <div>
            <strong class="text-sm md:text-base">Total:</strong> <span class="text-xs md:text-base">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</span>
        </div>
    </div>

    <h3 class="text-base md:text-lg font-semibold mb-3 md:mb-4">Item Transaksi</h3>
    <div class="overflow-x-auto">
        <table class="w-full table-auto border-collapse border border-gray-300 text-xs md:text-base">
            <thead>
                <tr class="bg-gray-50">
                    <th class="border border-gray-300 px-2 md:px-4 py-2 md:py-3 text-left">No</th>
                    <th class="border border-gray-300 px-2 md:px-4 py-2 md:py-3 text-left">Barang</th>
                    <th class="border border-gray-300 px-2 md:px-4 py-2 md:py-3 text-left">Jumlah</th>
                    <th class="border border-gray-300 px-2 md:px-4 py-2 md:py-3 text-left">Harga</th>
                    <th class="border border-gray-300 px-2 md:px-4 py-2 md:py-3 text-left">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksi->detailTransaksi as $index => $detail)
                <tr>
                    <td class="border border-gray-300 px-2 md:px-4 py-2 md:py-3">{{ $index + 1 }}</td>
                    <td class="border border-gray-300 px-2 md:px-4 py-2 md:py-3">{{ $detail->barang->nama_barang }}</td>
                    <td class="border border-gray-300 px-2 md:px-4 py-2 md:py-3">{{ $detail->jumlah }}</td>
                    <td class="border border-gray-300 px-2 md:px-4 py-2 md:py-3">Rp {{ number_format($detail->barang->harga_jual, 0, ',', '.') }}</td>
                    <td class="border border-gray-300 px-2 md:px-4 py-2 md:py-3">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4 md:mt-6 text-right">
        <a href="{{ route('transaksi.index') }}" class="bg-gray-500 text-white px-4 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-gray-600 inline-block">Kembali</a>
    </div>
</div>
@endsection
