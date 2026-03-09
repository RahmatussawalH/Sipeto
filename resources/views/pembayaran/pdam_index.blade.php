@extends('layouts.app')

@section('title', 'Riwayat Pembayaran PDAM')

@section('content')
<div class="flex justify-end mb-4 md:mb-6">
    <a href="{{ route('pembayaran.pdam.create') }}" class="bg-blue-500 text-white px-4 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-blue-600 text-center">Pembayaran PDAM Baru</a>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-3 md:px-4 py-2 md:py-3 rounded mb-4 md:mb-6 text-sm md:text-base">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-lg shadow overflow-hidden overflow-x-auto">
    <table class="w-full table-auto text-sm md:text-base">
        <thead class="bg-blue-700">
            <tr>
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white uppercase tracking-wider">Tanggal</th>
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white uppercase tracking-wider">ID Pelanggan</th>
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white uppercase tracking-wider">Nama</th>
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white uppercase tracking-wider">Pemakaian</th>
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white uppercase tracking-wider">Total Pembayaran</th>
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($transaksi as $t)
            <tr>
                <td class="px-2 md:px-4 py-2 md:py-3 whitespace-nowrap text-xs md:text-sm">{{ \Carbon\Carbon::parse($t->tanggal)->format('d/m/Y H:i') }}</td>
                <td class="px-2 md:px-4 py-2 md:py-3 whitespace-nowrap text-xs md:text-sm">{{ $t->id_pelanggan }}</td>
                <td class="px-2 md:px-4 py-2 md:py-3 whitespace-nowrap text-xs md:text-sm">{{ $t->nama }}</td>
                <td class="px-2 md:px-4 py-2 md:py-3 whitespace-nowrap text-xs md:text-sm">{{ $t->pemakaian }} m³</td>
                <td class="px-2 md:px-4 py-2 md:py-3 whitespace-nowrap text-xs md:text-sm">Rp {{ number_format($t->total_pembayaran, 0, ',', '.') }}</td>
                <td class="px-2 md:px-4 py-2 md:py-3 whitespace-nowrap text-xs md:text-sm flex items-center gap-2">
                    <a href="{{ route('pembayaran.pdam.cetak', $t->id) }}" target="_blank" class="text-green-600 hover:text-green-900">Cetak</a>
                    <form action="{{ route('pembayaran.pdam.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Yakin menghapus pembayaran ini?');" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-2 md:px-4 py-2 md:py-3 text-center text-xs md:text-sm text-gray-500">Tidak ada data pembayaran PDAM</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4 md:mt-6">
    {{ $transaksi->links() }}
</div>
@endsection
