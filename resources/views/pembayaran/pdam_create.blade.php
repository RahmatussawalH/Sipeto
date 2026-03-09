@extends('layouts.app')

@section('title', 'Pembayaran PDAM')

@section('content')
<div class="w-full max-w-4xl mx-auto bg-white rounded-lg shadow">
    <div class="p-4 md:p-6">
        <h2 class="text-xl md:text-2xl font-bold mb-4 md:mb-6">Pembayaran PDAM</h2>

        <form method="POST" action="{{ route('pembayaran.pdam.store') }}" id="formPDAM">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-5 mb-4 md:mb-5">
                <div>
                    <label for="id_pelanggan" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Pilih Pelanggan</label>
                    <select id="id_pelanggan" name="id_pelanggan" required
                           class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach($pelanggan as $p)
                            <option value="{{ $p->id_pelanggan }}" @selected(old('id_pelanggan') == $p->id_pelanggan)
                                    data-alamat="{{ $p->alamat }}"
                                    data-nama="{{ $p->nama }}">
                                {{ $p->id_pelanggan }} - {{ $p->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_pelanggan')
                        <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nama" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Nama Pelanggan</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" readonly
                           class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md bg-gray-100 text-sm md:text-base">
                    @error('nama')
                        <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-4 md:mb-5">
                <label for="alamat" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Alamat</label>
                <textarea id="alamat" name="alamat" rows="2"
                          class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('alamat') }}</textarea>
                @error('alamat')
                    <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4 md:mb-5">
                <label for="periode" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Periode</label>
                <input type="text" id="periode" name="periode" value="{{ old('periode') }}" required
                       class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Contoh: FEB 2026">
                @error('periode')
                    <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="bg-gray-50 p-4 md:p-5 rounded-lg mb-6 md:mb-8">
                <h3 class="text-base md:text-lg font-semibold mb-4">Detail Meteran</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-5 mb-4 md:mb-5">
                    <div>
                        <label for="meter_sebelumnya" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Meter Sebelumnya</label>
                        <input type="number" id="meter_sebelumnya" name="meter_sebelumnya" value="{{ old('meter_sebelumnya', 0) }}" required min="0"
                               class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('meter_sebelumnya')
                            <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="meter_kini" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Meter Kini</label>
                        <input type="number" id="meter_kini" name="meter_kini" value="{{ old('meter_kini', 0) }}" required min="0"
                               class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('meter_kini')
                            <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm md:text-base text-gray-700 font-medium mb-2">Pemakaian</label>
                    <div class="px-3 py-2 md:py-2.5 border border-gray-300 rounded-md bg-blue-50 text-sm md:text-base font-bold text-blue-600">
                        <span id="pemakaian">0</span> m³
                    </div>
                </div>
            </div>

            <div class="bg-gray-50 p-4 md:p-5 rounded-lg mb-6 md:mb-8">
                <h3 class="text-base md:text-lg font-semibold mb-4">Detail Pembayaran</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-5 mb-4 md:mb-5">
                    <div>
                        <label for="jumlah_tagihan" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Jumlah Tagihan (Rp)</label>
                        <input type="number" id="jumlah_tagihan" name="jumlah_tagihan" value="{{ old('jumlah_tagihan', 0) }}" required min="0"
                               class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('jumlah_tagihan')
                            <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="biaya_admin" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Biaya Admin (Rp)</label>
                        <input type="number" id="biaya_admin" name="biaya_admin" value="{{ old('biaya_admin', 2500) }}" required min="0"
                               class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('biaya_admin')
                            <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-5">
                    <div>
                        <label for="biaya_layanan" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Biaya Layanan (Rp)</label>
                        <input type="number" id="biaya_layanan" name="biaya_layanan" value="{{ old('biaya_layanan', 2500) }}" required min="0"
                               class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('biaya_layanan')
                            <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm md:text-base text-gray-700 font-medium mb-2">Total Pembayaran (Rp)</label>
                        <div class="px-3 py-2 md:py-2.5 border border-gray-300 rounded-md bg-blue-50 text-sm md:text-base font-bold text-blue-600">
                            <span id="total_pembayaran">0</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row gap-3 sm:justify-end sm:space-x-4">
                <a href="{{ route('pembayaran.pdam.index') }}" class="bg-gray-500 text-white px-4 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-gray-600 text-center">Batal</a>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-blue-600">Simpan & Cetak Struk</button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('id_pelanggan').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];

    if (this.value) {
        document.getElementById('nama').value = selectedOption.dataset.nama || '';
        document.getElementById('alamat').value = selectedOption.dataset.alamat || '';
    } else {
        document.getElementById('nama').value = '';
        document.getElementById('alamat').value = '';
    }
});

// Set nama and alamat on page load if id_pelanggan has value
window.addEventListener('load', function() {
    const selectElement = document.getElementById('id_pelanggan');
    if (selectElement.value) {
        selectElement.dispatchEvent(new Event('change'));
    }
});

function calculatePemakaian() {
    const sebelumnya = parseInt(document.getElementById('meter_sebelumnya').value) || 0;
    const kini = parseInt(document.getElementById('meter_kini').value) || 0;
    const pemakaian = Math.max(0, kini - sebelumnya);
    document.getElementById('pemakaian').textContent = pemakaian;
}

function calculateTotal() {
    const tagihan = parseInt(document.getElementById('jumlah_tagihan').value) || 0;
    const admin = parseInt(document.getElementById('biaya_admin').value) || 0;
    const layanan = parseInt(document.getElementById('biaya_layanan').value) || 0;
    const total = tagihan + admin + layanan;
    document.getElementById('total_pembayaran').textContent = total.toLocaleString('id-ID');
}

document.getElementById('meter_sebelumnya').addEventListener('input', calculatePemakaian);
document.getElementById('meter_kini').addEventListener('input', calculatePemakaian);
document.getElementById('jumlah_tagihan').addEventListener('input', calculateTotal);
document.getElementById('biaya_admin').addEventListener('input', calculateTotal);
document.getElementById('biaya_layanan').addEventListener('input', calculateTotal);

calculatePemakaian();
calculateTotal();
</script>
@endsection
