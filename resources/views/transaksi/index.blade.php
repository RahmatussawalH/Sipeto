@extends('layouts.app')

@section('title', 'Data Transaksi')

@section('content')
<div class="flex justify-end mb-4 md:mb-6">
    <a href="{{ route('transaksi.create') }}" class="bg-blue-500 text-white px-4 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-blue-600 text-center">Transaksi Baru</a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden overflow-x-auto">
    <table class="w-full table-auto text-sm md:text-base">
        <thead class="bg-blue-700">
            <tr>
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white uppercase tracking-wider">No</th>
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white uppercase tracking-wider">Kode</th>
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white uppercase tracking-wider">Tanggal</th>
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white uppercase tracking-wider">Kasir</th>
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white uppercase tracking-wider">Total</th>
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($transaksi as $index => $item)
            <tr>
                <td class="px-2 md:px-4 py-2 md:py-3 whitespace-nowrap text-xs md:text-sm">{{ $transaksi->firstItem() + $index }}</td>
                <td class="px-2 md:px-4 py-2 md:py-3 whitespace-nowrap text-xs md:text-sm">{{ $item->kode_transaksi }}</td>
                <td class="px-2 md:px-4 py-2 md:py-3 whitespace-nowrap text-xs md:text-sm">{{ $item->tanggal->format('d/m/Y') }}</td>
                <td class="px-2 md:px-4 py-2 md:py-3 whitespace-nowrap text-xs md:text-sm">{{ $item->kasir }}</td>
                <td class="px-2 md:px-4 py-2 md:py-3 whitespace-nowrap text-xs md:text-sm">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                <td class="px-2 md:px-4 py-2 md:py-3 whitespace-nowrap text-xs md:text-sm">
                    <a href="{{ route('transaksi.show', $item->id_transaksi) }}" class="text-blue-600 hover:text-blue-900 mr-2 md:mr-3">Detail</a>
                    <a href="{{ route('transaksi.edit', $item->id_transaksi) }}" class="text-yellow-600 hover:text-yellow-900 mr-2 md:mr-3">Edit</a>
                    <form method="POST" action="{{ route('transaksi.destroy', $item->id_transaksi) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                    </form>
                    <a href="{{ route('transaksi.cetak', $item->id_transaksi) }}" target="_blank" class="text-green-600 hover:text-green-900 ml-2 md:ml-3">Cetak</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-2 md:px-4 py-2 md:py-3 text-center text-xs md:text-sm text-gray-500">Tidak ada data transaksi</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4 md:mt-6">
    {{ $transaksi->links() }}
</div>
@endsection
