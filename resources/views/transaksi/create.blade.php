@extends('layouts.app')

@section('title', 'Transaksi Baru')

@section('content')
<div class="w-full max-w-4xl mx-auto">
    <h2 class="text-xl md:text-2xl font-bold mb-4 md:mb-6">Transaksi Baru</h2>

    <form id="transaksiForm" method="POST" action="{{ route('transaksi.store') }}">
        @csrf

        <div class="bg-white p-4 md:p-6 rounded-lg shadow mb-4 md:mb-6">
            <h3 class="text-base md:text-lg font-semibold mb-3 md:mb-4">Informasi Transaksi</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-4">
                <div>
                    <label class="block text-sm md:text-base text-gray-700 font-medium mb-2">Kode Transaksi</label>
                    <input type="text" value="TRX{{ date('Ymd') }}xxxxx (auto)" readonly class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md bg-blue-50 text-xs md:text-base" title="Kode akan auto-generate dengan nomor urut hari ini">
                </div>
                <div>
                    <label class="block text-sm md:text-base text-gray-700 font-medium mb-2">Tanggal</label>
                    <input type="text" value="{{ date('d/m/Y') }}" readonly class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md bg-gray-100 text-xs md:text-base">
                </div>
                <div>
                    <label class="block text-sm md:text-base text-gray-700 font-medium mb-2">Kasir</label>
                    <input type="text" value="{{ auth()->user()->nama }}" readonly class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md bg-gray-100 text-xs md:text-base">
                </div>
            </div>
        </div>

        <div class="bg-white p-4 md:p-6 rounded-lg shadow mb-4 md:mb-6">
            <h3 class="text-base md:text-lg font-semibold mb-3 md:mb-4">Item Transaksi</h3>

            <div class="mb-3 md:mb-4">
                <button type="button" id="addItemBtn" class="bg-green-500 text-white px-3 md:px-4 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-green-600">Tambah Item</button>
            </div>

            <div id="itemsContainer">
                <!-- Items will be added here -->
            </div>

            <div class="mt-4 md:mt-6 text-right">
                <strong class="text-sm md:text-base">Total: Rp <span id="totalAmount">0</span></strong>
            </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row gap-3 sm:justify-end sm:space-x-4">
            <a href="{{ route('transaksi.index') }}" class="bg-gray-500 text-white px-4 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-gray-600 text-center">Batal</a>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 md:py-2.5 rounded text-sm md:text-base hover:bg-blue-600">Simpan Transaksi</button>
        </div>
    </form>
</div>

<script>
let itemCount = 0;
const barangData = @json($barang);

function addItem() {
    itemCount++;
    const itemHtml = `
        <div class="item-row border border-gray-200 p-3 md:p-4 rounded mb-3 md:mb-4" data-item="${itemCount}">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4">
                <div>
                    <label class="block text-xs md:text-base text-gray-700 font-medium mb-1 md:mb-2">Jenis Barang</label>
                    <select name="jenis[${itemCount}]" class="jenis-select w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-xs md:text-base">
                        <option value="">Pilih Jenis</option>
                        <option value="Percetakan">Percetakan</option>
                        <option value="ATK">ATK</option>
                        <option value="Buku">Buku</option>
                        <option value="Kertas">Kertas</option>
                        <option value="Lem Perekat">Lem Perekat</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs md:text-base text-gray-700 font-medium mb-1 md:mb-2">Nama Barang</label>
                    <select name="id_barang[${itemCount}]" class="barang-select w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-xs md:text-base" required>
                        <option value="">Pilih Barang</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs md:text-base text-gray-700 font-medium mb-1 md:mb-2">Jumlah</label>
                    <input type="number" name="jumlah[${itemCount}]" class="jumlah-input w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-xs md:text-base" min="1" required>
                </div>
                <div class="flex items-end">
                    <button type="button" class="remove-item w-full bg-red-500 text-white px-3 md:px-4 py-2 md:py-2.5 rounded text-xs md:text-base hover:bg-red-600" onclick="removeItem(this)">Hapus</button>
                </div>
            </div>
            <div class="mt-2 md:mt-3 text-xs md:text-sm">
                <span class="harga-display text-gray-600">Harga: Rp 0</span>
                <span class="subtotal-display text-gray-600 ml-2 md:ml-4">Subtotal: Rp 0</span>
            </div>
        </div>
    `;
    document.getElementById('itemsContainer').insertAdjacentHTML('beforeend', itemHtml);
}

function removeItem(button) {
    button.closest('.item-row').remove();
    calculateTotal();
}

function calculateTotal() {
    let total = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const subtotal = parseInt(row.querySelector('.subtotal-display').dataset.subtotal || 0);
        total += subtotal;
    });
    document.getElementById('totalAmount').textContent = total.toLocaleString('id-ID');
}

document.getElementById('addItemBtn').addEventListener('click', addItem);

document.addEventListener('change', function(e) {
    if (e.target.classList.contains('jenis-select')) {
        const jenis = e.target.value;
        const itemRow = e.target.closest('.item-row');
        const barangSelect = itemRow.querySelector('.barang-select');
        const itemIndex = itemRow.dataset.item;
        barangSelect.name = `id_barang[${itemIndex}]`;
        barangSelect.innerHTML = '<option value="">Pilih Barang</option>';

        if (jenis) {
            barangData.filter(b => b.jenis_barang === jenis).forEach(b => {
                barangSelect.innerHTML += `<option value="${b.id_barang}" data-harga="${b.harga_jual}" data-stok="${b.stok}">${b.nama_barang}</option>`;
            });
        }
    }

    if (e.target.classList.contains('barang-select') || e.target.classList.contains('jumlah-input')) {
        const row = e.target.closest('.item-row');
        const barangSelect = row.querySelector('.barang-select');
        const jumlahInput = row.querySelector('.jumlah-input');
        const hargaDisplay = row.querySelector('.harga-display');
        const subtotalDisplay = row.querySelector('.subtotal-display');

        const selectedOption = barangSelect.options[barangSelect.selectedIndex];
        if (selectedOption && selectedOption.value) {
            const harga = parseInt(selectedOption.dataset.harga);
            const jumlah = parseInt(jumlahInput.value) || 0;
            const subtotal = harga * jumlah;

            hargaDisplay.textContent = `Harga: Rp ${harga.toLocaleString('id-ID')}`;
            subtotalDisplay.textContent = `Subtotal: Rp ${subtotal.toLocaleString('id-ID')}`;
            subtotalDisplay.dataset.subtotal = subtotal;
        } else {
            hargaDisplay.textContent = 'Harga: Rp 0';
            subtotalDisplay.textContent = 'Subtotal: Rp 0';
            subtotalDisplay.dataset.subtotal = 0;
        }

        calculateTotal();
    }
});
</script>
@endsection
