@extends('layouts.app')

@section('title', 'Laporan Keuntungan')

@section('content')
<div class="w-full max-w-6xl mx-auto">
    <h2 class="text-xl md:text-2xl font-bold mb-4 md:mb-6">Laporan Keuntungan</h2>

    <form method="GET" class="bg-white p-4 md:p-6 rounded-lg shadow mb-4 md:mb-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4">
            <div>
                <label for="period" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Periode</label>
                <select id="period" name="period"
                        class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="hari" {{ $period == 'hari' ? 'selected' : '' }}>Harian</option>
                    <option value="bulan" {{ $period == 'bulan' ? 'selected' : '' }}>Bulanan</option>
                    <option value="tahun" {{ $period == 'tahun' ? 'selected' : '' }}>Tahunan</option>
                </select>
            </div>
            <div>
                <label for="start_date" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Tanggal Mulai</label>
                <input type="date" id="start_date" name="start_date" value="{{ $startDate->format('Y-m-d') }}"
                       class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label for="end_date" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Tanggal Akhir</label>
                <input type="date" id="end_date" name="end_date" value="{{ $endDate->format('Y-m-d') }}"
                       class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex flex-col-reverse sm:flex-row sm:col-span-2 lg:col-span-1 sm:items-end gap-2 sm:gap-3">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-blue-600 text-center">Filter</button>
                <a href="{{ route('laporan.keuntungan') }}" class="bg-gray-500 text-white px-4 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-gray-600 text-center">Reset</a>
            </div>
        </div>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-4 md:px-6 py-3 md:py-4 border-b border-gray-200 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 md:gap-0">
            <h3 class="text-base md:text-lg font-semibold">Data Keuntungan</h3>
            <button onclick="window.print()" class="bg-green-500 text-white px-4 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-green-600 text-center">Print</button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full table-auto text-xs md:text-base">
                <thead class="bg-blue-700">
                    <tr>
                        <th class="px-2 md:px-6 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white uppercase tracking-wider">Barang</th>
                        <th class="px-2 md:px-6 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white uppercase tracking-wider">Terjual</th>
                        <th class="px-2 md:px-6 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white uppercase tracking-wider">Modal</th>
                        <th class="px-2 md:px-6 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white uppercase tracking-wider">Pendapatan</th>
                        <th class="px-2 md:px-6 py-2 md:py-3 text-left text-xs md:text-sm font-medium text-white uppercase tracking-wider">Keuntungan</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @php $totalKeuntungan = 0; @endphp
                    @forelse($laporan as $item)
                    <tr class="{{ $item['type'] === 'layanan' ? 'bg-blue-50' : '' }}">
                        <td class="px-2 md:px-6 py-2 md:py-4 whitespace-nowrap text-xs md:text-sm">
                            {{ $item['barang'] }}
                            @if($item['type'] === 'layanan')
                                <span class="text-xs bg-blue-200 text-blue-800 px-2 py-1 rounded ml-2">Layanan</span>
                            @endif
                        </td>
                        <td class="px-2 md:px-6 py-2 md:py-4 whitespace-nowrap text-xs md:text-sm">{{ $item['terjual'] }}</td>
                        <td class="px-2 md:px-6 py-2 md:py-4 whitespace-nowrap text-xs md:text-sm">Rp {{ number_format($item['modal'], 0, ',', '.') }}</td>
                        <td class="px-2 md:px-6 py-2 md:py-4 whitespace-nowrap text-xs md:text-sm">Rp {{ number_format($item['pendapatan'], 0, ',', '.') }}</td>
                        <td class="px-2 md:px-6 py-2 md:py-4 whitespace-nowrap text-xs md:text-sm">Rp {{ number_format($item['keuntungan'], 0, ',', '.') }}</td>
                    </tr>
                    @php $totalKeuntungan += $item['keuntungan']; @endphp
                    @empty
                    <tr>
                        <td colspan="5" class="px-2 md:px-6 py-2 md:py-4 text-center text-xs md:text-sm text-gray-500">Tidak ada data keuntungan</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="4" class="px-2 md:px-6 py-2 md:py-4 text-right text-xs md:text-sm font-semibold">Total Keuntungan:</td>
                        <td class="px-2 md:px-6 py-2 md:py-4 whitespace-nowrap text-xs md:text-sm font-semibold">Rp {{ number_format($totalKeuntungan, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
