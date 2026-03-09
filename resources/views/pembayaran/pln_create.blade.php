@extends('layouts.app')

@section('title', 'Pembayaran PLN')

@section('content')
<div class="w-full max-w-4xl mx-auto bg-white rounded-lg shadow">
    <div class="p-4 md:p-6">
        <h2 class="text-xl md:text-2xl font-bold mb-4 md:mb-6">Pembayaran PLN</h2>

        <form method="POST" action="{{ route('pembayaran.pln.store') }}" id="formPLN">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-5 mb-4 md:mb-5">
                <div>
                    <label for="id_pelanggan" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Pilih Pelanggan</label>
                    <select id="id_pelanggan" name="id_pelanggan" required
                           class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach($pelanggan as $p)
                            <option value="{{ $p->id_pelanggan }}" @selected(old('id_pelanggan') == $p->id_pelanggan)>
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

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-5 mb-4 md:mb-5">
                <div>
                    <label for="tarif_daya" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Tarif/Daya (contoh: B1/900)</label>
                    <input type="text" id="tarif_daya" name="tarif_daya" value="{{ old('tarif_daya') }}" required
                           class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('tarif_daya')
                        <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="periode" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Periode (contoh: FEB 2026)</label>
                    <input type="text" id="periode" name="periode" value="{{ old('periode') }}" required
                           class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('periode')
                        <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-4 md:mb-5">
                <label for="stand_meter" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Stand Meter (contoh: 00016350-00016528)</label>
                <input type="text" id="stand_meter" name="stand_meter" value="{{ old('stand_meter') }}" required
                       class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('stand_meter')
                    <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="bg-gray-50 p-4 md:p-5 rounded-lg mb-6 md:mb-8">
                <h3 class="text-base md:text-lg font-semibold mb-4">Detail Pembayaran</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-5 mb-4 md:mb-5">
                    <div>
                        <label for="tagihan" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Tagihan (Rp)</label>
                        <input type="number" id="tagihan" name="tagihan" value="{{ old('tagihan', 0) }}" required min="0"
                               class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('tagihan')
                            <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="admin_bank" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Admin Bank (Rp)</label>
                        <input type="number" id="admin_bank" name="admin_bank" value="{{ old('admin_bank', 1500) }}" required min="0"
                               class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('admin_bank')
                            <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-5 mb-4 md:mb-5">
                    <div>
                        <label for="biaya_layanan" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Biaya Layanan (Rp)</label>
                        <input type="number" id="biaya_layanan" name="biaya_layanan" value="{{ old('biaya_layanan', 2500) }}" required min="0"
                               class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('biaya_layanan')
                            <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm md:text-base text-gray-700 font-medium mb-2">Total Bayar (Rp)</label>
                        <div class="px-3 py-2 md:py-2.5 border border-gray-300 rounded-md bg-blue-50 text-sm md:text-base font-bold text-blue-600">
                            <span id="total_bayar">0</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row gap-3 sm:justify-end sm:space-x-4">
                <a href="{{ route('pembayaran.pln.index') }}" class="bg-gray-500 text-white px-4 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-gray-600 text-center">Batal</a>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-blue-600">Simpan & Cetak Struk</button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('id_pelanggan').addEventListener('change', function() {
    const id = this.value.trim();
    const selectedOption = this.options[this.selectedIndex];

    if (id && selectedOption) {
        // Ambil nama dari option text (format: ID - NAMA)
        const optionText = selectedOption.text;
        const nama = optionText.split(' - ')[1];
        document.getElementById('nama').value = nama || '';
    } else {
        document.getElementById('nama').value = '';
    }
});

// Set nama on page load if id_pelanggan has value
window.addEventListener('load', function() {
    const selectElement = document.getElementById('id_pelanggan');
    if (selectElement.value) {
        selectElement.dispatchEvent(new Event('change'));
    }
});

function calculateTotal() {
    const tagihan = parseInt(document.getElementById('tagihan').value) || 0;
    const adminBank = parseInt(document.getElementById('admin_bank').value) || 0;
    const biayaLayanan = parseInt(document.getElementById('biaya_layanan').value) || 0;
    const total = tagihan + adminBank + biayaLayanan;
    document.getElementById('total_bayar').textContent = total.toLocaleString('id-ID');
}

document.getElementById('tagihan').addEventListener('input', calculateTotal);
document.getElementById('admin_bank').addEventListener('input', calculateTotal);
document.getElementById('biaya_layanan').addEventListener('input', calculateTotal);

document.getElementById('formPLN').addEventListener('submit', function(e) {
    e.preventDefault();
    this.submit();
});

calculateTotal();
</script>
@endsection
