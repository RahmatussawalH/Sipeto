@extends('layouts.app')

@section('title', 'Data Pelanggan')

@section('content')
<div class="flex justify-end mb-4 md:mb-6">
    <a href="{{ route('pelanggan.create') }}" class="bg-blue-500 text-white px-4 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-blue-600 text-center">Tambah Pelanggan</a>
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
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white uppercase tracking-wider">No</th>
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white uppercase tracking-wider">ID Pelanggan</th>
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white uppercase tracking-wider">Nama</th>
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white uppercase tracking-wider">Jenis</th>
                <!-- phone column removed -->
                <th class="px-2 md:px-4 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($pelanggan as $index => $p)
            <tr>
                <td class="px-2 md:px-4 py-2 md:py-3 whitespace-nowrap text-xs md:text-sm">{{ $pelanggan->firstItem() + $index }}</td>
                <td class="px-2 md:px-4 py-2 md:py-3 whitespace-nowrap text-xs md:text-sm">{{ $p->id_pelanggan }}</td>
                <td class="px-2 md:px-4 py-2 md:py-3 whitespace-nowrap text-xs md:text-sm">{{ $p->nama }}</td>
                <td class="px-2 md:px-4 py-2 md:py-3 whitespace-nowrap text-xs md:text-sm">
                    @if($p->jenis_tagihan == 'pln')
                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs md:text-sm">PLN</span>
                    @elseif($p->jenis_tagihan == 'pdam')
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs md:text-sm">PDAM</span>
                    @else($p->jenis_tagihan == 'token')
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs md:text-sm">Token</span>
                    @endif
                </td>
                <!-- phone data removed -->
                <td class="px-2 md:px-4 py-2 md:py-3 whitespace-nowrap text-xs md:text-sm">
                    <a href="{{ route('pelanggan.edit', $p->id) }}" class="text-blue-600 hover:text-blue-900 mr-2">Edit</a>
                    <form method="POST" action="{{ route('pelanggan.destroy', $p->id) }}" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-2 md:px-4 py-2 md:py-3 text-center text-xs md:text-sm text-gray-500">Tidak ada data pelanggan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4 md:mt-6">
    {{ $pelanggan->links() }}
</div>
@endsection
